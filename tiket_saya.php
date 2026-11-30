<<<<<<< HEAD
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['batal_id'])) {
    $tiket_id = (int)$_POST['batal_id'];
    $t = ambil_satu("SELECT * FROM tiket WHERE id = ? AND user_id = ?", 'ii', array($tiket_id, $user_id));
    if (!$t) {
        set_pesan('Tiket tidak ditemukan.', 'error');
    } elseif ($t['status'] != 'berhasil' || $t['tanggal_kunjungan'] < date('Y-m-d')) {
        set_pesan('Tiket ini tidak bisa dibatalkan.', 'error');
    } else {
        jalankan("UPDATE tiket SET status = 'dibatalkan' WHERE id = ?", 'i', array($tiket_id));
        set_pesan('Tiket ' . $t['kode'] . ' berhasil dibatalkan.');
    }
    header('Location: tiket_saya.php');
    exit;
}

$tiket = ambil_semua("SELECT t.*, d.nama AS nama_destinasi, d.kota, d.status AS status_destinasi, d.catatan_status FROM tiket t JOIN destinasi d ON t.destinasi_id = d.id WHERE t.user_id = ? ORDER BY t.created_at DESC, t.id DESC", 'i', array($user_id));

$judul = 'Tiket Saya';
include 'includes/header.php';
?>

<?php if (count($tiket) == 0) { ?>
    <div class="kosong">
        Kamu belum membeli tiket. <a href="destinasi.php">Lihat destinasi</a>
    </div>
<?php } ?>

<?php foreach ($tiket as $t) { ?>
    <div class="tiket-kartu">
        <div>
            <h3><?php echo e($t['nama_destinasi']); ?> <?php echo badge_status($t['status']); ?></h3>
            <p><?php echo e($t['kota']); ?></p>
            <p>Kode tiket: <span class="kode-tiket"><?php echo e($t['kode']); ?></span></p>
            <p>Tanggal kunjungan: <strong><?php echo tanggal_indo($t['tanggal_kunjungan']); ?></strong></p>
            <p><?php echo $t['jumlah']; ?> tiket - Total: <strong><?php echo rupiah($t['total']); ?></strong></p>
            <?php if ($t['status'] == 'berhasil' && $t['status_destinasi'] != 'buka' && $t['tanggal_kunjungan'] >= date('Y-m-d')) { ?>
                <p style="color:#9b2a2a;">Perhatian: destinasi ini sedang <?php echo e($t['status_destinasi']); ?>. <?php echo e($t['catatan_status']); ?></p>
            <?php } ?>
        </div>
        <div>
            <?php if ($t['status'] == 'berhasil' && $t['tanggal_kunjungan'] >= date('Y-m-d')) { ?>
                <form method="post" action="tiket_saya.php">
                    <input type="hidden" name="batal_id" value="<?php echo $t['id']; ?>">
                    <button class="tombol tombol-merah tombol-kecil" type="submit" data-konfirmasi="Yakin ingin membatalkan tiket ini?">Batalkan</button>
                </form>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';
wajib_user();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['batal_id'])) {
    $tiket_id = (int)$_POST['batal_id'];
    $t = ambil_satu("SELECT * FROM tiket WHERE id = ? AND user_id = ?", 'ii', array($tiket_id, $user_id));
    if (!$t) {
        set_pesan('Tiket tidak ditemukan.', 'error');
    } elseif ($t['status'] != 'berhasil' || $t['tanggal_kunjungan'] < date('Y-m-d')) {
        set_pesan('Tiket ini tidak bisa dibatalkan.', 'error');
    } else {
        jalankan("UPDATE tiket SET status = 'dibatalkan' WHERE id = ?", 'i', array($tiket_id));
        set_pesan('Tiket ' . $t['kode'] . ' berhasil dibatalkan.');
    }
    header('Location: tiket_saya.php');
    exit;
}

$tiket = ambil_semua("SELECT t.*, d.nama AS nama_destinasi, d.kota, d.status AS status_destinasi, d.catatan_status FROM tiket t JOIN destinasi d ON t.destinasi_id = d.id WHERE t.user_id = ? ORDER BY t.created_at DESC, t.id DESC", 'i', array($user_id));

$judul = 'Tiket Saya';
include 'includes/header.php';
?>

<h1>Tiket Saya</h1>

<?php if (count($tiket) == 0) { ?>
    <div class="kosong">
        Kamu belum membeli tiket. <a href="destinasi.php">Lihat destinasi</a>
    </div>
<?php } ?>

<?php foreach ($tiket as $t) { ?>
    <div class="tiket-kartu">
        <div>
            <h3><?php echo e($t['nama_destinasi']); ?> <?php echo badge_status($t['status']); ?></h3>
            <p><?php echo e($t['kota']); ?></p>
            <p>Kode tiket: <span class="kode-tiket"><?php echo e($t['kode']); ?></span></p>
            <p>Tanggal kunjungan: <strong><?php echo tanggal_indo($t['tanggal_kunjungan']); ?></strong></p>
            <p><?php echo $t['jumlah']; ?> tiket - Total: <strong><?php echo rupiah($t['total']); ?></strong></p>
            <?php if ($t['status'] == 'berhasil' && $t['status_destinasi'] != 'buka' && $t['tanggal_kunjungan'] >= date('Y-m-d')) { ?>
                <p style="color:#9b2a2a;">Perhatian: destinasi ini sedang <?php echo e($t['status_destinasi']); ?>. <?php echo e($t['catatan_status']); ?></p>
            <?php } ?>
        </div>
        <div>
            <?php if ($t['status'] == 'berhasil' && $t['tanggal_kunjungan'] >= date('Y-m-d')) { ?>
                <form method="post" action="tiket_saya.php">
                    <input type="hidden" name="batal_id" value="<?php echo $t['id']; ?>">
                    <button class="tombol tombol-merah tombol-kecil" type="submit" data-konfirmasi="Yakin ingin membatalkan tiket ini?">Batalkan</button>
                </form>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
