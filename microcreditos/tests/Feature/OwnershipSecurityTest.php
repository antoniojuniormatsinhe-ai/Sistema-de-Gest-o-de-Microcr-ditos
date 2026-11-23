<?php

use App\Models\Client;
use App\Models\Loan;
use App\Models\User;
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
        ->assertDownload('extrato-geral-' . now()->format('Y-m-d') . '.csv');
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

    \App\Models\Transaction::create([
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
