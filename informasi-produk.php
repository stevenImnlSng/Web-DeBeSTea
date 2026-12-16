<?php
$pageTitle = 'Informasi Produk | DeBSTea';
$activePage = 'produk';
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
    <nav class="main-nav">
      <a href="index.php">Home</a>
      <a class="active" href="informasi-produk.php">Informasi Produk</a>
      <a href="katalog-produk.php">Katalog Produk</a>
      <a href="informasi-stok.php">Informasi Stok</a>
    </nav>
    <a class="account" href="login.php" aria-label="Akun">
      <img src="images/login.png" alt="Akun">
    </a>
  </header>

  <main class="product-info section-wrap">
    <section class="product-overview">
      <div class="product-gallery">
        <div class="image-placeholder product-main-image"><span>Foto Produk</span></div>
        <div class="thumbnails">
          <div class="image-placeholder"><span>Foto 1</span></div>
          <div class="image-placeholder"><span>Foto 2</span></div>
          <div class="image-placeholder"><span>Foto 3</span></div>
        </div>
      </div>
      <div class="product-details">
        <p class="eyebrow">DeBSTea • Teh Pilihan</p>
        <h1>Teh Hitam DeBSTea</h1>
        <div class="detail-line"><strong>Berat</strong><span>110 gram &amp; 55 gram</span></div>
        <div class="detail-line"><strong>Komposisi</strong><span>100% Daun teh hitam</span></div>
        <div class="detail-line"><strong>Kategori</strong><span>Teh Hitam</span></div>
        <a class="btn" href="katalog-produk.php">Lihat Katalog</a>
      </div>
    </section>

    <section class="brewing">
      <p class="eyebrow">Panduan</p>
      <h2>Cara Menyeduh</h2>
      <div class="steps">
        <article class="step-card"><span class="step-number">01</span>
          <p>Siapkan air panas dan cangkir bersih.</p>
        </article>
        <article class="step-card"><span class="step-number">02</span>
          <p>Masukkan teh hitam secukupnya ke dalam cangkir atau teko.</p>
        </article>
        <article class="step-card"><span class="step-number">03</span>
          <p>Tuangkan air panas, lalu diamkan selama 3–5 menit.</p>
        </article>
        <article class="step-card"><span class="step-number">04</span>
          <p>Saring teh dan nikmati selagi hangat.</p>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer" id="footer">
    <div class="footer-brand">
      <a class="brand footer-logo" href="index.php"><img src="images/logo.png?v=2" alt="Logo DeBSTea" class="brand-logo"></a>
      <p>A Sip of Pure Serenity</p>
      <div class="socials">
        <a href="#" aria-label="Facebook">f</a>
        <a href="#" aria-label="Instagram">◎</a>
        <a href="#" aria-label="Telegram">➤</a>
        <a href="#" aria-label="WhatsApp">◉</a>
      </div>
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