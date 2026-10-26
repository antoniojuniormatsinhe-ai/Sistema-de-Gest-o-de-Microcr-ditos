<form method="POST" action="{{ route('verification.verify') }}">
    @csrf
    <div>
        <label>Insira o código enviado para o seu e-mail:</label>
        <input type="text" name="code" required maxlength="6">
        @error('code')
            <span>{{ $message }}</span>
        @enderror
    </div>
    <button type="submit">Confirmar Código</button>
</form>
