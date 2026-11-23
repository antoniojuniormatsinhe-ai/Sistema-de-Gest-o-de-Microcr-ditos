<?php

use App\Models\Client;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2026-11-23 06:00:00');
    config()->set([
        'services.whatsapp.token' => 'test-token',
        'services.whatsapp.phone_number_id' => 'test-phone-id',
        'services.whatsapp.reminder_template' => 'approved_loan_reminder',
        'services.whatsapp.reminder_language' => 'pt_BR',
        'services.whatsapp.reminder_days_before' => 3,
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('sends upcoming and recurring overdue reminders only to opted-in clients and avoids duplicates', function () {
    Http::fake([
        'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
    ]);

    $user = User::factory()->create();
    $makeClient = function (string $suffix, bool $consent) use ($user) {
        return Client::create([
            'name' => "Cliente {$suffix}",
            'bi_number' => "BI-REMINDER-{$suffix}",
            'cell_number' => '84' . str_pad((string) random_int(1000000, 9999999), 7, '0'),
            'residence' => 'Maputo',
            'user_id' => $user->id,
            'whatsapp_reminder_consent' => $consent,
            'whatsapp_reminder_consent_at' => $consent ? now() : null,
        ]);
    };
    $makeLoan = function (Client $client, string $dueDate) {
        return Loan::create([
            'client_id' => $client->id,
            'principal' => 1000,
            'interest_rate' => 20,
            'total_amount' => 1200,
            'balance' => 1000,
            'due_date' => $dueDate,
            'status' => 'active',
        ]);
    };

    $upcoming = $makeClient('UPCOMING', true);
    $upcomingLoan = $makeLoan($upcoming, '2026-11-26');
    $overdue = $makeClient('OVERDUE', true);
    $overdueLoan = $makeLoan($overdue, '2026-11-22');
    $notConsented = $makeClient('NO-CONSENT', false);
    $makeLoan($notConsented, '2026-11-26');

    $this->artisan('whatsapp:send-loan-reminders')->assertSuccessful();
    $this->artisan('whatsapp:send-loan-reminders')->assertSuccessful();

    $this->assertDatabaseCount('whatsapp_notification_logs', 2);
    $this->assertDatabaseHas('whatsapp_notification_logs', [
        'loan_id' => $upcomingLoan->id,
        'notification_type' => 'upcoming',
        'status' => 'sent',
        'phone' => '258' . substr((string) $upcoming->cell_number, -9),
    ]);
    $this->assertDatabaseHas('whatsapp_notification_logs', [
        'loan_id' => $overdueLoan->id,
        'notification_type' => 'overdue',
        'status' => 'sent',
    ]);
    Http::assertSentCount(2);
    Http::assertSent(fn ($request) =>
        $request['type'] === 'template'
        && $request['template']['name'] === 'approved_loan_reminder'
        && count($request['template']['components'][0]['parameters']) === 4
    );
});

it('does not send reminders if the WhatsApp template or credentials are missing', function () {
    config()->set('services.whatsapp.reminder_template', null);

    $this->artisan('whatsapp:send-loan-reminders')->assertFailed();
    Http::assertNothingSent();
    $this->assertDatabaseCount('whatsapp_notification_logs', 0);
});

it('records the client reminder consent when creating the client profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('clientes.store'), [
            'name' => 'Cliente com Consentimento',
            'bi_number' => 'BI-CONSENT-TEST',
            'cell_number' => '849000001',
            'residence' => 'Maputo',
            'whatsapp_reminder_consent' => '1',
        ])
        ->assertRedirect(route('dashboard.index'));

    $client = Client::where('bi_number', 'BI-CONSENT-TEST')->firstOrFail();
    expect($client->whatsapp_reminder_consent)->toBeTrue()
        ->and($client->whatsapp_reminder_consent_at)->not->toBeNull();
});
