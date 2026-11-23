<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\WhatsappNotificationLog;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SendLoanReminders extends Command
{
    protected $signature = 'whatsapp:send-loan-reminders';

    protected $description = 'Send scheduled WhatsApp reminders for due and overdue loans';

    public function handle(): int
    {
        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $template = config('services.whatsapp.reminder_template');

        if (!$token || !$phoneNumberId || !$template) {
            $this->error('Configure WhatsApp credentials and an approved reminder template before running this command.');

            return self::FAILURE;
        }

        $today = CarbonImmutable::now('Africa/Maputo')->startOfDay();
        $daysBefore = max(1, (int) config('services.whatsapp.reminder_days_before', 3));
        $sent = 0;
        $failed = 0;

        Loan::query()
            ->where('balance', '>', 0)
            ->whereHas('client', fn ($query) => $query
                ->whereNotNull('user_id')
                ->where('whatsapp_reminder_consent', true))
            ->with('client')
            ->chunkById(100, function ($loans) use ($today, $daysBefore, $token, $phoneNumberId, $template, &$sent, &$failed) {
                foreach ($loans as $loan) {
                    $client = $loan->client;
                    if (!$client) {
                        continue;
                    }

                    $dueDate = CarbonImmutable::parse($loan->getRawOriginal('due_date'), 'Africa/Maputo')->startOfDay();
                    $daysOverdue = $dueDate->lt($today) ? (int) $dueDate->diffInDays($today) : 0;

                    if ($dueDate->isSameDay($today->addDays($daysBefore))) {
                        $type = 'upcoming';
                        $reminderKey = "upcoming:{$loan->id}:{$dueDate->toDateString()}";
                        $statusText = "vence em {$daysBefore} dias";
                    } elseif ($daysOverdue > 0 && (($daysOverdue - 1) % 7 === 0)) {
                        $type = 'overdue';
                        $reminderKey = "overdue:{$loan->id}:{$daysOverdue}";
                        $statusText = 'está em atraso';
                    } else {
                        continue;
                    }

                    $phone = preg_replace('/\D+/', '', (string) $client->cell_number);
                    if (str_starts_with($phone, '258')) {
                        $phone = substr($phone, 3);
                    }
                    $phone = ltrim($phone, '0');

                    if (!preg_match('/^\d{9}$/', $phone)) {
                        $this->warn("Skipping client {$client->id}: invalid Mozambique phone number.");
                        continue;
                    }

                    $phone = '258' . $phone;
                    $log = WhatsappNotificationLog::firstOrCreate(
                        ['reminder_key' => $reminderKey],
                        [
                            'user_id' => $client->user_id,
                            'client_id' => $client->id,
                            'loan_id' => $loan->id,
                            'phone' => $phone,
                            'message' => "Loan reminder: {$client->name}, {$statusText}.",
                            'status' => 'pending',
                            'notification_type' => $type,
                        ],
                    );

                    if (!$log->wasRecentlyCreated) {
                        continue;
                    }

                    try {
                        $response = Http::withToken($token)
                            ->acceptJson()
                            ->timeout(15)
                            ->post(sprintf(
                                'https://graph.facebook.com/%s/%s/messages',
                                config('services.whatsapp.api_version', 'v22.0'),
                                $phoneNumberId,
                            ), [
                                'messaging_product' => 'whatsapp',
                                'to' => $phone,
                                'type' => 'template',
                                'template' => [
                                    'name' => $template,
                                    'language' => ['code' => config('services.whatsapp.reminder_language', 'pt_BR')],
                                    'components' => [[
                                        'type' => 'body',
                                        'parameters' => [
                                            ['type' => 'text', 'text' => $client->name],
                                            ['type' => 'text', 'text' => $statusText],
                                            ['type' => 'text', 'text' => $dueDate->format('d/m/Y')],
                                            ['type' => 'text', 'text' => number_format((float) $loan->balance, 2, '.', '') . ' MT'],
                                        ],
                                    ]],
                                ],
                            ]);

                        $log->update([
                            'status' => $response->successful() ? 'sent' : 'failed',
                            'provider_response' => mb_substr($response->body(), 0, 60000),
                        ]);

                        if ($response->successful()) {
                            $sent++;
                        } else {
                            $failed++;
                            $this->error("WhatsApp rejected reminder for loan {$loan->id}.");
                        }
                    } catch (\Throwable $exception) {
                        $log->update([
                            'status' => 'failed',
                            'provider_response' => mb_substr($exception->getMessage(), 0, 60000),
                        ]);

                        $failed++;
                        $this->error("Could not send reminder for loan {$loan->id}: {$exception->getMessage()}");
                    }
                }
            });

        $this->info("Reminders sent: {$sent}; failed: {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
