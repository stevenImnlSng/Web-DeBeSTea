<?php
require __DIR__ . '/includes/config.php';
if (user()) redirect(home_for_role(user()['peran']));

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($email === '' || $pass === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email dan kata sandi wajib diisi dengan format yang benar.';
    } else {
        $st = db()->prepare('SELECT * FROM pengguna WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();

        if (!$u) {
            $error = 'Email atau kata sandi salah.';
        } elseif ($u['terkunci_sampai'] && strtotime($u['terkunci_sampai']) > time()) {
            $sisa = ceil((strtotime($u['terkunci_sampai']) - time()) / 60);
            $error = "Akun terkunci sementara. Coba lagi dalam $sisa menit.";
        } elseif (!password_verify($pass, $u['password_hash'])) {
            $gagal = $u['percobaan_gagal'] + 1;
            $kunci = $gagal >= MAKS_PERCOBAAN ? date('Y-m-d H:i:s', time() + MENIT_KUNCI * 60) : null;
            db()->prepare('UPDATE pengguna SET percobaan_gagal = ?, terkunci_sampai = ? WHERE id_pengguna = ?')
                ->execute([$gagal, $kunci, $u['id_pengguna']]);
            $error = $kunci ? 'Akun terkunci sementara selama ' . MENIT_KUNCI . ' menit.' : 'Email atau kata sandi salah.';
        } else {
            db()->prepare('UPDATE pengguna SET percobaan_gagal = 0, terkunci_sampai = NULL WHERE id_pengguna = ?')->execute([$u['id_pengguna']]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $u['id_pengguna'], 'nama' => $u['nama'], 'email' => $u['email'], 'peran' => $u['peran']];
            flash('success', 'Selamat datang, ' . $u['nama'] . '!');
            redirect(home_for_role($u['peran']));
        }
    }
}

$title = 'Login';
$bare = true;
$back = 'index.html';
require __DIR__ . '/includes/header.php';
?>
<form class="auth-box" method="post" novalidate>
  <h1>Login form</h1>
  <?php if ($error): ?><div class="alert alert-error" style="width:100%;margin:0 0 20px"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <input type="email" name="email" placeholder="Email" value="<?= e($email) ?>" required autocomplete="email">
  <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
  <button class="btn btn-block" type="submit">Login</button>
  <p class="note">Belum punya akun? <a href="<?= url('daftar.php') ?>"><b>Daftar di sini</b></a></p>
  <p class="note">Dengan masuk, Anda menyetujui <a href="<?= url('kebijakan.php#terms') ?>"><u>Terms of Service</u></a> dan <a href="<?= url('kebijakan.php#privacy') ?>"><u>Privacy Policy</u></a> kami.</p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
