<?php $this->extend('layout/glass.nu.php'); ?>

@section('content')
<style>
  .auth-wrap { max-width: 420px; margin: 56px auto; padding: 0 18px; }
  .auth-card { background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 20px; padding: 28px; backdrop-filter: blur(18px); }
  .auth-title { font-size: 24px; font-weight: 800; margin-bottom: 6px; }
  .auth-sub { font-size: 13px; color: var(--text-secondary); margin-bottom: 22px; }
  .field { margin-bottom: 14px; }
  .field label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; }
  .field input[type="text"], .field input[type="password"], .field input[type="email"] {
    width: 100%; padding: 11px 13px; border-radius: 10px; border: 1px solid var(--glass-border);
    background: rgba(255,255,255,0.04); color: #fff; font-size: 14px; outline: none;
  }
  .field input:focus { border-color: var(--accent-cyan); }
  .remember { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-secondary); margin: 10px 0 18px; }
  .btn-auth {
    width: 100%; padding: 12px; border: none; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer;
    background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)); color: #090d16;
  }
  .alert-err { background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 14px; }
  .alert-ok { background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.4); color: #86efac; padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 14px; }
  .auth-foot { text-align: center; margin-top: 16px; font-size: 13px; color: var(--text-secondary); }
  .auth-foot a { color: var(--accent-cyan); text-decoration: none; font-weight: 600; }
  .demo-hint { margin-top: 16px; padding: 10px 12px; border-radius: 10px; background: rgba(0,242,254,0.06); border: 1px dashed rgba(0,242,254,0.25); font-size: 12px; color: var(--text-secondary); }
</style>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-title">Masuk ke Akun</div>
    <div class="auth-sub">Basic Auth bawaan nuPHP — silakan kustomisasi di <code>views/auth/login.nu.php</code></div>

    <?php if (!empty($error)): ?>
      <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="alert-ok"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="/login">
      <div class="field">
        <label>Email atau Username</label>
        <input type="text" name="identity" placeholder="admin@nuphp.local atau admin" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <label class="remember">
        <input type="checkbox" name="remember" value="1"> Ingat saya (30 hari)
      </label>
      <button type="submit" class="btn-auth">Masuk</button>
    </form>

    <div class="demo-hint">
      <b>Akun Starter:</b> <code>admin@nuphp.local</code> (atau <code>admin</code>) • Password: <code>password123</code>
    </div>

    <div class="auth-foot">
      Belum punya akun? <a href="/register">Daftar sekarang</a> • <a href="/">Beranda</a>
    </div>
  </div>
</div>
@endsection
