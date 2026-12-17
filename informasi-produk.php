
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

  <!-- HEADER -->
  <header class="site-header">

    <a class="brand" href="index.php">
      <img src="images/logo.png?v=2"
           alt="Logo DeBSTea"
           class="brand-logo">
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


  <!-- KONTEN UTAMA -->
  <main class="product-info section-wrap">

    <!-- INFORMASI PRODUK -->
    <section class="product-overview">

      <!-- GALERI FOTO -->
      <div class="product-gallery">

        <!-- FOTO UTAMA -->
        <div class="product-main-image">
          <img
            id="mainProductImage"
            src="images/produk 110.jpg"
            alt="Teh Hitam DeBSTea 110 Gram">
        </div>

        <!-- FOTO THUMBNAIL -->
        <div class="thumbnails">

          <div class="thumbnail-item">
            <img
              src="images/produk 110.jpg"
              alt="Teh Hitam 110 Gram">
            <span>110 Gram</span>
          </div>

          <div class="thumbnail-item">
            <img
              src="images/produk 55 gr.jpg"
              alt="Teh Hitam 55 Gram">
            <span>55 Gram</span>
          </div>

        </div>

      </div>


      <!-- DETAIL PRODUK -->
      <div class="product-details">

        <p class="eyebrow">
          DeBSTea • Teh Pilihan
        </p>

        <h1>Teh Hitam DeBSTea</h1>

        <div class="detail-line">
          <strong>Berat</strong>
          <span>110 gram &amp; 55 gram</span>
        </div>

        <div class="detail-line">
          <strong>Komposisi</strong>
          <span>100% Daun teh hitam</span>
        </div>

        <div class="detail-line">
          <strong>Kategori</strong>
          <span>Teh Hitam</span>
        </div>

        <a class="btn" href="katalog-produk.php">
          Lihat Katalog
        </a>

      </div>

    </section>


    <!-- CARA MENYEDUH -->
    <section class="brewing">

      <p class="eyebrow">Panduan</p>

      <h2>Cara Menyeduh</h2>

      <div class="steps">

        <article class="step-card">
          <span class="step-number">01</span>
          <p>
            Siapkan air panas dan cangkir bersih.
          </p>
        </article>

        <article class="step-card">
          <span class="step-number">02</span>
          <p>
            Masukkan teh hitam secukupnya ke dalam
            cangkir atau teko.
          </p>
        </article>

        <article class="step-card">
          <span class="step-number">03</span>
          <p>
            Tuangkan air panas, lalu diamkan selama
            3–5 menit.
          </p>
        </article>

        <article class="step-card">
          <span class="step-number">04</span>
          <p>
            Saring teh dan nikmati selagi hangat.
          </p>
        </article>

      </div>

    </section>

  </main>


  <!-- FOOTER -->
  <footer class="site-footer" id="footer">

    <div class="footer-brand">

      <a class="brand footer-logo" href="index.php">
        <img
          src="images/logo.png?v=2"
          alt="Logo DeBSTea"
          class="brand-logo">
      </a>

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


  <!-- JAVASCRIPT -->
  <script src="script.js"></script>

  <script>

    // Mengambil elemen gambar utama
    const mainImage = document.getElementById(
      'mainProductImage'
    );

    // Mengambil semua gambar thumbnail
    const thumbnails = document.querySelectorAll(
      '.thumbnails img'
    );

    // Mengganti gambar utama ketika thumbnail diklik
    thumbnails.forEach((thumbnail) => {

      thumbnail.addEventListener('click', function() {

        mainImage.src = this.src;
        mainImage.alt = this.alt;

      });

    });

  </script>

</body>
</html>
