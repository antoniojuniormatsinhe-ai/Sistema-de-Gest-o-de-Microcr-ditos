<?php

use App\Models\Client;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;

it('rounds loan interest to cents and records exact payment amounts', function () {
    $user = User::factory()->create();
    $client = Client::create([
        'name' => 'Cliente de precisão',
        'bi_number' => 'BI-PRECISION-1',
        'cell_number' => '847000010',
        'residence' => 'Maputo',
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->post(route('emprestimos.store'), [
            'client_id' => $client->id,
            'principal' => '1.00',
            'interest_rate' => '0.50',
            'due_date' => now()->addDay()->toDateString(),
        ])
        ->assertRedirect(route('dashboard.index'));

    $loan = Loan::query()->where('client_id', $client->id)->firstOrFail();
    $this->assertDatabaseHas('loans', ['id' => $loan->id, 'total_amount' => '1.01', 'balance' => '1.01']);

    $this->post(route('pagamentos.store'), [
        'loan_id' => $loan->id,
        'amount_paid' => '0.01',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('loans', ['id' => $loan->id, 'balance' => '1.00']);
    $this->assertDatabaseHas('transactions', ['loan_id' => $loan->id, 'amount' => '0.01']);

    $this->put(route('emprestimos.update', $loan->id), [
        'principal' => '2.00',
        'interest_rate' => '0.50',
        'due_date' => now()->addMonth()->toDateString(),
    ])->assertRedirect(route('clientes.show', $client->id));

    $this->assertDatabaseHas('loans', ['id' => $loan->id, 'total_amount' => '2.01', 'balance' => '2.00']);
    $this->get(route('clientes.show', $client->id))->assertOk()->assertSee('Histórico de pagamentos');
    $this->get(route('clientes.print', $client->id))->assertOk();
    $this->get(route('relatorio.pdf'))->assertOk();
});

it('calculates daily penalties and dashboard totals in cents', function () {
    Carbon::setTestNow('2026-12-10 12:00:00');

    try {
        $user = User::factory()->create();
        $client = Client::create([
            'name' => 'Cliente com mora decimal',
            'bi_number' => 'BI-PRECISION-2',
            'cell_number' => '847000011',
            'residence' => 'Maputo',
            'user_id' => $user->id,
        ]);

        $overdueLoan = Loan::create([
            'client_id' => $client->id,
            'principal' => '1000.55',
            'interest_rate' => '0.00',
            'total_amount' => '1000.55',
            'balance' => '1000.55',
            'due_date' => '2026-12-09',
            'status' => 'active',
        ]);
        expect($overdueLoan->getCurrentBalanceCents())->toBe(101056);

        foreach ([
            ['amount' => '0.10', 'due_date' => '2026-12-20'],
            ['amount' => '0.20', 'due_date' => '2026-12-20'],
        ] as $data) {
            Loan::create([
                'client_id' => $client->id,
                'principal' => $data['amount'],
                'interest_rate' => '0.00',
                'total_amount' => $data['amount'],
                'balance' => $data['amount'],
                'due_date' => $data['due_date'],
                'status' => 'active',
            ]);
        }

        Loan::create([
            'client_id' => $client->id,
            'principal' => '1.00',
            'interest_rate' => '0.00',
            'total_amount' => '1000.00',
            'balance' => '-5.00',
            'due_date' => '2026-12-01',
            'status' => 'paid',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertViewHas('saldoAReceber', 1010.86);
    } finally {
        Carbon::setTestNow();
    }
});
