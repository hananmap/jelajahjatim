<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    if (in_array($status, array('berhasil', 'dibatalkan'))) {
        jalankan("UPDATE tiket SET status = ? WHERE id = ?", 'si', array($status, $id));
        set_pesan('Status tiket berhasil diubah.');
    }
    header('Location: tiket.php');
    exit;
}

$daftar = ambil_semua("SELECT t.*, u.nama AS nama_user, u.username, d.nama AS nama_destinasi FROM tiket t JOIN users u ON t.user_id = u.id JOIN destinasi d ON t.destinasi_id = d.id ORDER BY t.created_at DESC, t.id DESC");

$judul = 'Data Pembelian Tiket';
include '../includes/admin_header.php';
?>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Belum ada pembelian tiket.</div>
<?php } else { ?>
    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Kode</th>
                <th>Pembeli</th>
                <th>Destinasi</th>
                <th>Tgl Kunjungan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $t) { ?>
                <tr>
                    <td><span class="kode-tiket"><?php echo e($t['kode']); ?></span></td>
                    <td><?php echo e($t['nama_user']); ?> (<?php echo e($t['username']); ?>)</td>
                    <td><?php echo e($t['nama_destinasi']); ?></td>
                    <td><?php echo tanggal_indo($t['tanggal_kunjungan']); ?></td>
                    <td><?php echo $t['jumlah']; ?></td>
                    <td><?php echo rupiah($t['total']); ?></td>
                    <td><?php echo badge_status($t['status']); ?></td>
                    <td>
                        <form method="post" action="tiket.php">
                            <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                            <?php if ($t['status'] == 'berhasil') { ?>
                                <input type="hidden" name="status" value="dibatalkan">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Batalkan tiket ini?">Batalkan</button>
                            <?php } else { ?>
                                <input type="hidden" name="status" value="berhasil">
                                <button class="tombol tombol-kecil" type="submit">Aktifkan</button>
                            <?php } ?>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    if (in_array($status, array('berhasil', 'dibatalkan'))) {
        jalankan("UPDATE tiket SET status = ? WHERE id = ?", 'si', array($status, $id));
        set_pesan('Status tiket berhasil diubah.');
    }
    header('Location: tiket.php');
    exit;
}

$daftar = ambil_semua("SELECT t.*, u.nama AS nama_user, u.username, d.nama AS nama_destinasi FROM tiket t JOIN users u ON t.user_id = u.id JOIN destinasi d ON t.destinasi_id = d.id ORDER BY t.created_at DESC, t.id DESC");

$judul = 'Data Tiket';
include '../includes/admin_header.php';
?>

<div class="atas-tabel">
    <h1>Data Pembelian Tiket</h1>
</div>

<?php if (count($daftar) == 0) { ?>
    <div class="kosong">Belum ada pembelian tiket.</div>
<?php } else { ?>
    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Kode</th>
                <th>Pembeli</th>
                <th>Destinasi</th>
                <th>Tgl Kunjungan</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $t) { ?>
                <tr>
                    <td><span class="kode-tiket"><?php echo e($t['kode']); ?></span></td>
                    <td><?php echo e($t['nama_user']); ?> (<?php echo e($t['username']); ?>)</td>
                    <td><?php echo e($t['nama_destinasi']); ?></td>
                    <td><?php echo tanggal_indo($t['tanggal_kunjungan']); ?></td>
                    <td><?php echo $t['jumlah']; ?></td>
                    <td><?php echo rupiah($t['total']); ?></td>
                    <td><?php echo badge_status($t['status']); ?></td>
                    <td>
                        <form method="post" action="tiket.php">
                            <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                            <?php if ($t['status'] == 'berhasil') { ?>
                                <input type="hidden" name="status" value="dibatalkan">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Batalkan tiket ini?">Batalkan</button>
                            <?php } else { ?>
                                <input type="hidden" name="status" value="berhasil">
                                <button class="tombol tombol-kecil" type="submit">Aktifkan</button>
                            <?php } ?>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
