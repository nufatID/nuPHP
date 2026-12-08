<?php $this->extend('layout/glass.nu.php'); ?>

@section('content')
<style>
  .auth-wrap { max-width: 420px; margin: 48px auto; padding: 0 18px; }
  .auth-card { background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 20px; padding: 28px; backdrop-filter: blur(18px); }
  .auth-title { font-size: 24px; font-weight: 800; margin-bottom: 6px; }
  .auth-sub { font-size: 13px; color: var(--text-secondary); margin-bottom: 22px; }
  .field { margin-bottom: 14px; }
  .field label { display: block; font-size: 12px; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px; }
  .field input {
    width: 100%; padding: 11px 13px; border-radius: 10px; border: 1px solid var(--glass-border);
    background: rgba(255,255,255,0.04); color: #fff; font-size: 14px; outline: none;
  }
  .field input:focus { border-color: var(--accent-cyan); }
  .btn-auth {
    width: 100%; padding: 12px; border: none; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer;
    background: linear-gradient(135deg, var(--accent-cyan), var(--accent-blue)); color: #090d16; margin-top: 6px;
  }
  .alert-err { background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5; padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 14px; }
  .auth-foot { text-align: center; margin-top: 16px; font-size: 13px; color: var(--text-secondary); }
  .auth-foot a { color: var(--accent-cyan); text-decoration: none; font-weight: 600; }
</style>

<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-title">Daftar Akun Baru</div>
    <div class="auth-sub">Tersimpan otomatis ke database SQLite / MySQL aktif</div>

    <?php if (!empty($error)): ?>
      <div class="alert-err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/register">
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="name" placeholder="Nama Anda" required>
      </div>
      <div class="field">
        <label>Username</label>
        <input type="text" name="username" placeholder="username_unik" required>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" placeholder="nama@email.com" required>
      </div>
      <div class="field">
        <label>Password (min. 6 karakter)</label>
        <input type="password" name="password" placeholder="••••••••" minlength="6" required>
      </div>
      <button type="submit" class="btn-auth">Buat Akun</button>
    </form>

    <div class="auth-foot">
      Sudah punya akun? <a href="/login">Masuk di sini</a> • <a href="/">Beranda</a>
    </div>
  </div>
</div>
@endsection
