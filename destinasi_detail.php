<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));

if (!$d) {
    set_pesan('Destinasi tidak ditemukan.', 'error');
    header('Location: destinasi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    wajib_user();
    $user_id = $_SESSION['user_id'];
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

    if ($aksi == 'favorit') {
        $ada = ambil_satu("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?", 'ii', array($user_id, $id));
        if ($ada) {
            jalankan("DELETE FROM favorit WHERE id = ?", 'i', array($ada['id']));
            set_pesan('Dihapus dari favorit.', 'info');
        } else {
            jalankan("INSERT INTO favorit (user_id, destinasi_id) VALUES (?, ?)", 'ii', array($user_id, $id));
            set_pesan('Ditambahkan ke favorit.');
        }
    }

    if ($aksi == 'ulasan') {
        $rating = (int)$_POST['rating'];
        $komentar = trim($_POST['komentar']);
        if ($rating < 1 || $rating > 5 || $komentar == '') {
            set_pesan('Rating dan komentar wajib diisi.', 'error');
        } else {
            $ada = ambil_satu("SELECT id FROM ulasan WHERE user_id = ? AND destinasi_id = ?", 'ii', array($user_id, $id));
            if ($ada) {
                jalankan("UPDATE ulasan SET rating = ?, komentar = ?, created_at = NOW() WHERE id = ?", 'isi', array($rating, $komentar, $ada['id']));
                set_pesan('Ulasanmu berhasil diperbarui.');
            } else {
                jalankan("INSERT INTO ulasan (user_id, destinasi_id, rating, komentar) VALUES (?, ?, ?, ?)", 'iiis', array($user_id, $id, $rating, $komentar));
                set_pesan('Terima kasih, ulasanmu sudah disimpan.');
            }
        }
    }

    header('Location: destinasi_detail.php?id=' . $id);
    exit;
}

$rata = ambil_satu("SELECT ROUND(AVG(rating), 1) AS rata, COUNT(*) AS jumlah FROM ulasan WHERE destinasi_id = ?", 'i', array($id));
$ulasan = ambil_semua("SELECT u.*, us.nama FROM ulasan u JOIN users us ON u.user_id = us.id WHERE u.destinasi_id = ? ORDER BY u.created_at DESC", 'i', array($id));

$sudah_fav = false;
$ulasan_saya = null;
if (sudah_login() && !is_admin()) {
    $sudah_fav = ambil_satu("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?", 'ii', array($_SESSION['user_id'], $id)) ? true : false;
    $ulasan_saya = ambil_satu("SELECT * FROM ulasan WHERE user_id = ? AND destinasi_id = ?", 'ii', array($_SESSION['user_id'], $id));
}

$judul = $d['nama'];
$subjudul = $d['kategori'] . ' - ' . $d['kota'];
include 'includes/header.php';
?>

<p><a href="destinasi.php">&laquo; Kembali ke daftar destinasi</a></p>

<?php if ($d['status'] == 'buka' && $d['catatan_status'] != '') { ?>
    <div class="alert alert-info"><?php echo e($d['catatan_status']); ?></div>
<?php } ?>

<?php if ($d['status'] != 'buka') { ?>
    <div class="alert <?php echo $d['status'] == 'ditutup' ? 'alert-error' : 'alert-peringatan'; ?>">
        <strong>Status: <?php echo e(ucfirst($d['status'])); ?>.</strong>
        <?php echo e($d['catatan_status']); ?>
    </div>
<?php } ?>

<div class="detail">
    <div>
        <div class="detail-gambar"><?php echo gambar_html($d['gambar'], $d['nama']); ?></div>
        <p class="deskripsi" style="margin-top:16px;"><?php echo e($d['deskripsi']); ?></p>
    </div>

    <div>
        <div class="panel">
            <p style="margin:0;">Harga tiket masuk</p>
            <p class="harga-besar"><?php echo rupiah($d['harga_tiket']); ?></p>
            <?php if ($d['harga_libur'] > 0) { ?>
                <p style="margin:0;"><small>Senin-Jumat. Sabtu-Minggu: <strong><?php echo rupiah($d['harga_libur']); ?></strong></small></p>
            <?php } ?>
            <?php if ($d['sumber'] != '') { ?>
                <p style="margin:6px 0 0;"><small>Sumber harga: <?php echo e($d['sumber']); ?></small></p>
            <?php } ?>
            <p>Status: <?php echo badge_status($d['status']); ?></p>

            <?php if (is_admin()) { ?>
                <a class="tombol tombol-penuh" href="admin/destinasi.php?aksi=edit&id=<?php echo $d['id']; ?>">Edit di Panel Admin</a>
            <?php } elseif (!sudah_login()) { ?>
                <a class="tombol tombol-penuh tombol-oranye" href="login.php">Login untuk Beli Tiket</a>
            <?php } else { ?>
                <?php if ($d['status'] == 'buka') { ?>
                    <a class="tombol tombol-penuh tombol-oranye" href="beli_tiket.php?id=<?php echo $d['id']; ?>">Beli Tiket</a>
                <?php } else { ?>
                    <button class="tombol tombol-penuh" disabled>Tiket tidak tersedia</button>
                <?php } ?>
                <form method="post" action="destinasi_detail.php?id=<?php echo $d['id']; ?>">
                    <input type="hidden" name="aksi" value="favorit">
                    <button class="tombol tombol-penuh tombol-abu" type="submit">
                        <?php echo $sudah_fav ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>
                    </button>
                </form>
            <?php } ?>
        </div>

        <div class="panel">
            <h3>Rating</h3>
            <?php if ($rata['jumlah'] > 0) { ?>
                <p style="margin:0;"><span style="color:#e8833a;"><?php echo bintang($rata['rata']); ?></span> <?php echo $rata['rata']; ?>/5 (<?php echo $rata['jumlah']; ?> ulasan)</p>
            <?php } else { ?>
                <p style="margin:0;">Belum ada ulasan.</p>
            <?php } ?>
        </div>
    </div>
</div>

<h2 class="judul-bagian">Ulasan Pengunjung</h2>

<?php if (sudah_login() && !is_admin()) { ?>
    <div class="panel">
        <h3><?php echo $ulasan_saya ? 'Ubah Ulasanmu' : 'Tulis Ulasan'; ?></h3>
        <form method="post" action="destinasi_detail.php?id=<?php echo $d['id']; ?>">
            <input type="hidden" name="aksi" value="ulasan">
            <div class="form-grup">
                <label for="rating">Rating</label>
                <select name="rating" id="rating">
                    <?php for ($r = 5; $r >= 1; $r--) { ?>
                        <option value="<?php echo $r; ?>" <?php if ($ulasan_saya && $ulasan_saya['rating'] == $r) { echo 'selected'; } ?>><?php echo $r; ?> - <?php echo bintang($r); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="komentar">Komentar</label>
                <textarea name="komentar" id="komentar" required><?php echo $ulasan_saya ? e($ulasan_saya['komentar']) : ''; ?></textarea>
            </div>
            <button class="tombol" type="submit">Simpan Ulasan</button>
        </form>
    </div>
<?php } elseif (!sudah_login()) { ?>
    <div class="alert alert-info"><a href="login.php">Login</a> untuk menulis ulasan.</div>
<?php } ?>

<div class="panel">
    <?php if (count($ulasan) == 0) { ?>
        <p>Belum ada ulasan untuk destinasi ini.</p>
    <?php } ?>
    <?php foreach ($ulasan as $u) { ?>
        <div class="ulasan-item">
            <strong><?php echo e($u['nama']); ?></strong>
            <span class="bintang"><?php echo bintang($u['rating']); ?></span>
            <small>- <?php echo tanggal_indo($u['created_at']); ?></small>
            <p style="margin:4px 0 0;"><?php echo e($u['komentar']); ?></p>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$d = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));

if (!$d) {
    set_pesan('Destinasi tidak ditemukan.', 'error');
    header('Location: destinasi.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    wajib_user();
    $user_id = $_SESSION['user_id'];
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

    if ($aksi == 'favorit') {
        $ada = ambil_satu("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?", 'ii', array($user_id, $id));
        if ($ada) {
            jalankan("DELETE FROM favorit WHERE id = ?", 'i', array($ada['id']));
            set_pesan('Dihapus dari favorit.', 'info');
        } else {
            jalankan("INSERT INTO favorit (user_id, destinasi_id) VALUES (?, ?)", 'ii', array($user_id, $id));
            set_pesan('Ditambahkan ke favorit.');
        }
    }

    if ($aksi == 'ulasan') {
        $rating = (int)$_POST['rating'];
        $komentar = trim($_POST['komentar']);
        if ($rating < 1 || $rating > 5 || $komentar == '') {
            set_pesan('Rating dan komentar wajib diisi.', 'error');
        } else {
            $ada = ambil_satu("SELECT id FROM ulasan WHERE user_id = ? AND destinasi_id = ?", 'ii', array($user_id, $id));
            if ($ada) {
                jalankan("UPDATE ulasan SET rating = ?, komentar = ?, created_at = NOW() WHERE id = ?", 'isi', array($rating, $komentar, $ada['id']));
                set_pesan('Ulasanmu berhasil diperbarui.');
            } else {
                jalankan("INSERT INTO ulasan (user_id, destinasi_id, rating, komentar) VALUES (?, ?, ?, ?)", 'iiis', array($user_id, $id, $rating, $komentar));
                set_pesan('Terima kasih, ulasanmu sudah disimpan.');
            }
        }
    }

    header('Location: destinasi_detail.php?id=' . $id);
    exit;
}

$rata = ambil_satu("SELECT ROUND(AVG(rating), 1) AS rata, COUNT(*) AS jumlah FROM ulasan WHERE destinasi_id = ?", 'i', array($id));
$ulasan = ambil_semua("SELECT u.*, us.nama FROM ulasan u JOIN users us ON u.user_id = us.id WHERE u.destinasi_id = ? ORDER BY u.created_at DESC", 'i', array($id));

$sudah_fav = false;
$ulasan_saya = null;
if (sudah_login() && !is_admin()) {
    $sudah_fav = ambil_satu("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?", 'ii', array($_SESSION['user_id'], $id)) ? true : false;
    $ulasan_saya = ambil_satu("SELECT * FROM ulasan WHERE user_id = ? AND destinasi_id = ?", 'ii', array($_SESSION['user_id'], $id));
}

$judul = $d['nama'];
include 'includes/header.php';
?>

<p><a href="destinasi.php">&laquo; Kembali ke daftar destinasi</a></p>

<?php if ($d['status'] != 'buka') { ?>
    <div class="alert <?php echo $d['status'] == 'ditutup' ? 'alert-error' : 'alert-peringatan'; ?>">
        <strong>Status: <?php echo e(ucfirst($d['status'])); ?>.</strong>
        <?php echo e($d['catatan_status']); ?>
    </div>
<?php } ?>

<div class="detail">
    <div>
        <div class="detail-gambar"><?php echo gambar_html($d['gambar'], $d['nama']); ?></div>
        <span class="kategori" style="display:block; margin-top:16px;"><?php echo e($d['kategori']); ?></span>
        <h1 style="margin:0 0 4px;"><?php echo e($d['nama']); ?></h1>
        <p style="margin:0 0 14px; color:#6b6b6b;"><?php echo e($d['kota']); ?></p>
        <p class="deskripsi"><?php echo e($d['deskripsi']); ?></p>
    </div>

    <div>
        <div class="panel">
            <p style="margin:0;">Harga tiket masuk</p>
            <p class="harga-besar"><?php echo rupiah($d['harga_tiket']); ?></p>
            <p>Status: <?php echo badge_status($d['status']); ?></p>

            <?php if (is_admin()) { ?>
                <a class="tombol tombol-penuh" href="admin/destinasi.php?aksi=edit&id=<?php echo $d['id']; ?>">Edit di Panel Admin</a>
            <?php } elseif (!sudah_login()) { ?>
                <a class="tombol tombol-penuh tombol-oranye" href="login.php">Login untuk Beli Tiket</a>
            <?php } else { ?>
                <?php if ($d['status'] == 'buka') { ?>
                    <a class="tombol tombol-penuh tombol-oranye" href="beli_tiket.php?id=<?php echo $d['id']; ?>">Beli Tiket</a>
                <?php } else { ?>
                    <button class="tombol tombol-penuh" disabled>Tiket tidak tersedia</button>
                <?php } ?>
                <form method="post" action="destinasi_detail.php?id=<?php echo $d['id']; ?>">
                    <input type="hidden" name="aksi" value="favorit">
                    <button class="tombol tombol-penuh tombol-abu" type="submit">
                        <?php echo $sudah_fav ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>
                    </button>
                </form>
            <?php } ?>
        </div>

        <div class="panel">
            <h3>Rating</h3>
            <?php if ($rata['jumlah'] > 0) { ?>
                <p style="margin:0;"><span style="color:#e8833a;"><?php echo bintang($rata['rata']); ?></span> <?php echo $rata['rata']; ?>/5 (<?php echo $rata['jumlah']; ?> ulasan)</p>
            <?php } else { ?>
                <p style="margin:0;">Belum ada ulasan.</p>
            <?php } ?>
        </div>
    </div>
</div>

<h2 class="judul-bagian">Ulasan Pengunjung</h2>

<?php if (sudah_login() && !is_admin()) { ?>
    <div class="panel">
        <h3><?php echo $ulasan_saya ? 'Ubah Ulasanmu' : 'Tulis Ulasan'; ?></h3>
        <form method="post" action="destinasi_detail.php?id=<?php echo $d['id']; ?>">
            <input type="hidden" name="aksi" value="ulasan">
            <div class="form-grup">
                <label for="rating">Rating</label>
                <select name="rating" id="rating">
                    <?php for ($r = 5; $r >= 1; $r--) { ?>
                        <option value="<?php echo $r; ?>" <?php if ($ulasan_saya && $ulasan_saya['rating'] == $r) { echo 'selected'; } ?>><?php echo $r; ?> - <?php echo bintang($r); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="komentar">Komentar</label>
                <textarea name="komentar" id="komentar" required><?php echo $ulasan_saya ? e($ulasan_saya['komentar']) : ''; ?></textarea>
            </div>
            <button class="tombol" type="submit">Simpan Ulasan</button>
        </form>
    </div>
<?php } elseif (!sudah_login()) { ?>
    <div class="alert alert-info"><a href="login.php">Login</a> untuk menulis ulasan.</div>
<?php } ?>

<div class="panel">
    <?php if (count($ulasan) == 0) { ?>
        <p>Belum ada ulasan untuk destinasi ini.</p>
    <?php } ?>
    <?php foreach ($ulasan as $u) { ?>
        <div class="ulasan-item">
            <strong><?php echo e($u['nama']); ?></strong>
            <span class="bintang"><?php echo bintang($u['rating']); ?></span>
            <small>- <?php echo tanggal_indo($u['created_at']); ?></small>
            <p style="margin:4px 0 0;"><?php echo e($u['komentar']); ?></p>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
