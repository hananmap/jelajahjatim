<<<<<<< HEAD
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    $user = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($user_id));

    if ($nama == '' || $email == '') {
        set_pesan('Nama dan email wajib diisi.', 'error');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_pesan('Format email tidak valid.', 'error');
    } elseif ($password_baru != '' && !password_verify($password_lama, $user['password'])) {
        set_pesan('Password lama tidak sesuai.', 'error');
    } elseif ($password_baru != '' && strlen($password_baru) < 6) {
        set_pesan('Password baru minimal 6 karakter.', 'error');
    } else {
        jalankan("UPDATE users SET nama = ?, email = ? WHERE id = ?", 'ssi', array($nama, $email, $user_id));
        if ($password_baru != '') {
            jalankan("UPDATE users SET password = ? WHERE id = ?", 'si', array(password_hash($password_baru, PASSWORD_DEFAULT), $user_id));
        }
        $_SESSION['nama'] = $nama;
        set_pesan('Profil berhasil diperbarui.');
    }
    header('Location: profil.php');
    exit;
}

$user = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($user_id));
$jml_tiket = ambil_satu("SELECT COUNT(*) AS n FROM tiket WHERE user_id = ?", 'i', array($user_id));
$jml_fav = ambil_satu("SELECT COUNT(*) AS n FROM favorit WHERE user_id = ?", 'i', array($user_id));
$jml_ulasan = ambil_satu("SELECT COUNT(*) AS n FROM ulasan WHERE user_id = ?", 'i', array($user_id));
$riwayat_ulasan = ambil_semua("SELECT u.*, d.nama AS nama_destinasi, d.id AS id_destinasi FROM ulasan u JOIN destinasi d ON u.destinasi_id = d.id WHERE u.user_id = ? ORDER BY u.created_at DESC", 'i', array($user_id));

$judul = 'Profil Saya';
include 'includes/header.php';
?>

<div class="statistik">
    <div class="kotak">
        <div class="angka"><?php echo $jml_tiket['n']; ?></div>
        <div class="label">Tiket dibeli</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_fav['n']; ?></div>
        <div class="label">Favorit</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_ulasan['n']; ?></div>
        <div class="label">Ulasan</div>
    </div>
</div>

<div class="form-kotak form-lebar" style="margin-top:0;">
    <h2>Data Akun</h2>
    <form method="post" action="profil.php">
        <div class="form-grup">
            <label>Username</label>
            <input type="text" value="<?php echo e($user['username']); ?>" disabled>
        </div>
        <div class="form-grup">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?php echo e($user['nama']); ?>" required>
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo e($user['email']); ?>" required>
        </div>
        <hr>
        <p><small>Isi bagian di bawah hanya jika ingin mengganti password.</small></p>
        <div class="form-grup">
            <label for="password_lama">Password Lama</label>
            <input type="password" name="password_lama" id="password_lama">
        </div>
        <div class="form-grup">
            <label for="password_baru">Password Baru</label>
            <input type="password" name="password_baru" id="password_baru">
        </div>
        <button class="tombol" type="submit">Simpan Perubahan</button>
    </form>
</div>

<h2 class="judul-bagian">Riwayat Ulasan</h2>
<div class="panel">
    <?php if (count($riwayat_ulasan) == 0) { ?>
        <p>Kamu belum menulis ulasan.</p>
    <?php } ?>
    <?php foreach ($riwayat_ulasan as $u) { ?>
        <div class="ulasan-item">
            <a href="destinasi_detail.php?id=<?php echo $u['id_destinasi']; ?>"><strong><?php echo e($u['nama_destinasi']); ?></strong></a>
            <span class="bintang"><?php echo bintang($u['rating']); ?></span>
            <small>- <?php echo tanggal_indo($u['created_at']); ?></small>
            <p style="margin:4px 0 0;"><?php echo e($u['komentar']); ?></p>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    $user = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($user_id));

    if ($nama == '' || $email == '') {
        set_pesan('Nama dan email wajib diisi.', 'error');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_pesan('Format email tidak valid.', 'error');
    } elseif ($password_baru != '' && !password_verify($password_lama, $user['password'])) {
        set_pesan('Password lama tidak sesuai.', 'error');
    } elseif ($password_baru != '' && strlen($password_baru) < 6) {
        set_pesan('Password baru minimal 6 karakter.', 'error');
    } else {
        jalankan("UPDATE users SET nama = ?, email = ? WHERE id = ?", 'ssi', array($nama, $email, $user_id));
        if ($password_baru != '') {
            jalankan("UPDATE users SET password = ? WHERE id = ?", 'si', array(password_hash($password_baru, PASSWORD_DEFAULT), $user_id));
        }
        $_SESSION['nama'] = $nama;
        set_pesan('Profil berhasil diperbarui.');
    }
    header('Location: profil.php');
    exit;
}

$user = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($user_id));
$jml_tiket = ambil_satu("SELECT COUNT(*) AS n FROM tiket WHERE user_id = ?", 'i', array($user_id));
$jml_fav = ambil_satu("SELECT COUNT(*) AS n FROM favorit WHERE user_id = ?", 'i', array($user_id));
$jml_ulasan = ambil_satu("SELECT COUNT(*) AS n FROM ulasan WHERE user_id = ?", 'i', array($user_id));
$riwayat_ulasan = ambil_semua("SELECT u.*, d.nama AS nama_destinasi, d.id AS id_destinasi FROM ulasan u JOIN destinasi d ON u.destinasi_id = d.id WHERE u.user_id = ? ORDER BY u.created_at DESC", 'i', array($user_id));

$judul = 'Profil';
include 'includes/header.php';
?>

<h1>Profil Saya</h1>

<div class="statistik">
    <div class="kotak">
        <div class="angka"><?php echo $jml_tiket['n']; ?></div>
        <div class="label">Tiket dibeli</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_fav['n']; ?></div>
        <div class="label">Favorit</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_ulasan['n']; ?></div>
        <div class="label">Ulasan</div>
    </div>
</div>

<div class="form-kotak form-lebar" style="margin-top:0;">
    <h2>Data Akun</h2>
    <form method="post" action="profil.php">
        <div class="form-grup">
            <label>Username</label>
            <input type="text" value="<?php echo e($user['username']); ?>" disabled>
        </div>
        <div class="form-grup">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="<?php echo e($user['nama']); ?>" required>
        </div>
        <div class="form-grup">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo e($user['email']); ?>" required>
        </div>
        <hr>
        <p><small>Isi bagian di bawah hanya jika ingin mengganti password.</small></p>
        <div class="form-grup">
            <label for="password_lama">Password Lama</label>
            <input type="password" name="password_lama" id="password_lama">
        </div>
        <div class="form-grup">
            <label for="password_baru">Password Baru</label>
            <input type="password" name="password_baru" id="password_baru">
        </div>
        <button class="tombol" type="submit">Simpan Perubahan</button>
    </form>
</div>

<h2 class="judul-bagian">Riwayat Ulasan</h2>
<div class="panel">
    <?php if (count($riwayat_ulasan) == 0) { ?>
        <p>Kamu belum menulis ulasan.</p>
    <?php } ?>
    <?php foreach ($riwayat_ulasan as $u) { ?>
        <div class="ulasan-item">
            <a href="destinasi_detail.php?id=<?php echo $u['id_destinasi']; ?>"><strong><?php echo e($u['nama_destinasi']); ?></strong></a>
            <span class="bintang"><?php echo bintang($u['rating']); ?></span>
            <small>- <?php echo tanggal_indo($u['created_at']); ?></small>
            <p style="margin:4px 0 0;"><?php echo e($u['komentar']); ?></p>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
