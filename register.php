<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

if (sudah_login()) {
    header('Location: index.php');
    exit;
}

$nama = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == '' || $username == '' || $email == '' || $password == '') {
        set_pesan('Semua kolom wajib diisi.', 'error');
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        set_pesan('Username 4-20 karakter, hanya huruf, angka dan underscore.', 'error');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_pesan('Format email tidak valid.', 'error');
    } elseif (strlen($password) < 6) {
        set_pesan('Password minimal 6 karakter.', 'error');
    } elseif ($password != $konfirmasi) {
        set_pesan('Konfirmasi password tidak sama.', 'error');
    } elseif (ambil_satu("SELECT id FROM users WHERE username = ?", 's', array($username))) {
        set_pesan('Username sudah dipakai, coba yang lain.', 'error');
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        jalankan("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, 'user')", 'ssss', array($nama, $username, $email, $hash));
        set_pesan('Pendaftaran berhasil, silakan login.');
        header('Location: login.php');
        exit;
    }
}

$judul = 'Daftar Akun';
$subjudul = 'Buat akun pengguna Jelajah Jatim';
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Daftar Akun</h2>
    <form method="post" action="register.php" id="formRegister">
        <div class="form-grup">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?php echo e($nama); ?>" required>
        </div>
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo e($username); ?>" required>
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo e($email); ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            <small>Minimal 6 karakter</small>
        </div>
        <div class="form-grup">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" name="konfirmasi" id="konfirmasi" required>
        </div>
        <button class="tombol tombol-penuh" type="submit">Daftar</button>
    </form>
    <p style="text-align:center;">Sudah punya akun? <a href="login.php">Login</a></p>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

if (sudah_login()) {
    header('Location: index.php');
    exit;
}

$nama = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == '' || $username == '' || $email == '' || $password == '') {
        set_pesan('Semua kolom wajib diisi.', 'error');
    } elseif (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        set_pesan('Username 4-20 karakter, hanya huruf, angka dan underscore.', 'error');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_pesan('Format email tidak valid.', 'error');
    } elseif (strlen($password) < 6) {
        set_pesan('Password minimal 6 karakter.', 'error');
    } elseif ($password != $konfirmasi) {
        set_pesan('Konfirmasi password tidak sama.', 'error');
    } elseif (ambil_satu("SELECT id FROM users WHERE username = ?", 's', array($username))) {
        set_pesan('Username sudah dipakai, coba yang lain.', 'error');
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        jalankan("INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, 'user')", 'ssss', array($nama, $username, $email, $hash));
        set_pesan('Pendaftaran berhasil, silakan login.');
        header('Location: login.php');
        exit;
    }
}

$judul = 'Daftar';
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Daftar Akun</h2>
    <form method="post" action="register.php" id="formRegister">
        <div class="form-grup">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?php echo e($nama); ?>" required>
        </div>
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo e($username); ?>" required>
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo e($email); ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            <small>Minimal 6 karakter</small>
        </div>
        <div class="form-grup">
            <label for="konfirmasi">Konfirmasi Password</label>
            <input type="password" name="konfirmasi" id="konfirmasi" required>
        </div>
        <button class="tombol tombol-penuh" type="submit">Daftar</button>
    </form>
    <p style="text-align:center;">Sudah punya akun? <a href="login.php">Login</a></p>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
