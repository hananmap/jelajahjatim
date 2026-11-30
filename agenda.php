<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kota = isset($_GET['kota']) ? $_GET['kota'] : '';
$waktu = isset($_GET['waktu']) ? $_GET['waktu'] : 'semua';

$sql = "SELECT * FROM agenda WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (judul LIKE ? OR lokasi LIKE ? OR deskripsi LIKE ?)";
    $tipe .= 'sss';
    $like = '%' . $q . '%';
    $param[] = $like;
    $param[] = $like;
    $param[] = $like;
}
if ($kota != '') {
    $sql .= " AND kota = ?";
    $tipe .= 's';
    $param[] = $kota;
}
if ($waktu == 'mendatang') {
    $sql .= " AND tanggal >= CURDATE()";
} elseif ($waktu == 'lewat') {
    $sql .= " AND tanggal < CURDATE()";
}
$sql .= $waktu == 'mendatang' ? " ORDER BY tanggal ASC" : " ORDER BY tanggal DESC";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kota = ambil_semua("SELECT DISTINCT kota FROM agenda ORDER BY kota");

$judul = 'Agenda Daerah';
$subjudul = 'Festival dan acara budaya di Jawa Timur';
include 'includes/header.php';
?>

<form class="filter" method="get" action="agenda.php">
    <input type="text" name="q" placeholder="Cari agenda..." value="<?php echo e($q); ?>">
    <select name="kota">
        <option value="">Semua kota</option>
        <?php foreach ($daftar_kota as $k) { ?>
            <option value="<?php echo e($k['kota']); ?>" <?php if ($kota == $k['kota']) { echo 'selected'; } ?>><?php echo e($k['kota']); ?></option>
        <?php } ?>
    </select>
    <select name="waktu">
        <option value="mendatang" <?php if ($waktu == 'mendatang') { echo 'selected'; } ?>>Mendatang</option>
        <option value="lewat" <?php if ($waktu == 'lewat') { echo 'selected'; } ?>>Sudah lewat</option>
        <option value="semua" <?php if ($waktu == 'semua') { echo 'selected'; } ?>>Semua</option>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="agenda.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Agenda tidak ditemukan.</div>
<?php } ?>

<?php foreach ($daftar as $a) { ?>
    <div class="agenda-item">
        <div class="agenda-tanggal">
            <div class="hari"><?php echo date('j', strtotime($a['tanggal'])); ?></div>
            <div class="bulan"><?php echo e(substr(tanggal_indo($a['tanggal']), strpos(tanggal_indo($a['tanggal']), ' ') + 1)); ?></div>
        </div>
        <div class="agenda-isi">
            <h3><?php echo e($a['judul']); ?> <?php echo badge_status($a['status']); ?></h3>
            <p class="lokasi"><?php echo e($a['lokasi']); ?>, <?php echo e($a['kota']); ?> - <?php echo tanggal_indo($a['tanggal']); ?></p>
            <?php if ($a['catatan'] != '') { ?>
                <div class="alert alert-peringatan" style="margin:8px 0;"><?php echo e($a['catatan']); ?></div>
            <?php } ?>
            <p><?php echo e($a['deskripsi']); ?></p>
            <?php if ($a['sumber'] != '') { ?>
                <p class="sumber">Sumber: <?php echo e($a['sumber']); ?></p>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kota = isset($_GET['kota']) ? $_GET['kota'] : '';
$waktu = isset($_GET['waktu']) ? $_GET['waktu'] : 'mendatang';

$sql = "SELECT * FROM agenda WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (judul LIKE ? OR lokasi LIKE ? OR deskripsi LIKE ?)";
    $tipe .= 'sss';
    $like = '%' . $q . '%';
    $param[] = $like;
    $param[] = $like;
    $param[] = $like;
}
if ($kota != '') {
    $sql .= " AND kota = ?";
    $tipe .= 's';
    $param[] = $kota;
}
if ($waktu == 'mendatang') {
    $sql .= " AND tanggal >= CURDATE()";
} elseif ($waktu == 'lewat') {
    $sql .= " AND tanggal < CURDATE()";
}
$sql .= " ORDER BY tanggal ASC";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kota = ambil_semua("SELECT DISTINCT kota FROM agenda ORDER BY kota");

$judul = 'Agenda Daerah';
include 'includes/header.php';
?>

<h1>Agenda Daerah</h1>

<form class="filter" method="get" action="agenda.php">
    <input type="text" name="q" placeholder="Cari agenda..." value="<?php echo e($q); ?>">
    <select name="kota">
        <option value="">Semua kota</option>
        <?php foreach ($daftar_kota as $k) { ?>
            <option value="<?php echo e($k['kota']); ?>" <?php if ($kota == $k['kota']) { echo 'selected'; } ?>><?php echo e($k['kota']); ?></option>
        <?php } ?>
    </select>
    <select name="waktu">
        <option value="mendatang" <?php if ($waktu == 'mendatang') { echo 'selected'; } ?>>Mendatang</option>
        <option value="lewat" <?php if ($waktu == 'lewat') { echo 'selected'; } ?>>Sudah lewat</option>
        <option value="semua" <?php if ($waktu == 'semua') { echo 'selected'; } ?>>Semua</option>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="agenda.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Agenda tidak ditemukan.</div>
<?php } ?>

<?php foreach ($daftar as $a) { ?>
    <div class="agenda-item">
        <div class="agenda-tanggal">
            <div class="hari"><?php echo date('j', strtotime($a['tanggal'])); ?></div>
            <div class="bulan"><?php echo e(substr(tanggal_indo($a['tanggal']), strpos(tanggal_indo($a['tanggal']), ' ') + 1)); ?></div>
        </div>
        <div class="agenda-isi">
            <h3><?php echo e($a['judul']); ?> <?php echo badge_status($a['status']); ?></h3>
            <p class="lokasi"><?php echo e($a['lokasi']); ?>, <?php echo e($a['kota']); ?> - <?php echo tanggal_indo($a['tanggal']); ?></p>
            <?php if ($a['catatan'] != '') { ?>
                <div class="alert alert-peringatan" style="margin:8px 0;"><?php echo e($a['catatan']); ?></div>
            <?php } ?>
            <p><?php echo e($a['deskripsi']); ?></p>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
