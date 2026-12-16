<?php
session_start();
$pageTitle = 'DeBSTea | A Sip of Pure Serenity';
$activePage = 'home';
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
    <button class="menu-toggle bebas-font" aria-label="Buka menu" aria-expanded="false">☰</button>
    <nav class="main-nav">
      <a class="active bebas-font" href="index.php">Home</a>
      <a class="bebas-font" href="informasi-produk.php">Informasi Produk</a>
      <a class="bebas-font" href="katalog-produk.php">Katalog Produk</a>
      <a class="bebas-font" href="informasi-stok.php">Informasi Stok</a>
    </nav>
    <?php
    $userName = $_SESSION['user_name'] ?? 'pelanggan';
    $userRole = $_SESSION['user_role'] ?? 'Pelanggan';
    ?>
    <div class="account-menu">
      <button type="button" class="account-trigger" aria-label="Menu akun" aria-expanded="false"
        aria-controls="accountDropdown">
        <img src="images/login.png" alt="Akun">
      </button>

      <div class="account-dropdown" id="accountDropdown" role="menu">
        <div class="account-header">
          <strong class="account-greeting">Halo, <?= htmlspecialchars($userName); ?></strong>
          <span class="account-role"><?= htmlspecialchars($userRole); ?></span>
        </div>

        <div class="account-divider"></div>

        <a href="pesanan-saya.php" class="account-item" role="menuitem">Pesanan Saya</a>
        <a href="pengaturan-akun.php" class="account-item" role="menuitem">Pengaturan Akun</a>
        <a href="logout.php" class="account-item" role="menuitem">Logout</a>
      </div>
    </div>
  </header>

  <main>

    <!-- HERO SECTION -->
    <section class="hero section-wrap">

      <div class="hero-copy">
        <p class="eyebrow">A Sip of Pure Serenity</p>

        <h1 class="hero-title">Brewed for Your Best Moments.</h1>

        <p class="bebas-font">
          Nikmati setiap tegukan teh hitam yang menghadirkan
          kehangatan dan ketenangan.
        </p>

        <a class="btn bebas-font" href="katalog-produk.php">Buy Now</a>
      </div>

      <!-- FRAME FOTO PRODUK -->
      <div class="image-placeholder hero-image arch-frame" role="img" aria-label="Foto produk DeBSTea">
        <img src="images/produk 110.jpg" alt="Produk DeBSTea">
      </div>

    </section>


    <!-- STORY SECTION -->
    <section class="story section-wrap">

      <!-- KARTU PERTAMA -->
      <div class="story-card">

        <div class="story-image">
          <img src="images/teh5.jpeg" alt="Daun teh hitam">
        </div>

        <div class="story-copy">
          <h2 class="bebas-font">Rasakan Kebaikan di Setiap Seduhan</h2>

          <p class="bebas-font">
            DeBSTea menghadirkan teh hitam pilihan dengan rasa
            dan aroma khas. Temani waktu santai, pekerjaan,
            maupun momen bersama orang terdekat dengan
            secangkir teh hangat.
          </p>
        </div>

      </div>


      <!-- KARTU KEDUA -->
      <div class="story-card reverse">

        <div class="story-image">
          <img src="images/teh3.jpg" alt="Secangkir teh">
        </div>

        <div class="story-copy">
          <h2 class="bebas-font">Sederhana, Alami, Menenangkan</h2>

          <p class="bebas-font">
            Dibuat dari 100% daun teh hitam untuk memberikan
            pengalaman minum teh yang nyaman dalam setiap sajian.
          </p>
        </div>

      </div>

    </section>

  </main>

  <footer class="site-footer" id="footer">
    <div class="footer-brand">
      <a class="brand footer-logo" href="index.php"><img src="images/logo.png?v=2" alt="Logo DeBSTea"
          class="brand-logo"></a>
      <p>A Sip of Pure Serenity</p>
      <div class="socials">
        <a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a>
        <a href="#" aria-label="Telegram">➤</a><a href="#" aria-label="WhatsApp">◉</a>
      </div>
    </div>
    <div class="footer-links">
      <h3 class="bebas-font">EXPLORE</h3>
      <a class="bebas-font" href="index.php">Home</a>
      <a class="bebas-font" href="informasi-produk.php">Informasi Produk</a>
      <a class="bebas-font" href="katalog-produk.php">Katalog Produk</a>
      <a class="bebas-font" href="informasi-stok.php">Informasi Stok</a>
    </div>
  </footer>

  <script src="script.js"></script>

</body>

</html>