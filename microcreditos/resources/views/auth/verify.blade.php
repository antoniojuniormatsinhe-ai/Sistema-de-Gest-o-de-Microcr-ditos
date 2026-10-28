<div class="verify-container">
    <div class="verify-card">
        <h2>Verificação de Conta</h2>

        @if (session('verification_code'))
            <div style="background: #e2e8f0; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center;">
                <p style="margin: 0; font-size: 16px;">O seu código de verificação é:</p>
                <h2 style="margin: 5px 0 0 0; color: #1e293b;">{{ session('verification_code') }}</h2>
            </div>
        @endif

        <form method="POST" action="{{ route('verification.verify') }}">
            @csrf
            <div class="form-group">
                <label for="code">Insira o código de verificação:</label>
                <input type="text" name="code" id="code" required maxlength="6" autocomplete="off">
                @error('code')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">Confirmar Código</button>
        </form>
    </div>
</div>

<style>
    .verify-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background-color: #f3f4f6;
        font-family: system-ui, -apple-system, sans-serif;
    }
    .verify-card {
        width: 100%;
        max-width: 400px;
        padding: 32px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .verify-card h2 {
        font-size: 24px;
        font-weight: bold;
        text-align: center;
        color: #1f2937;
        margin-bottom: 24px;
        margin-top: 0;
    }
    .form-group {
        margin-bottom: 24px;
    }
    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }
    .form-group input {
        width: 100%;
        padding: 10px 16px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        outline: none;
        font-size: 18px;
        text-align: center;
        letter-spacing: 0.2em;
        box-sizing: border-box;
    }
    .form-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }
    .error-message {
        font-size: 14px;
        color: #dc2626;
        margin-top: 4px;
        display: block;
    }
    button[type="submit"] {
        width: 100%;
        padding: 10px 16px;
        background-color: #2563eb;
        color: #ffffff;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    button[type="submit"]:hover {
        background-color: #1d4ed8;
    }
</style>
