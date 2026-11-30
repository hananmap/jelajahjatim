<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT * FROM destinasi WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (nama LIKE ? OR kota LIKE ? OR deskripsi LIKE ?)";
    $tipe .= 'sss';
    $like = '%' . $q . '%';
    $param[] = $like;
    $param[] = $like;
    $param[] = $like;
}
if ($kategori != '') {
    $sql .= " AND kategori = ?";
    $tipe .= 's';
    $param[] = $kategori;
}
if ($status != '') {
    $sql .= " AND status = ?";
    $tipe .= 's';
    $param[] = $status;
}
$sql .= " ORDER BY nama";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kategori = ambil_semua("SELECT DISTINCT kategori FROM destinasi ORDER BY kategori");

$judul = 'Destinasi Wisata';
$subjudul = 'Temukan tempat wisata alam, sejarah dan keluarga di Jawa Timur';
include 'includes/header.php';
?>

<form class="filter" method="get" action="destinasi.php">
    <input type="text" name="q" placeholder="Cari nama, kota..." value="<?php echo e($q); ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?php echo e($k['kategori']); ?>" <?php if ($kategori == $k['kategori']) { echo 'selected'; } ?>><?php echo e($k['kategori']); ?></option>
        <?php } ?>
    </select>
    <select name="status">
        <option value="">Semua status</option>
        <option value="buka" <?php if ($status == 'buka') { echo 'selected'; } ?>>Buka</option>
        <option value="perbaikan" <?php if ($status == 'perbaikan') { echo 'selected'; } ?>>Perbaikan</option>
        <option value="ditutup" <?php if ($status == 'ditutup') { echo 'selected'; } ?>>Ditutup</option>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="destinasi.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Destinasi tidak ditemukan.</div>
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

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT * FROM destinasi WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (nama LIKE ? OR kota LIKE ? OR deskripsi LIKE ?)";
    $tipe .= 'sss';
    $like = '%' . $q . '%';
    $param[] = $like;
    $param[] = $like;
    $param[] = $like;
}
if ($kategori != '') {
    $sql .= " AND kategori = ?";
    $tipe .= 's';
    $param[] = $kategori;
}
if ($status != '') {
    $sql .= " AND status = ?";
    $tipe .= 's';
    $param[] = $status;
}
$sql .= " ORDER BY nama";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kategori = ambil_semua("SELECT DISTINCT kategori FROM destinasi ORDER BY kategori");

$judul = 'Destinasi Wisata';
include 'includes/header.php';
?>

<h1>Destinasi Wisata</h1>

<form class="filter" method="get" action="destinasi.php">
    <input type="text" name="q" placeholder="Cari nama, kota..." value="<?php echo e($q); ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?php echo e($k['kategori']); ?>" <?php if ($kategori == $k['kategori']) { echo 'selected'; } ?>><?php echo e($k['kategori']); ?></option>
        <?php } ?>
    </select>
    <select name="status">
        <option value="">Semua status</option>
        <option value="buka" <?php if ($status == 'buka') { echo 'selected'; } ?>>Buka</option>
        <option value="perbaikan" <?php if ($status == 'perbaikan') { echo 'selected'; } ?>>Perbaikan</option>
        <option value="ditutup" <?php if ($status == 'ditutup') { echo 'selected'; } ?>>Ditutup</option>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="destinasi.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Destinasi tidak ditemukan.</div>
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
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
