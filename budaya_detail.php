<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$b = ambil_satu("SELECT * FROM budaya WHERE id = ?", 'i', array($id));

if (!$b) {
    set_pesan('Data budaya tidak ditemukan.', 'error');
    header('Location: budaya.php');
    exit;
}

$judul = $b['nama'];
$subjudul = $b['kategori'] . ' - ' . $b['asal_daerah'];
include 'includes/header.php';
?>

<p><a href="budaya.php">&laquo; Kembali ke daftar budaya</a></p>

<div class="detail">
    <div>
        <div class="detail-gambar"><?php echo gambar_html($b['gambar'], $b['nama']); ?></div>
    </div>
    <div>
        <p class="deskripsi"><?php echo e($b['deskripsi']); ?></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$b = ambil_satu("SELECT * FROM budaya WHERE id = ?", 'i', array($id));

if (!$b) {
    set_pesan('Data budaya tidak ditemukan.', 'error');
    header('Location: budaya.php');
    exit;
}

$judul = $b['nama'];
include 'includes/header.php';
?>

<p><a href="budaya.php">&laquo; Kembali ke daftar budaya</a></p>

<div class="detail">
    <div>
        <div class="detail-gambar"><?php echo gambar_html($b['gambar'], $b['nama']); ?></div>
    </div>
    <div>
        <span class="kategori"><?php echo e($b['kategori']); ?></span>
        <h1 style="margin:0 0 4px;"><?php echo e($b['nama']); ?></h1>
        <p style="margin:0 0 14px; color:#6b6b6b;">Asal daerah: <?php echo e($b['asal_daerah']); ?></p>
        <p class="deskripsi"><?php echo e($b['deskripsi']); ?></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
