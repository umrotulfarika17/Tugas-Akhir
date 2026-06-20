{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — RedGuard</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --gd: #1A3D0F; --gm: #4A9030; --gl: #6DBF45; --gp: #E8F5DF;
      --rd: #962d22; --rm: #C0392B; --rp: #FDECEA;
      --border: #D4ECC0; --text: #2C3E22; --text2: #5A7A50; --text3: #9AB89A;
    }
    html, body { min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; background: #F0FAE8; color: var(--text); }

    .page { min-height: 100vh; display: flex; flex-direction: column; }

    /* NAV */
    .nav { background: var(--gd); padding: 14px 28px; display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid var(--rm); }
    .brand { display: flex; align-items: center; gap: 8px; text-decoration: none; }
    .brand-chili { font-size: 22px; }
    .brand-name { font-size: 16px; font-weight: 700; color: #fff; }
    .brand-name span { color: var(--gl); }
    .nav-right { font-size: 13px; color: #B8D4A0; }
    .nav-right a { color: var(--gl); text-decoration: none; font-weight: 600; }

    /* CENTER */
    .center { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }

    .auth-wrap { width: 100%; max-width: 420px; }

    .auth-top { text-align: center; margin-bottom: 28px; }
    .auth-top .icon { font-size: 36px; margin-bottom: 12px; display: block; }
    .auth-top h1 { font-size: 22px; font-weight: 700; color: var(--gd); margin-bottom: 6px; }
    .auth-top p { font-size: 13px; color: var(--text2); }

    .auth-card { background: #fff; border-radius: 16px; border: 0.5px solid var(--border); padding: 28px; }
    .auth-card .red-top { height: 4px; background: var(--rm); border-radius: 4px 4px 0 0; margin: -28px -28px 24px; }

    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .form-input {
      width: 100%; padding: 11px 14px; border: 0.5px solid var(--border);
      border-radius: 8px; font-size: 14px; color: var(--text); background: #fff;
      font-family: inherit; outline: none; transition: border-color 0.15s;
    }
    .form-input:focus { border-color: var(--rm); box-shadow: 0 0 0 3px rgba(192,57,43,0.08); }
    .form-input::placeholder { color: var(--text3); }
    .input-wrap { position: relative; }
    .input-wrap .form-input { padding-right: 40px; }
    .eye-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 15px; color: var(--text3); padding: 0; }

    .form-error { font-size: 12px; color: var(--rm); margin-top: 4px; }
    .form-footer { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
    .remember { display: flex; align-items: center; gap: 7px; font-size: 13px; color: var(--text2); cursor: pointer; }
    .remember input { accent-color: var(--rm); width: 15px; height: 15px; }
    .forgot { font-size: 13px; color: var(--rm); text-decoration: none; }
    .forgot:hover { text-decoration: underline; }

    .btn-submit { width: 100%; padding: 13px; background: var(--rm); color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; margin-bottom: 16px; transition: background 0.15s; }
    .btn-submit:hover { background: var(--rd); }

    .divider { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
    .divider-line { flex: 1; height: 0.5px; background: var(--border); }
    .divider-text { font-size: 12px; color: var(--text3); }

    .btn-google { width: 100%; padding: 11px; border: 0.5px solid var(--border); border-radius: 8px; font-size: 13px; font-weight: 500; font-family: inherit; color: var(--text); background: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.15s; }
    .btn-google:hover { background: var(--gp); }

    .switch-text { text-align: center; font-size: 13px; color: var(--text2); margin-top: 18px; }
    .switch-text a { color: var(--rm); font-weight: 600; text-decoration: none; }
    .switch-text a:hover { text-decoration: underline; }

    /* FOOTER */
    .page-footer { background: var(--gd); padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; border-top: 3px solid var(--rm); }
    .page-footer span { font-size: 12px; color: #6A8A60; }
  </style>
</head>
<body>
<div class="page">

  <nav class="nav">
    <a class="brand" href="/">
      <span class="brand-chili">🌶️</span>
      <span class="brand-name">Red<span>Guard</span></span>
    </a>
  </nav>

  <div class="center">
    <div class="auth-wrap">

      <div class="auth-top">
        <span class="icon">🌱</span>
        <h1>Selamat datang kembali</h1>
        <p>Masuk untuk melanjutkan diagnosa tanamanmu</p>
      </div>

      <div class="auth-card">
        <div class="red-top"></div>

        @if($errors->any())
          <div style="background:var(--rp);color:var(--rd);border:0.5px solid #F5C6C2;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;">
            ⚠️ {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="form-group">
            <label class="form-label">Alamat email</label>
            <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" autofocus required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label">Kata sandi</label>
            <div class="input-wrap">
              <input class="form-input" type="password" name="password" id="password" placeholder="Masukkan kata sandi" required>
              <button type="button" class="eye-toggle" onclick="togglePwd()">👁</button>
            </div>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-footer">
            <label class="remember">
              <input type="checkbox" name="remember"> Ingat saya
            </label>
            @if(Route::has('password.request'))
              <a class="forgot" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
          </div>

          <button type="submit" class="btn-submit">Masuk sekarang</button>
        </form>

        <div class="divider">
          <div class="divider-line"></div>
          <span class="divider-text">atau</span>
          <div class="divider-line"></div>
        </div>

        <div class="switch-text">
          Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
      </div>

    </div>
  </div>

  <footer class="page-footer">
    <span>© {{ date('Y') }} RedGuard — Sistem Pakar Tanaman</span>
    <span style="color:#B8D4A0;font-size:12px;font-weight:600;">🌶️ RedGuard</span>
  </footer>

</div>
<script>
function togglePwd() {
  const i = document.getElementById('password');
  i.type = i.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
