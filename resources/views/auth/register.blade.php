{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar — RedGuard</title>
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

    .nav { background: var(--gd); padding: 14px 28px; display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid var(--rm); }
    .brand { display: flex; align-items: center; gap: 8px; text-decoration: none; }
    .brand-chili { font-size: 22px; }
    .brand-name { font-size: 16px; font-weight: 700; color: #fff; }
    .brand-name span { color: var(--gl); }
    .nav-right { font-size: 13px; color: #B8D4A0; }
    .nav-right a { color: var(--gl); text-decoration: none; font-weight: 600; }

    .center { flex: 1; display: flex; align-items: center; justify-content: center; padding: 36px 20px; }
    .auth-wrap { width: 100%; max-width: 480px; }

    .auth-top { text-align: center; margin-bottom: 24px; }
    .auth-top .icon { font-size: 36px; margin-bottom: 10px; display: block; }
    .auth-top h1 { font-size: 22px; font-weight: 700; color: var(--gd); margin-bottom: 6px; }
    .auth-top p { font-size: 13px; color: var(--text2); }

    .auth-card { background: #fff; border-radius: 16px; border: 0.5px solid var(--border); padding: 28px; }
    .green-top { height: 4px; background: var(--gm); border-radius: 4px 4px 0 0; margin: -28px -28px 24px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .form-input {
      width: 100%; padding: 11px 14px; border: 0.5px solid var(--border);
      border-radius: 8px; font-size: 14px; color: var(--text); background: #fff;
      font-family: inherit; outline: none; transition: border-color 0.15s;
    }
    .form-input:focus { border-color: var(--gm); box-shadow: 0 0 0 3px rgba(74,144,48,0.08); }
    .form-input::placeholder { color: var(--text3); }
    .input-wrap { position: relative; }
    .input-wrap .form-input { padding-right: 40px; }
    .eye-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 15px; color: var(--text3); padding: 0; }
    .form-error { font-size: 12px; color: var(--rm); margin-top: 4px; }

    .strength-bar { display: flex; gap: 3px; margin-top: 8px; }
    .strength-seg { flex: 1; height: 3px; border-radius: 2px; background: #EEF8E5; transition: background 0.2s; }
    .strength-label { font-size: 11px; color: var(--text3); margin-top: 4px; }

    .btn-submit { width: 100%; padding: 13px; background: var(--gm); color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; margin-bottom: 16px; transition: background 0.15s; }
    .btn-submit:hover { background: var(--gd); }

    .terms { font-size: 12px; color: var(--text3); text-align: center; line-height: 1.6; margin-bottom: 16px; }
    .terms a { color: var(--rm); text-decoration: none; }

    .switch-text { text-align: center; font-size: 13px; color: var(--text2); }
    .switch-text a { color: var(--rm); font-weight: 600; text-decoration: none; }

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
    <span class="nav-right">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></span>
  </nav>

  <div class="center">
    <div class="auth-wrap">

      <div class="auth-top">
        <span class="icon">🌿</span>
        <h1>Buat akun baru</h1>
        <p>Bergabung dan mulai diagnosa tanamanmu secara gratis</p>
      </div>

      <div class="auth-card">
        <div class="green-top"></div>

        @if($errors->any())
          <div style="background:var(--rp);color:var(--rd);border:0.5px solid #F5C6C2;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;">
            ⚠️ {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
          @csrf

          <div class="form-group">
            <label class="form-label">Nama lengkap</label>
            <input class="form-input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" autofocus required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label">Alamat email</label>
            <input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label">Nomor telepon</label>
            <input class="form-input" type="text" name="no_telp" value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx">
            @error('no_telp') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label">Kata sandi</label>
            <div class="input-wrap">
              <input class="form-input" type="password" name="password" id="password" placeholder="Minimal 8 karakter" oninput="checkStrength(this.value)" required>
              <button type="button" class="eye-toggle" onclick="togglePwd('password')">👁</button>
            </div>
            <div class="strength-bar">
              <div class="strength-seg" id="s1"></div>
              <div class="strength-seg" id="s2"></div>
              <div class="strength-seg" id="s3"></div>
              <div class="strength-seg" id="s4"></div>
            </div>
            <div class="strength-label" id="strength-label">Masukkan kata sandi</div>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="form-label">Konfirmasi kata sandi</label>
            <div class="input-wrap">
              <input class="form-input" type="password" name="password_confirmation" id="password2" placeholder="Ulangi kata sandi" required>
              <button type="button" class="eye-toggle" onclick="togglePwd('password2')">👁</button>
            </div>
          </div>

          <div class="terms">
            Dengan mendaftar, kamu menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> RedGuard.
          </div>

          <button type="submit" class="btn-submit">Daftar sekarang</button>
        </form>

        <div class="switch-text">
          Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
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
function togglePwd(id) {
  const i = document.getElementById(id);
  i.type = i.type === 'password' ? 'text' : 'password';
}
function checkStrength(val) {
  const segs = [document.getElementById('s1'), document.getElementById('s2'), document.getElementById('s3'), document.getElementById('s4')];
  const label = document.getElementById('strength-label');
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const colors = ['#E74C3C','#E74C3C','#F39C12','#4A9030'];
  const labels = ['','Lemah','Cukup','Kuat','Sangat kuat'];
  segs.forEach((s, i) => {
    s.style.background = i < score ? colors[score - 1] : '#EEF8E5';
  });
  label.textContent = labels[score] || 'Masukkan kata sandi';
  label.style.color = score > 0 ? colors[score - 1] : '#9AB89A';
}
</script>
</body>
</html>
