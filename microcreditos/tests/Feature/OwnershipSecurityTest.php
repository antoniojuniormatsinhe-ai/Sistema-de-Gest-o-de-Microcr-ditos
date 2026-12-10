<?php

use App\Models\Client;
use App\Models\Loan;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('does not allow a manager to create a loan for another manager client', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $client = Client::create([
        'name' => 'Cliente exclusivo',
        'bi_number' => 'BI-OWNER',
        'cell_number' => '840000000',
        'residence' => 'Maputo',
        'user_id' => $owner->id,
    ]);

    $this->actingAs($other)
        ->post(route('emprestimos.store'), [
            'client_id' => $client->id,
            'principal' => 1000,
            'interest_rate' => 30,
            'due_date' => now()->addMonth()->toDateString(),
        ])
        ->assertForbidden();
});

it('does not allow a manager to register a payment on another manager loan', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $client = Client::create([
        'name' => 'Cliente exclusivo',
        'bi_number' => 'BI-PAYMENT',
        'cell_number' => '841000000',
        'residence' => 'Maputo',
        'user_id' => $owner->id,
    ]);

    $loan = Loan::create([
        'client_id' => $client->id,
        'principal' => 1000,
        'interest_rate' => 30,
        'total_amount' => 1300,
        'balance' => 1300,
        'due_date' => now()->addMonth()->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($other)
        ->post(route('pagamentos.store'), [
            'loan_id' => $loan->id,
            'amount_paid' => 100,
        ])
        ->assertForbidden();
});

it('rejects payments above the current balance without changing the loan', function () {
    $user = User::factory()->create();
    $client = Client::create([
        'name' => 'Cliente sem pagamento excedente',
        'bi_number' => 'BI-OVERPAYMENT',
        'cell_number' => '847000001',
        'residence' => 'Maputo',
        'user_id' => $user->id,
    ]);
    $loan = Loan::create([
        'client_id' => $client->id,
        'principal' => 1000,
        'interest_rate' => 20,
        'total_amount' => 1200,
        'balance' => 1200,
        'due_date' => now()->addMonth()->toDateString(),
        'status' => 'active',
    ]);

    $this->actingAs($user)
        ->post(route('pagamentos.store'), [
            'loan_id' => $loan->id,
            'amount_paid' => '1200.01',
        ])
        ->assertSessionHasErrors('amount_paid');

    $this->assertDatabaseHas('loans', ['id' => $loan->id, 'balance' => 1200, 'status' => 'active']);
    $this->assertDatabaseCount('transactions', 0);
});

it('keeps overdue penalties outstanding when a partial payment exceeds the base balance', function () {
    Carbon::setTestNow('2026-11-23 12:00:00');

    try {
        $user = User::factory()->create();
        $client = Client::create([
            'name' => 'Cliente com mora parcial',
            'bi_number' => 'BI-PARTIAL-PENALTY',
            'cell_number' => '847000002',
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);
        $loan = Loan::create([
            'client_id' => $client->id,
            'principal' => 1000,
            'interest_rate' => 20,
            'total_amount' => 1200,
            'balance' => 1000,
            'due_date' => '2026-11-22',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->post(route('pagamentos.store'), [
                'loan_id' => $loan->id,
                'amount_paid' => '1005.00',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'balance' => -5, 'status' => 'active']);
        $this->assertDatabaseHas('transactions', ['loan_id' => $loan->id, 'amount' => 1005]);
        expect($loan->fresh()->balance)->toBe(7.0);
    } finally {
        Carbon::setTestNow();
    }
});

it('marks an overdue loan paid only after the penalty-inclusive balance is settled', function () {
    Carbon::setTestNow('2026-11-23 12:00:00');

    try {
        $user = User::factory()->create();
        $client = Client::create([
            'name' => 'Cliente com liquidação de mora',
            'bi_number' => 'BI-SETTLE-PENALTY',
            'cell_number' => '847000003',
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);
        $loan = Loan::create([
            'client_id' => $client->id,
            'principal' => 1000,
            'interest_rate' => 20,
            'total_amount' => 1200,
            'balance' => 1000,
            'due_date' => '2026-11-22',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->post(route('pagamentos.store'), [
                'loan_id' => $loan->id,
                'amount_paid' => '1012.00',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'balance' => -12, 'status' => 'paid']);
        expect($loan->fresh()->balance)->toBe(0.0);
    } finally {
        Carbon::setTestNow();
    }
});

it('preserves leading zeroes in client phone numbers', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('clientes.store'), [
            'name' => 'Cliente com zero inicial',
            'bi_number' => 'BI-LEADING-ZERO',
            'cell_number' => '084123456',
            'residence' => 'Maputo',
        ])
        ->assertRedirect(route('dashboard.index'));

    $client = Client::withoutGlobalScopes()->where('bi_number', 'BI-LEADING-ZERO')->firstOrFail();
    expect($client->getRawOriginal('cell_number'))->toBe('084123456');
});

it('exports a report as pdf', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('relatorio.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('exports an excel-compatible csv report', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('relatorio.csv'))
        ->assertOk()
        ->assertDownload('extrato-geral-'.now()->format('Y-m-d').'.csv');
});

it('shows payment history only for the authenticated manager', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $client = Client::create([
        'name' => 'Cliente Histórico',
        'bi_number' => 'BI-HISTORY',
        'cell_number' => '842000000',
        'residence' => 'Maputo',
        'user_id' => $owner->id,
    ]);

    $loan = Loan::create([
        'client_id' => $client->id,
        'principal' => 500,
        'interest_rate' => 20,
        'total_amount' => 600,
        'balance' => 500,
        'due_date' => now()->addMonth()->toDateString(),
        'status' => 'active',
    ]);

    Transaction::create([
        'loan_id' => $loan->id,
        'amount' => 100,
    ]);

    $this->actingAs($owner)
        ->get(route('pagamentos.history'))
        ->assertOk()
        ->assertSee('Cliente Histórico');

    $this->actingAs($other)
        ->get(route('pagamentos.history'))
        ->assertOk()
        ->assertDontSee('Cliente Histórico');
});

it('filters the server-paginated dashboard by client name', function () {
    $user = User::factory()->create();

    foreach ([
        ['name' => 'Alzira Matola', 'bi' => 'BI-SEARCH-1', 'phone' => '844000001'],
        ['name' => 'Mario Maputo', 'bi' => 'BI-SEARCH-2', 'phone' => '844000002'],
    ] as $data) {
        Client::create([
            'name' => $data['name'],
            'bi_number' => $data['bi'],
            'cell_number' => $data['phone'],
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);
    }

    $this->actingAs($user)
        ->get(route('dashboard', ['search' => 'Alzira']))
        ->assertOk()
        ->assertSee('Alzira Matola')
        ->assertDontSee('Mario Maputo')
        ->assertSee('Pesquisar nome, BI ou telefone');
});

it('calculates dashboard totals for the selected period and account', function () {
    Carbon::setTestNow('2026-11-23 12:00:00');

    try {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $client = Client::create([
            'name' => 'Cliente do período',
            'bi_number' => 'BI-PERIOD-1',
            'cell_number' => '846000001',
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);
        $loan = Loan::create([
            'client_id' => $client->id,
            'principal' => 1000,
            'interest_rate' => 20,
            'total_amount' => 1200,
            'balance' => 1100,
            'due_date' => '2026-11-20',
            'status' => 'active',
        ]);
        Transaction::create(['loan_id' => $loan->id, 'amount' => 100]);

        $outsidePeriodClient = Client::create([
            'name' => 'Cliente fora do período',
            'bi_number' => 'BI-PERIOD-2',
            'cell_number' => '846000002',
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);
        $outsidePeriodLoan = Loan::create([
            'client_id' => $outsidePeriodClient->id,
            'principal' => 500,
            'interest_rate' => 20,
            'total_amount' => 600,
            'balance' => 600,
            'due_date' => '2026-12-20',
            'status' => 'active',
        ]);
        $outsidePeriodLoan->forceFill(['created_at' => '2026-10-15 12:00:00'])->save();
        Transaction::create(['loan_id' => $outsidePeriodLoan->id, 'amount' => 75]);

        $otherClient = Client::create([
            'name' => 'Cliente de outra conta',
            'bi_number' => 'BI-PERIOD-3',
            'cell_number' => '846000003',
            'residence' => 'Maputo',
            'user_id' => $other->id,
        ]);
        Loan::create([
            'client_id' => $otherClient->id,
            'principal' => 900,
            'interest_rate' => 20,
            'total_amount' => 1080,
            'balance' => 1080,
            'due_date' => '2026-12-20',
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard', ['ano' => 2026, 'mes' => 11]))
            ->assertOk()
            ->assertViewHas('capitalNaRua', 1000.0)
            ->assertViewHas('totalGeralAPagar', 1200.0)
            ->assertViewHas('saldoAReceber', 1136.0)
            ->assertViewHas('capitalEmAtraso', 1136.0)
            ->assertViewHas('totalRecebido', 175.0)
            ->assertViewHas('emprestimosAtivos', 1)
            ->assertViewHas('contratosEmAtraso', 1);
    } finally {
        Carbon::setTestNow();
    }
});

it('downloads a payment receipt only for the owning manager', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $client = Client::create([
        'name' => 'Cliente do Recibo',
        'bi_number' => 'BI-RECEIPT',
        'cell_number' => '845000001',
        'residence' => 'Maputo',
        'user_id' => $owner->id,
    ]);
    $loan = Loan::create([
        'client_id' => $client->id,
        'principal' => 500,
        'interest_rate' => 20,
        'total_amount' => 600,
        'balance' => 500,
        'due_date' => now()->addMonth()->toDateString(),
        'status' => 'active',
    ]);
    $transaction = Transaction::create([
        'loan_id' => $loan->id,
        'amount' => 100,
    ]);

    $this->actingAs($owner)
        ->get(route('pagamentos.receipt', $transaction->id))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($other)
        ->get(route('pagamentos.receipt', $transaction->id))
        ->assertNotFound();
});

it('records whatsapp delivery attempts when credentials are absent', function () {
    config()->set('services.whatsapp.token', null);
    config()->set('services.whatsapp.phone_number_id', null);

    $user = User::factory()->create();
    $client = Client::create([
        'name' => 'Cliente WhatsApp',
        'bi_number' => 'BI-WHATSAPP',
        'cell_number' => '843000000',
        'residence' => 'Maputo',
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->from(route('clientes.show', $client->id))
        ->post(route('whatsapp.send'), [
            'client_id' => $client->id,
            'message' => 'Olá, este é um lembrete.',
        ])
        ->assertRedirect(route('clientes.show', $client->id))
        ->assertSessionHasErrors('whatsapp');

    $this->assertDatabaseHas('whatsapp_notification_logs', [
        'client_id' => $client->id,
        'status' => 'not_configured',
    ]);
});
