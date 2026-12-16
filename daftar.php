<?php
require __DIR__ . '/includes/config.php';
if (user()) redirect('index.php');

$errors = [];
$old = ['username' => '', 'email' => '', 'nama' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = ['username' => trim($_POST['username'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'nama' => trim($_POST['nama'] ?? '')];
    $pass = $_POST['password'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $old['username'])) $errors[] = 'Username 3–50 karakter (huruf, angka, titik, garis bawah).';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($pass) < 8) $errors[] = 'Password minimal 8 karakter.';

    if (!$errors) {
        $st = db()->prepare('SELECT COUNT(*) FROM pengguna WHERE email = ? OR username = ?');
        $st->execute([$old['email'], $old['username']]);
        if ($st->fetchColumn()) $errors[] = 'Email atau username sudah terdaftar.';
    }
    if (!$errors) {
        db()->prepare("INSERT INTO pengguna (nama, username, email, password_hash, peran) VALUES (?,?,?,?, 'pelanggan')")
            ->execute([$old['nama'] ?: $old['username'], $old['username'], $old['email'], password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12])]);
        flash('success', 'Pendaftaran berhasil. Silakan login.');
        redirect('login.php');
    }
}

$title = 'Daftar';
$bare = true;
$back = 'login.php';
require __DIR__ . '/includes/header.php';
?>
<form class="auth-box" method="post" novalidate>
  <h1>Sign up form</h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-error" style="width:100%;margin:0 0 12px"><?= e($er) ?></div><?php endforeach; ?>
  <?= csrf_field() ?>
  <input type="text" name="username" placeholder="Username" value="<?= e($old['username']) ?>" required>
  <input type="text" name="nama" placeholder="Nama lengkap (opsional)" value="<?= e($old['nama']) ?>">
  <input type="email" name="email" placeholder="Email" value="<?= e($old['email']) ?>" required>
  <input type="password" name="password" placeholder="Password" required minlength="8">
  <button class="btn btn-block" type="submit">Sign up</button>
  <p class="note">By signing up, you agree to our <a href="<?= url('kebijakan.php#terms') ?>"><u>Terms of Service</u></a> and <a href="<?= url('kebijakan.php#privacy') ?>"><u>Privacy Policy</u></a>.</p>
  <p class="note">Sudah punya akun? <a href="<?= url('login.php') ?>"><b>Login</b></a></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
