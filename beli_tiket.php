<<<<<<< HEAD
<?php
include 'includes/fungsi.php';
wajib_user();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));

if (!$d) {
    set_pesan('Destinasi tidak ditemukan.', 'error');
    header('Location: destinasi.php');
    exit;
}

if ($d['status'] != 'buka') {
    set_pesan('Tiket ' . $d['nama'] . ' tidak bisa dibeli karena sedang ' . $d['status'] . '.', 'error');
    header('Location: destinasi_detail.php?id=' . $id);
    exit;
}

$tanggal = '';
$jumlah = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jumlah = (int)$_POST['jumlah'];

    $tgl_valid = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (!$tgl_valid || $tgl_valid->format('Y-m-d') != $tanggal) {
        set_pesan('Tanggal kunjungan tidak valid.', 'error');
    } elseif ($tanggal < date('Y-m-d')) {
        set_pesan('Tanggal kunjungan tidak boleh sebelum hari ini.', 'error');
    } elseif ($jumlah < 1 || $jumlah > 10) {
        set_pesan('Jumlah tiket harus 1 sampai 10.', 'error');
    } else {
        $total = harga_untuk($d, $tanggal) * $jumlah;
        $kode = 'JJ' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
        jalankan("INSERT INTO tiket (kode, user_id, destinasi_id, tanggal_kunjungan, jumlah, total) VALUES (?, ?, ?, ?, ?, ?)", 'siisii', array($kode, $_SESSION['user_id'], $id, $tanggal, $jumlah, $total));
        set_pesan('Tiket berhasil dibeli! Kode tiketmu: ' . $kode);
        header('Location: tiket_saya.php');
        exit;
    }
}

$judul = 'Beli Tiket';
$subjudul = $d['nama'];
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Beli Tiket</h2>
    <h3 style="margin:0;"><?php echo e($d['nama']); ?></h3>
    <p style="margin:0 0 4px; color:#6b6b6b;"><?php echo e($d['kota']); ?></p>
    <p style="margin:0 0 16px;">
        Senin-Jumat: <strong><?php echo rupiah($d['harga_tiket']); ?></strong>
        <?php if ($d['harga_libur'] > 0) { ?>
            <br>Sabtu-Minggu: <strong><?php echo rupiah($d['harga_libur']); ?></strong>
        <?php } ?>
        <br><small>Harga per orang (wisatawan nusantara)</small>
    </p>

    <form method="post" action="beli_tiket.php?id=<?php echo $d['id']; ?>" id="formTiket" data-harga="<?php echo (int)$d['harga_tiket']; ?>" data-harga-libur="<?php echo (int)$d['harga_libur']; ?>">
        <div class="form-grup">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" min="<?php echo date('Y-m-d'); ?>" value="<?php echo e($tanggal); ?>" required>
        </div>
        <div class="form-grup">
            <label for="jumlah">Jumlah Tiket</label>
            <input type="number" name="jumlah" id="jumlah" min="1" max="10" value="<?php echo $jumlah; ?>" required>
            <small>Maksimal 10 tiket sekali beli</small>
        </div>
        <p>Total bayar: <strong id="totalHarga"><?php echo rupiah(harga_untuk($d, $tanggal) * $jumlah); ?></strong></p>
        <button class="tombol tombol-oranye tombol-penuh" type="submit">Beli Sekarang</button>
        <a class="tombol tombol-abu tombol-penuh" href="destinasi_detail.php?id=<?php echo $d['id']; ?>">Batal</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';
wajib_user();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));

if (!$d) {
    set_pesan('Destinasi tidak ditemukan.', 'error');
    header('Location: destinasi.php');
    exit;
}

if ($d['status'] != 'buka') {
    set_pesan('Tiket ' . $d['nama'] . ' tidak bisa dibeli karena sedang ' . $d['status'] . '.', 'error');
    header('Location: destinasi_detail.php?id=' . $id);
    exit;
}

$tanggal = '';
$jumlah = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jumlah = (int)$_POST['jumlah'];

    $tgl_valid = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (!$tgl_valid || $tgl_valid->format('Y-m-d') != $tanggal) {
        set_pesan('Tanggal kunjungan tidak valid.', 'error');
    } elseif ($tanggal < date('Y-m-d')) {
        set_pesan('Tanggal kunjungan tidak boleh sebelum hari ini.', 'error');
    } elseif ($jumlah < 1 || $jumlah > 10) {
        set_pesan('Jumlah tiket harus 1 sampai 10.', 'error');
    } else {
        $total = $d['harga_tiket'] * $jumlah;
        $kode = 'JJ' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
        jalankan("INSERT INTO tiket (kode, user_id, destinasi_id, tanggal_kunjungan, jumlah, total) VALUES (?, ?, ?, ?, ?, ?)", 'siisii', array($kode, $_SESSION['user_id'], $id, $tanggal, $jumlah, $total));
        set_pesan('Tiket berhasil dibeli! Kode tiketmu: ' . $kode);
        header('Location: tiket_saya.php');
        exit;
    }
}

$judul = 'Beli Tiket';
include 'includes/header.php';
?>

<div class="form-kotak">
    <h2>Beli Tiket</h2>
    <h3 style="margin:0;"><?php echo e($d['nama']); ?></h3>
    <p style="margin:0 0 16px; color:#6b6b6b;"><?php echo e($d['kota']); ?> - <?php echo rupiah($d['harga_tiket']); ?> / orang</p>

    <form method="post" action="beli_tiket.php?id=<?php echo $d['id']; ?>" id="formTiket" data-harga="<?php echo (int)$d['harga_tiket']; ?>">
        <div class="form-grup">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" min="<?php echo date('Y-m-d'); ?>" value="<?php echo e($tanggal); ?>" required>
        </div>
        <div class="form-grup">
            <label for="jumlah">Jumlah Tiket</label>
            <input type="number" name="jumlah" id="jumlah" min="1" max="10" value="<?php echo $jumlah; ?>" required>
            <small>Maksimal 10 tiket sekali beli</small>
        </div>
        <p>Total bayar: <strong id="totalHarga"><?php echo rupiah($d['harga_tiket'] * $jumlah); ?></strong></p>
        <button class="tombol tombol-oranye tombol-penuh" type="submit">Beli Sekarang</button>
        <a class="tombol tombol-abu tombol-penuh" href="destinasi_detail.php?id=<?php echo $d['id']; ?>">Batal</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
