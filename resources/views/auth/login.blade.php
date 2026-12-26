<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="login-head">
        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola katalog produk Suntoyo.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="login-field">
            <label for="email">{{ __('Email') }}</label>
            <div class="login-input">
                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username">
            </div>
            @if ($errors->get('email'))
                <ul class="login-errors">
                    @foreach ($errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="login-field">
            <label for="password">{{ __('Password') }}</label>
            <div class="login-input">
                <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
            </div>
            @if ($errors->get('password'))
                <ul class="login-errors">
                    @foreach ($errors->get('password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <label for="remember_me" class="login-remember">
            <input id="remember_me" type="checkbox" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>

        <button type="submit" class="login-submit">{{ __('Log in') }}</button>

        <a href="{{ route('catalog.index') }}" class="login-catalog">Lihat Katalog →</a>
    </form>

    <style>
        .login-head{text-align:center;margin-bottom:24px}
        .login-head h1{margin:0 0 6px;font-size:24px;font-weight:850;letter-spacing:-1px;color:var(--ink)}
        .login-head p{margin:0;font-size:12px;color:var(--muted)}
        .login-form{display:grid;gap:16px}
        .login-field{display:grid;gap:7px}
        .login-field label{font-size:12px;font-weight:750;color:#34343d}
        .login-input{height:44px;display:flex;align-items:center;gap:11px;padding:0 16px;border:1px solid rgba(255,255,255,.92);border-radius:31px;background:rgba(255,255,255,.68);box-shadow:0 9px 22px rgba(111,55,77,.07);transition:.2s}
        .login-input:focus-within{background:rgba(255,255,255,.88);border-color:rgba(227,6,19,.35);box-shadow:0 9px 22px rgba(227,6,19,.12)}
        .login-input svg{width:18px;height:18px;flex:none;fill:none;stroke:var(--red);stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
        .login-input input{border:0;outline:0;background:transparent;width:100%;font:inherit;font-size:13px;color:var(--ink)}
        .login-input input::placeholder{color:#9a9ba6}
        .login-errors{margin:0;padding-left:18px;font-size:11px;color:#dc2626;font-weight:600}
        .login-remember{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted);font-weight:600;cursor:pointer}
        .login-remember input{width:15px;height:15px;accent-color:var(--red);cursor:pointer}
        .login-submit{margin-top:4px;width:100%;height:44px;border:0;border-radius:16px;padding:0 20px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:#fff;font-size:13px;font-weight:750;box-shadow:0 11px 22px rgba(210,17,43,.16);cursor:pointer;transition:.2s}
        .login-submit:hover{filter:brightness(1.04);transform:translateY(-1px)}
        .login-catalog{display:block;text-align:center;margin-top:2px;font-size:12px;font-weight:700;color:var(--red);text-decoration:none}
        .login-catalog:hover{text-decoration:underline}
    </style>
</x-guest-layout>
