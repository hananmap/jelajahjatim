<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

if (sudah_login()) {
    header('Location: ' . (is_admin() ? 'admin/index.php' : 'index.php'));
    exit;
}

$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = ambil_satu("SELECT * FROM users WHERE username = ?", 's', array($username));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        set_pesan('Selamat datang, ' . $user['nama'] . '!');
        header('Location: ' . ($user['role'] == 'admin' ? 'admin/index.php' : 'index.php'));
        exit;
    } else {
        set_pesan('Username atau password salah.', 'error');
    }
}

$judul = 'Login';
$subjudul = 'Masuk untuk membeli tiket dan menyimpan favorit';
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Login</h2>
    <form method="post" action="login.php" id="formLogin">
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo e($username); ?>">
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" name="password" id="password">
        </div>
        <button class="tombol tombol-penuh" type="submit">Login</button>
    </form>
    <p style="text-align:center;">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

if (sudah_login()) {
    header('Location: ' . (is_admin() ? 'admin/index.php' : 'index.php'));
    exit;
}

$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = ambil_satu("SELECT * FROM users WHERE username = ?", 's', array($username));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        set_pesan('Selamat datang, ' . $user['nama'] . '!');
        header('Location: ' . ($user['role'] == 'admin' ? 'admin/index.php' : 'index.php'));
        exit;
    } else {
        set_pesan('Username atau password salah.', 'error');
    }
}

$judul = 'Login';
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Login</h2>
    <form method="post" action="login.php" id="formLogin">
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo e($username); ?>">
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" name="password" id="password">
        </div>
        <button class="tombol tombol-penuh" type="submit">Login</button>
    </form>
    <p style="text-align:center;">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
