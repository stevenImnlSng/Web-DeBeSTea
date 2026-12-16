<?php
require_once 'koneksi.php';

// Mengambil data produk dari database
$sqlProduk = "SELECT
                produk.id_produk,
                produk.nama_produk,
                produk.harga,
                produk.gambar,
                produk.link_pesan,
                stok.jumlah
              FROM produk
              LEFT JOIN stok
                ON produk.id_produk = stok.id_produk
              WHERE produk.status_aktif = 1
              ORDER BY produk.id_produk ASC";

$resultProduk = mysqli_query($conn, $sqlProduk);

if (!$resultProduk) {
    die("Gagal mengambil data produk: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | DeBSTea</title>
    <link rel="stylesheet" href="style.css">

    <style>
      .katalog-page {
        background: #ffffff;
        padding: 26px 0 80px;
      }

      .katalog-banner {
        width: min(85%, 850px);
        height: 200px;
        margin: 0 auto;
        background: #ebe7e2;
      }

    .katalog-grid {
    width: 90%;
    max-width: 1100px;
    margin: 32px auto 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, 260px);
    justify-content: center;
    gap: 30px;
}

   .product-card {
    width: 260px;
    min-height: 340px;
    background: #ffffff;
    border: 1px solid #000000;
    display: flex;
    flex-direction: column;
}

 .product-image {
    width: 100%;
    height: 320px;
    overflow: hidden;
    background: #9ba88a;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}

      

      .product-info {
    position: relative;
    padding: 12px 10px;
    min-height: 120px;
    display: flex;
    flex-direction: column;
}

.product-name {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.5;
    color: #000;
}

.product-price {
    margin: 22px 0 0;
    font-size: 16px;
    font-weight: 600;
    line-height: 1.5;
    color: #000;
}

.order-btn {
    position: absolute;
    right: 10px;
    bottom: 5px;
    padding: 7px 18px;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.4;
    color: #000;
    text-decoration: none;
    background: #e9e6e0;
    border: 1px solid #000;
    border-radius: 8px;
}

      .order-btn:hover,
      .order-btn:focus-visible {
        background: #9ba88a;
      }

      .stok-habis {
        font-size: 12px;
        color: #c62828;
        margin: 5px 0 0;
      }

     @media (max-width: 800px) {
    .katalog-banner {
        height: 140px;
    }

    .katalog-grid {
        grid-template-columns: repeat(2, 260px);
    }
}

@media (max-width: 600px) {
    .katalog-grid {
        grid-template-columns: minmax(0, 260px);
    }

    .product-card {
        width: 100%;
    }
}

.product-info .order-btn {
    font-size: 17px !important;
    padding: 4px 18px !important;
    font-weight: 600;
}

    </style>
</head>

<body>

  <header class="site-header">
      <a class="brand" href="index.html">
          <img src="images/logo.png?v=2" alt="Logo DeBSTea" class="brand-logo">
      </a>

    <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button>

    <nav class="main-nav">
      <a href="index.html">Home</a>
      <a href="informasi-produk.html">Informasi Produk</a>
      <a class="active" href="katalog-produk.php">Katalog Produk</a>
      <a href="informasi-stokis.html">Informasi Stokis</a>
    </nav>

    <a class="account" href="login.php" aria-label="Akun">
        <img src="images/login.png" alt="Akun">
    </a>
  </header>

  <main class="katalog-page">

    <!-- Banner -->
    <div class="katalog-banner" role="img" aria-label="Banner katalog produk"></div>

    <!-- Daftar produk dari database -->
    <section class="katalog-grid">

      <?php if (mysqli_num_rows($resultProduk) > 0): ?>

        <?php while ($produk = mysqli_fetch_assoc($resultProduk)): ?>

          <article class="product-card">

            <div class="product-image">
              <?php if (!empty($produk['gambar'])): ?>
                <img
                  src="<?php echo htmlspecialchars($produk['gambar']); ?>"
                  alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                >
              <?php endif; ?>
            </div>

            <div class="product-info">

              <h3 class="product-name">
                <?php echo htmlspecialchars($produk['nama_produk']); ?>
              </h3>

              <p class="product-price">
                Rp<?php echo number_format($produk['harga'], 0, ',', '.'); ?>
              </p>

              <?php if ((int)($produk['jumlah'] ?? 0) > 0): ?>

                <a
                  href="<?php echo !empty($produk['link_pesan']) ? htmlspecialchars($produk['link_pesan']) : '#'; ?>"
                  class="order-btn"
                >
                  Order
                </a>

              <?php else: ?>

                <p class="stok-habis">Stok habis</p>

              <?php endif; ?>

            </div>
          </article>

        <?php endwhile; ?>

      <?php else: ?>

        <p>Belum ada produk yang tersedia.</p>

      <?php endif; ?>

    </section>
  </main>

  <footer class="site-footer" id="footer">

    <div class="footer-brand">
      <a class="brand footer-logo" href="index.html">
        <img src="images/logo.png?v=2" alt="Logo DeBSTea" class="brand-logo">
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
      <a href="index.html">Home</a>
      <a href="informasi-produk.html">Informasi Produk</a>
      <a href="katalog-produk.php">Katalog Produk</a>
      <a href="informasi-stokis.html">Informasi Stokis</a>
    </div>

  </footer>

  <script src="script.js"></script>

</body>
</html>
