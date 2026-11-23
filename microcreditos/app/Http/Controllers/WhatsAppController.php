<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Loan;
use App\Models\WhatsappNotificationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WhatsAppController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'loan_id' => ['nullable', 'integer', 'exists:loans,id'],
            'message' => ['required', 'string', 'max:1500'],
        ]);

        $client = Client::withoutGlobalScopes()
            ->whereKey($validated['client_id'])
            ->where('user_id', Auth::id())
            ->first();

        if (!$client) {
            abort(403, 'Acesso Negado.');
        }

        $loanId = $validated['loan_id'] ?? null;
        if ($loanId) {
            $loan = Loan::whereKey($loanId)
                ->where('client_id', $client->id)
                ->first();

            if (!$loan) {
                abort(403, 'Acesso Negado.');
            }
        }

        $phone = preg_replace('/[^0-9]/', '', (string) $client->cell_number);
        if (str_starts_with($phone, '258')) {
            $phone = substr($phone, 3);
        }
        $phone = '258' . ltrim($phone, '0');

        $log = WhatsappNotificationLog::create([
            'user_id' => Auth::id(),
            'client_id' => $client->id,
            'loan_id' => $loanId,
            'phone' => $phone,
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');

        if (!$token || !$phoneNumberId) {
            $log->update([
                'status' => 'not_configured',
                'provider_response' => 'Credenciais da WhatsApp Cloud API não configuradas.',
            ]);

            return back()->withErrors([
                'whatsapp' => 'A API não está configurada. Configure WHATSAPP_ACCESS_TOKEN e WHATSAPP_PHONE_NUMBER_ID no servidor.',
            ]);
        }

        $version = config('services.whatsapp.api_version', 'v22.0');

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->post("https://graph.facebook.com/{$version}/{$phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $phone,
                    'type' => 'text',
                    'text' => ['body' => $validated['message']],
                ]);

            $log->update([
                'status' => $response->successful() ? 'sent' : 'failed',
                'provider_response' => $response->body(),
            ]);
        } catch (\Throwable $exception) {
            $log->update([
                'status' => 'failed',
                'provider_response' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'whatsapp' => 'Não foi possível comunicar com a WhatsApp Cloud API.',
            ]);
        }

        if (!$response->successful()) {
            return back()->withErrors([
                'whatsapp' => 'A WhatsApp Cloud API rejeitou o envio.',
            ]);
        }

        return back()->with('success', 'Mensagem enviada por WhatsApp.');
    }
}
