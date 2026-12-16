<?php $m = mitra(); ?>
</main>
<?php if (empty($bare)): ?>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <img src="<?= asset($m['logo_footer'] ?? null, url('images/logo.png')) ?>" alt="Logo footer" class="footer-logo">
      <p><?= e($m['tagline'] ?? 'A Sip of Pure Serenity') ?></p>
      <div class="socials">
        <a href="<?= e($m['link_facebook'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb') ?><span>Facebook</span></a>
        <a href="<?= e($m['link_instagram'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('ig') ?><span>Instagram</span></a>
        <a href="<?= e($m['link_telegram'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="Telegram"><?= icon('tg') ?><span>Telegram</span></a>
        <a href="<?= e($m['link_whatsapp'] ?: '#') ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('wa') ?><span>WhatsApp</span></a>
      </div>
    </div>
    <div class="footer-address">
      <?php if (!empty($m['alamat'])): ?>
        <h3>ALAMAT</h3>
        <p><?= e($m['alamat']) ?><?= !empty($m['kota']) ? ', ' . e($m['kota']) : '' ?></p>
        <?php if (!empty($m['link_peta'])): ?><a href="<?= e($m['link_peta']) ?>" target="_blank" rel="noopener">Lihat di Google Maps</a><?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="footer-links">
      <h3>EXPLORE</h3>
      <a href="<?= url('index.php') ?>">Home</a>
      <a href="<?= url('produk.php') ?>">Informasi Produk</a>
      <a href="<?= url('katalog.php') ?>">Katalog Produk</a>
      <a href="<?= url('stokis.php') ?>">Informasi Stokis</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span><?= e($m['hak_cipta'] ?? '© DeBSTea') ?></span>
    <span><a href="<?= url('kebijakan.php#privacy') ?>">Privacy Policy</a> · <a href="<?= url('kebijakan.php#terms') ?>">Terms of Service</a></span>
  </div>
</footer>
<?php endif; ?>
<script src="<?= url('assets/script.js') ?>"></script>
</body>
</html>
