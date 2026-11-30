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
