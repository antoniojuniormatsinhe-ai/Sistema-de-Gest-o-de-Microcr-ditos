<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function notice()
    {
        return view('auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric|digits:6',
        ]);

        $userId = session('verify_user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['code' => 'Sessão expirada. Faça login novamente.']);
        }

        $user = User::findOrFail($userId);

        if ((string) $user->verification_code !== (string) $request->code || Carbon::now()->greaterThan($user->code_expires_at)) {
            return back()->withErrors(['code' => 'Código inválido ou expirado.']);
        }

        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->code_expires_at = null;
        $user->save();

        session()->forget('verify_user_id');
        Auth::login($user);

        return redirect()->route('dashboard.index')->with('success', 'Conta verificada com sucesso!');
    }
}
