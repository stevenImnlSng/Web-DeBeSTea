<?php
$pageTitle = 'Informasi Stok | DeBSTea';
$activePage = 'stok';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <header class="site-header">
    <a class="brand" href="index.php">
      <img src="images/logo.png?v=2" alt="Logo DeBSTea" class="brand-logo">
    </a>
    <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="main-nav">
      <a href="index.php">Home</a>
      <a href="informasi-produk.php">Informasi Produk</a>
      <a href="katalog-produk.php">Katalog Produk</a>
      <a class="active" href="informasi-stok.php">Informasi Stok</a>
    </nav>
    <a class="account" href="login.php" aria-label="Akun">
      <img src="images/login.png" alt="Akun">
    </a>
  </header>

  <main class="stock section-wrap">
    <div class="catalog-heading">
      <p class="eyebrow">Ketersediaan produk</p>
      <h1>Informasi Stok</h1>
      <p class="muted">Pilih produk untuk melihat status ketersediaannya.</p>
    </div>
    <section class="stock-grid">
      <article class="stock-card">
        <div class="image-placeholder stock-photo"><span>Foto Produk</span></div>
        <div class="stock-content">
          <h2>Teh Hitam 110 gram</h2>
          <p class="stock-status available">Tersedia</p>
          <p>Stok: Hubungi admin</p>
        </div>
      </article>
      <article class="stock-card">
        <div class="image-placeholder stock-photo"><span>Foto Produk</span></div>
        <div class="stock-content">
          <h2>Teh Hitam 55 gram</h2>
          <p class="stock-status available">Tersedia</p>
          <p>Stok: Hubungi admin</p>
        </div>
      </article>
      <article class="stock-card">
        <div class="image-placeholder stock-photo"><span>Foto Produk</span></div>
        <div class="stock-content">
          <h2>Paket Teh DeBSTea</h2>
          <p class="stock-status check-stock">Cek ketersediaan</p>
          <p>Stok: Hubungi admin</p>
        </div>
      </article>
      <article class="stock-card">
        <div class="image-placeholder stock-photo"><span>Foto Produk</span></div>
        <div class="stock-content">
          <h2>Produk lainnya</h2>
          <p class="stock-status check-stock">Cek ketersediaan</p>
          <p>Stok: Hubungi admin</p>
        </div>
      </article>
    </section>
  </main>

  <footer class="site-footer" id="footer">
    <div class="footer-brand">
      <a class="brand footer-logo" href="index.php"><img src="images/logo.png?v=2" alt="Logo DeBSTea"
          class="brand-logo"></a>
      <p>A Sip of Pure Serenity</p>
      <div class="socials"><a href="#">f</a><a href="#">◎</a><a href="#">➤</a><a href="#">◉</a></div>
    </div>
    <div class="footer-links">
      <h3>EXPLORE</h3>
      <a href="index.php">Home</a>
      <a href="informasi-produk.php">Informasi Produk</a>
      <a href="katalog-produk.php">Katalog Produk</a>
      <a href="informasi-stok.php">Informasi Stok</a>
    </div>
  </footer>
  <script src="script.js"></script>
</body>

</html>