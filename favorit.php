<<<<<<< HEAD
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_id'])) {
    jalankan("DELETE FROM favorit WHERE destinasi_id = ? AND user_id = ?", 'ii', array((int)$_POST['hapus_id'], $user_id));
    set_pesan('Dihapus dari favorit.', 'info');
    header('Location: favorit.php');
    exit;
}

$daftar = ambil_semua("SELECT d.* FROM favorit f JOIN destinasi d ON f.destinasi_id = d.id WHERE f.user_id = ? ORDER BY f.id DESC", 'i', array($user_id));

$judul = 'Destinasi Favorit';
include 'includes/header.php';
?>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">
        Belum ada destinasi favorit. <a href="destinasi.php">Cari destinasi</a>
    </div>
<?php } else { ?>
    <div class="grid">
        <?php foreach ($daftar as $d) { ?>
            <div class="kartu">
                <a class="kartu-gambar" href="destinasi_detail.php?id=<?php echo $d['id']; ?>">
                    <?php echo gambar_html($d['gambar'], $d['nama']); ?>
                    <?php echo badge_status($d['status']); ?>
                </a>
                <div class="kartu-isi">
                    <span class="kategori"><?php echo e($d['kategori']); ?></span>
                    <h3><a href="destinasi_detail.php?id=<?php echo $d['id']; ?>"><?php echo e($d['nama']); ?></a></h3>
                    <p><?php echo e($d['kota']); ?></p>
                    <p class="harga"><?php echo rupiah($d['harga_tiket']); ?></p>
                    <form method="post" action="favorit.php">
                        <input type="hidden" name="hapus_id" value="<?php echo $d['id']; ?>">
                        <button class="tombol tombol-merah tombol-kecil" type="submit" data-konfirmasi="Hapus dari favorit?">Hapus</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_id'])) {
    jalankan("DELETE FROM favorit WHERE destinasi_id = ? AND user_id = ?", 'ii', array((int)$_POST['hapus_id'], $user_id));
    set_pesan('Dihapus dari favorit.', 'info');
    header('Location: favorit.php');
    exit;
}

$daftar = ambil_semua("SELECT d.* FROM favorit f JOIN destinasi d ON f.destinasi_id = d.id WHERE f.user_id = ? ORDER BY f.id DESC", 'i', array($user_id));

$judul = 'Favorit';
include 'includes/header.php';
?>

<h1>Destinasi Favorit</h1>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">
        Belum ada destinasi favorit. <a href="destinasi.php">Cari destinasi</a>
    </div>
<?php } else { ?>
    <div class="grid">
        <?php foreach ($daftar as $d) { ?>
            <div class="kartu">
                <a class="kartu-gambar" href="destinasi_detail.php?id=<?php echo $d['id']; ?>">
                    <?php echo gambar_html($d['gambar'], $d['nama']); ?>
                    <?php echo badge_status($d['status']); ?>
                </a>
                <div class="kartu-isi">
                    <span class="kategori"><?php echo e($d['kategori']); ?></span>
                    <h3><a href="destinasi_detail.php?id=<?php echo $d['id']; ?>"><?php echo e($d['nama']); ?></a></h3>
                    <p><?php echo e($d['kota']); ?></p>
                    <p class="harga"><?php echo rupiah($d['harga_tiket']); ?></p>
                    <form method="post" action="favorit.php">
                        <input type="hidden" name="hapus_id" value="<?php echo $d['id']; ?>">
                        <button class="tombol tombol-merah tombol-kecil" type="submit" data-konfirmasi="Hapus dari favorit?">Hapus</button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
