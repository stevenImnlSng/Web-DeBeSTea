<?php
// Variabel opsional sebelum include: $title, $active ('home','produk','katalog','stokis'), $bare (header ringkas dengan tombol kembali), $back
$m = mitra();
$title = $title ?? ($m['nama_usaha'] ?? 'DeBSTea');
$active = $active ?? '';
$u = user();
$isAdmin = is_role('admin', 'staf', 'pemilik');
$inAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$logo = asset($m['logo'] ?? null, url('images/logo.png'));

function icon(string $n): string
{
  $p = [
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
    'menu' => '<path d="M9 6h12M9 12h12M9 18h12"/><circle cx="4" cy="6" r="1.3" fill="currentColor"/><circle cx="4" cy="12" r="1.3" fill="currentColor"/><circle cx="4" cy="18" r="1.3" fill="currentColor"/>',
    'pencil' => '<path d="M4 20h4L19 9l-4-4L4 16v4z"/>',
    'gear' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1"/>',
    'back' => '<path d="M15 5l-7 7 7 7"/>',
    'next' => '<path d="M9 5l7 7-7 7"/>',
    'box' => '<rect x="4" y="4" width="16" height="16" rx="1"/><path d="M9 4v7l3-2 3 2V4"/>',
    'truck' => '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
    'star' => '<path d="M12 3l2.8 5.8 6.2.9-4.5 4.4 1 6.2L12 17.4 6.5 20.3l1-6.2L3 9.7l6.2-.9z"/>',
    'pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/><rect x="7" y="13" width="3" height="3"/>',
    'plus' => '<circle cx="12" cy="12" r="10"/><path d="M12 7v10M7 12h10"/>',
    'fb' => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v7h4v-7h3l1-4h-4V8z" fill="currentColor" stroke="none"/>',
    'ig' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>',
    'tg' => '<path d="M21 4 3 11l6 2 2 6 3-4 5 4z" fill="currentColor" stroke="none"/>',
    'wa' => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9c0 3 3 6 6 6l1-1.5-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z" fill="currentColor"/>',
  ][$n] ?? '';
  return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | <?= e($m['nama_usaha'] ?? 'DeBSTea') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/style.css') ?>">
  <link rel="icon" href="<?= $logo ?>">
</head>

<body>
  <?php if (!empty($bare)): ?>
    <header class="bar-header">
      <a href="<?= url($back ?? 'index.html') ?>" class="back-btn" aria-label="Kembali"><?= icon('back') ?></a>
      <h1><?= e($title) ?></h1>
    </header>
  <?php else: ?>
    <header class="site-header">
      <a class="brand" href="<?= url($inAdmin ? 'admin/index.php' : 'index.php') ?>">
        <img src="<?= $logo ?>" alt="Logo <?= e($m['nama_usaha'] ?? 'DeBSTea') ?>" class="brand-logo">
        <?php if ($inAdmin): ?><span class="edit-dot" title="Mode admin"><?= icon('pencil') ?></span><?php endif; ?>
      </a>

      <nav class="main-nav" id="mainNav">
        <?php if ($inAdmin): ?>
          <a href="<?= url('admin/profil.php') ?>" class="<?= $active === 'home' ? 'active' : '' ?>">Home
            <?= icon('pencil') ?></a>
          <a href="<?= url('admin/produk.php') ?>" class="<?= $active === 'produk' ? 'active' : '' ?>">Informasi Produk
            <?= icon('pencil') ?></a>
          <a href="<?= url('admin/katalog.php') ?>" class="<?= $active === 'katalog' ? 'active' : '' ?>">Katalog Produk
            <?= icon('pencil') ?></a>
          <a href="<?= url('admin/stokis.php') ?>" class="<?= $active === 'stokis' ? 'active' : '' ?>">Informasi Stokis
            <?= icon('pencil') ?></a>
        <?php else: ?>
          <a href="<?= url('index.php') ?>" class="<?= $active === 'home' ? 'active' : '' ?>">Home</a>
          <a href="<?= url('produk.php') ?>" class="<?= $active === 'produk' ? 'active' : '' ?>">Informasi Produk</a>
          <a href="<?= url('katalog.php') ?>" class="<?= $active === 'katalog' ? 'active' : '' ?>">Katalog Produk</a>
          <a href="<?= url('stokis.php') ?>" class="<?= $active === 'stokis' ? 'active' : '' ?>">Informasi Stokis</a>
        <?php endif; ?>
      </nav>

      <div class="header-actions">
        <div class="dropdown">
          <button class="icon-btn <?= $u ? 'filled' : '' ?>" data-toggle="accountMenu"
            aria-label="Akun"><?= icon('user') ?></button>
          <div class="dropdown-menu" id="accountMenu">
            <?php if ($u): ?>
              <span class="dropdown-head">Halo, <?= e($u['nama']) ?><small><?= e(ucfirst($u['peran'])) ?></small></span>
              <?php if ($isAdmin): ?>
                <a href="<?= url('admin/index.php') ?>">Dashboard Admin</a>
                <a href="<?= url('index.php') ?>" target="_blank">Pratinjau Landing Page</a>
              <?php else: ?>
                <a href="<?= url('pesanan.php') ?>">Pesanan Saya</a>
              <?php endif; ?>
              <a href="<?= url('pengaturan.php') ?>">Pengaturan Akun</a>
              <form action="<?= url('logout.php') ?>" method="post"><?= csrf_field() ?><button type="submit">Logout</button>
              </form>
            <?php else: ?>
              <a href="<?= url('login.php') ?>">Login</a>
              <a href="<?= url('daftar.php') ?>">Daftar Akun</a>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($inAdmin): ?>
          <div class="dropdown">
            <button class="icon-btn plain" data-toggle="adminMenu" aria-label="Menu admin"><?= icon('menu') ?></button>
            <div class="dropdown-menu" id="adminMenu">
              <a href="<?= url('admin/index.php') ?>">Dashboard</a>
              <a href="<?= url('admin/keuangan.php') ?>">Keuangan & Laporan</a>
              <?php if (is_role('admin', 'staf')): ?>
                <a href="<?= url('admin/profil.php') ?>">Landing Page Manager</a>
                <a href="<?= url('admin/katalog.php') ?>">Kelola Produk</a>
                <a href="<?= url('admin/kategori.php') ?>">Kategori</a>
                <a href="<?= url('admin/stok.php') ?>">Stok</a>
                <a href="<?= url('admin/stokis.php') ?>">Stokis</a>
                <a href="<?= url('admin/pesanan.php') ?>">Kelola Pesanan</a>
                <a href="<?= url('admin/ulasan.php') ?>">Ulasan</a>
              <?php endif; ?>
            </div>
          </div>
        <?php else: ?>
          <button class="icon-btn plain menu-toggle" data-toggle="mainNav"
            aria-label="Buka menu"><?= icon('menu') ?></button>
        <?php endif; ?>
      </div>
    </header>
  <?php endif; ?>
  <main>
    <?= show_flash() ?>