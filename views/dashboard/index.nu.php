<?php $this->extend('layout/glass.nu.php'); ?>

@section('content')
<style>
  .dash-wrap { max-width: 780px; margin: 48px auto; padding: 0 18px; }
  .dash-card { background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 20px; padding: 26px; backdrop-filter: blur(18px); margin-bottom: 18px; }
  .dash-top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
  .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; background: rgba(0,242,254,0.12); color: var(--accent-cyan); border: 1px solid rgba(0,242,254,0.3); }
  .btn-out { background: rgba(239,68,68,0.18); color: #fca5a5; border: 1px solid rgba(239,68,68,0.4); padding: 9px 16px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 13px; }
  .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 18px; }
  .info-box { background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); border-radius: 12px; padding: 14px; }
  .info-k { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
  .info-v { font-size: 15px; font-weight: 700; margin-top: 4px; }
</style>

<div class="dash-wrap">
  <div class="dash-card">
    <div class="dash-top">
      <div>
        <span class="badge">● AUTHENTICATED</span>
        <h1 style="font-size:26px;margin-top:8px;">Halo, <?= htmlspecialchars($user->name ?? 'User') ?>! 👋</h1>
        <p style="font-size:13px;color:var(--text-secondary);margin-top:4px;">Halaman ini diproteksi oleh <code>Auth::requireLogin()</code>. Kustomisasi di <code>views/dashboard/index.nu.php</code>.</p>
      </div>
      <a class="btn-out" href="/logout">Keluar</a>
    </div>

    <div class="info-grid">
      <div class="info-box">
        <div class="info-k">Username</div>
        <div class="info-v">@<?= htmlspecialchars($user->username ?? '-') ?></div>
      </div>
      <div class="info-box">
        <div class="info-k">Email</div>
        <div class="info-v"><?= htmlspecialchars($user->email ?? '-') ?></div>
      </div>
      <div class="info-box">
        <div class="info-k">Role</div>
        <div class="info-v"><?= htmlspecialchars($user->role ?? 'user') ?></div>
      </div>
      <div class="info-box">
        <div class="info-k">Database Driver</div>
        <div class="info-v"><?= htmlspecialchars(defined('DB_DRIVER') ? DB_DRIVER : 'sqlite') ?></div>
      </div>
    </div>
  </div>
</div>
@endsection
