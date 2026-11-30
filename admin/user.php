<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $target = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($id));
    if (!$target) {
        set_pesan('Pengguna tidak ditemukan.', 'error');
    } elseif ($target['role'] == 'admin') {
        set_pesan('Akun admin tidak bisa dihapus.', 'error');
    } else {
        jalankan("DELETE FROM users WHERE id = ?", 'i', array($id));
        set_pesan('Pengguna ' . $target['username'] . ' berhasil dihapus.');
    }
    header('Location: user.php');
    exit;
}

$daftar = ambil_semua("SELECT u.*, (SELECT COUNT(*) FROM tiket t WHERE t.user_id = u.id) AS jml_tiket FROM users u ORDER BY u.role, u.created_at DESC");

$judul = 'Data Pengguna';
include '../includes/admin_header.php';
?>

<div class="tabel-scroll">
    <table class="tabel">
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Tiket</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($daftar as $u) { ?>
            <tr>
                <td><?php echo e($u['nama']); ?></td>
                <td><?php echo e($u['username']); ?></td>
                <td><?php echo e($u['email']); ?></td>
                <td><?php echo e($u['role']); ?></td>
                <td><?php echo $u['jml_tiket']; ?></td>
                <td><?php echo tanggal_indo($u['created_at']); ?></td>
                <td>
                    <?php if ($u['role'] == 'user') { ?>
                        <form method="post" action="user.php">
                            <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                            <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus pengguna ini beserta tiket, ulasan dan favoritnya?">Hapus</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $target = ambil_satu("SELECT * FROM users WHERE id = ?", 'i', array($id));
    if (!$target) {
        set_pesan('Pengguna tidak ditemukan.', 'error');
    } elseif ($target['role'] == 'admin') {
        set_pesan('Akun admin tidak bisa dihapus.', 'error');
    } else {
        jalankan("DELETE FROM users WHERE id = ?", 'i', array($id));
        set_pesan('Pengguna ' . $target['username'] . ' berhasil dihapus.');
    }
    header('Location: user.php');
    exit;
}

$daftar = ambil_semua("SELECT u.*, (SELECT COUNT(*) FROM tiket t WHERE t.user_id = u.id) AS jml_tiket FROM users u ORDER BY u.role, u.created_at DESC");

$judul = 'Data Pengguna';
include '../includes/admin_header.php';
?>

<div class="atas-tabel">
    <h1>Data Pengguna</h1>
</div>

<div class="tabel-scroll">
    <table class="tabel">
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Tiket</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($daftar as $u) { ?>
            <tr>
                <td><?php echo e($u['nama']); ?></td>
                <td><?php echo e($u['username']); ?></td>
                <td><?php echo e($u['email']); ?></td>
                <td><?php echo e($u['role']); ?></td>
                <td><?php echo $u['jml_tiket']; ?></td>
                <td><?php echo tanggal_indo($u['created_at']); ?></td>
                <td>
                    <?php if ($u['role'] == 'user') { ?>
                        <form method="post" action="user.php">
                            <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                            <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus pengguna ini beserta tiket, ulasan dan favoritnya?">Hapus</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
