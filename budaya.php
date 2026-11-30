<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$sql = "SELECT * FROM budaya WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (nama LIKE ? OR asal_daerah LIKE ? OR deskripsi LIKE ?)";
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
$sql .= " ORDER BY nama";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kategori = ambil_semua("SELECT DISTINCT kategori FROM budaya ORDER BY kategori");

$judul = 'Budaya Daerah';
$subjudul = 'Seni, tradisi dan warisan budaya Jawa Timur';
include 'includes/header.php';
?>

<form class="filter" method="get" action="budaya.php">
    <input type="text" name="q" placeholder="Cari budaya atau daerah..." value="<?php echo e($q); ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?php echo e($k['kategori']); ?>" <?php if ($kategori == $k['kategori']) { echo 'selected'; } ?>><?php echo e($k['kategori']); ?></option>
        <?php } ?>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="budaya.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Budaya tidak ditemukan.</div>
<?php } else { ?>
    <div class="grid">
        <?php foreach ($daftar as $b) { ?>
            <div class="kartu">
                <a class="kartu-gambar" href="budaya_detail.php?id=<?php echo $b['id']; ?>">
                    <?php echo gambar_html($b['gambar'], $b['nama']); ?>
                </a>
                <div class="kartu-isi">
                    <span class="kategori"><?php echo e($b['kategori']); ?></span>
                    <h3><a href="budaya_detail.php?id=<?php echo $b['id']; ?>"><?php echo e($b['nama']); ?></a></h3>
                    <p><?php echo e($b['asal_daerah']); ?></p>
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

$sql = "SELECT * FROM budaya WHERE 1=1";
$tipe = '';
$param = array();

if ($q != '') {
    $sql .= " AND (nama LIKE ? OR asal_daerah LIKE ? OR deskripsi LIKE ?)";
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
$sql .= " ORDER BY nama";

$daftar = ambil_semua($sql, $tipe, $param);
$daftar_kategori = ambil_semua("SELECT DISTINCT kategori FROM budaya ORDER BY kategori");

$judul = 'Budaya Daerah';
include 'includes/header.php';
?>

<h1>Budaya Daerah</h1>

<form class="filter" method="get" action="budaya.php">
    <input type="text" name="q" placeholder="Cari budaya atau daerah..." value="<?php echo e($q); ?>">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?php echo e($k['kategori']); ?>" <?php if ($kategori == $k['kategori']) { echo 'selected'; } ?>><?php echo e($k['kategori']); ?></option>
        <?php } ?>
    </select>
    <button class="tombol" type="submit">Filter</button>
    <a class="tombol tombol-abu" href="budaya.php">Reset</a>
</form>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Budaya tidak ditemukan.</div>
<?php } else { ?>
    <div class="grid">
        <?php foreach ($daftar as $b) { ?>
            <div class="kartu">
                <a class="kartu-gambar" href="budaya_detail.php?id=<?php echo $b['id']; ?>">
                    <?php echo gambar_html($b['gambar'], $b['nama']); ?>
                </a>
                <div class="kartu-isi">
                    <span class="kategori"><?php echo e($b['kategori']); ?></span>
                    <h3><a href="budaya_detail.php?id=<?php echo $b['id']; ?>"><?php echo e($b['nama']); ?></a></h3>
                    <p><?php echo e($b['asal_daerah']); ?></p>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
