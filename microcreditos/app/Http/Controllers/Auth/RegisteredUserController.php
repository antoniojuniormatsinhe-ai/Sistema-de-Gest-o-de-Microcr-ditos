<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->email_verified_at) {
            throw ValidationException::withMessages([
                'email' => __('The email has already been taken.'),
            ]);
        }

        $code = rand(100000, 999999);

        if ($user) {
            $user->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'verification_code' => (string) $code,
                'code_expires_at' => Carbon::now()->addMinutes(10),
            ]);
        } else {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'verification_code' => (string) $code,
                'code_expires_at' => Carbon::now()->addMinutes(10),
            ]);
        }

        Http::withHeaders([
            'Authorization' => 'Bearer ' . env('RESEND_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.resend.com/emails', [
            'from' => 'onboarding@resend.dev',
            'to' => [$user->email],
            'subject' => 'Código de Verificação de Conta',
            'html' => "<div><h2>Código de Confirmação</h2><p>O seu código de verificação é: <strong>{$code}</strong></p><p>Este código expira em 10 minutos.</p></div>",
        ]);

        session(['verify_user_id' => $user->id]);

        Log::info("Código de Verificação: {$code} para {$user->email}");

        return redirect()->route('verification.notice')->with('verification_code', $code);
    }
}
