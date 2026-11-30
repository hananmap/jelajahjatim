<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_kategori = array('Gunung', 'Pantai', 'Air Terjun', 'Taman Nasional', 'Wisata Sejarah', 'Wisata Buatan', 'Lainnya');
$daftar_status = array('buka', 'ditutup', 'perbaikan');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama']);
        $kategori = $_POST['kategori'];
        $kota = trim($_POST['kota']);
        $deskripsi = trim($_POST['deskripsi']);
        $harga = (int)$_POST['harga_tiket'];
        $harga_libur = (int)$_POST['harga_libur'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan_status']);
        $sumber = trim($_POST['sumber']);

        if ($nama == '' || $kota == '' || $deskripsi == '' || $harga < 0 || $harga_libur < 0 || !in_array($status, $daftar_status)) {
            set_pesan('Data belum lengkap atau tidak valid.', 'error');
            header('Location: destinasi.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM destinasi WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE destinasi SET nama = ?, kategori = ?, kota = ?, deskripsi = ?, harga_tiket = ?, harga_libur = ?, status = ?, catatan_status = ?, sumber = ?, gambar = ? WHERE id = ?", 'ssssiissssi', array($nama, $kategori, $kota, $deskripsi, $harga, $harga_libur, $status, $catatan, $sumber, $gambar, $id));
            set_pesan('Destinasi berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO destinasi (nama, kategori, kota, deskripsi, harga_tiket, harga_libur, status, catatan_status, sumber, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", 'ssssiissss', array($nama, $kategori, $kota, $deskripsi, $harga, $harga_libur, $status, $catatan, $sumber, $gambar));
            set_pesan('Destinasi baru berhasil ditambahkan.');
        }
        header('Location: destinasi.php');
        exit;
    }

    if ($aksi_post == 'status_cepat') {
        $id = (int)$_POST['id'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan_status']);
        if (in_array($status, $daftar_status)) {
            jalankan("UPDATE destinasi SET status = ?, catatan_status = ? WHERE id = ?", 'ssi', array($status, $catatan, $id));
            set_pesan('Status destinasi berhasil diubah.');
        }
        header('Location: destinasi.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM destinasi WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM destinasi WHERE id = ?", 'i', array($id));
            set_pesan('Destinasi berhasil dihapus.');
        }
        header('Location: destinasi.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'nama' => '', 'kategori' => 'Gunung', 'kota' => '', 'deskripsi' => '', 'harga_tiket' => 0, 'harga_libur' => 0, 'sumber' => '', 'status' => 'buka', 'catatan_status' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Destinasi tidak ditemukan.', 'error');
        header('Location: destinasi.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM destinasi ORDER BY nama");
}

$judul = 'Kelola Destinasi';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <span></span>
        <a class="tombol tombol-oranye" href="destinasi.php?aksi=tambah">+ Tambah Destinasi</a>
    </div>
    <p>Gunakan kolom <strong>Status</strong> untuk mengubah informasi penutupan atau perbaikan secara cepat.</p>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kota</th>
                <th>Harga</th>
                <th>Status dan Catatan</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $d) { ?>
                <tr>
                    <td><?php echo e($d['nama']); ?></td>
                    <td><?php echo e($d['kategori']); ?></td>
                    <td><?php echo e($d['kota']); ?></td>
                    <td><?php echo rupiah($d['harga_tiket']); ?></td>
                    <td>
                        <form class="form-inline" method="post" action="destinasi.php">
                            <input type="hidden" name="aksi" value="status_cepat">
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            <select name="status">
                                <?php foreach ($daftar_status as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php if ($d['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                                <?php } ?>
                            </select>
                            <input type="text" name="catatan_status" placeholder="Catatan" value="<?php echo e($d['catatan_status']); ?>">
                            <button class="tombol tombol-kecil" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="destinasi.php?aksi=edit&id=<?php echo $d['id']; ?>">Edit</a>
                            <form method="post" action="destinasi.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus destinasi ini beserta tiket, ulasan dan favoritnya?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Destinasi' : 'Tambah Destinasi'; ?></h2>
        <form method="post" action="destinasi.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="nama">Nama Destinasi</label>
                <input type="text" name="nama" id="nama" value="<?php echo e($data['nama']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="kategori">Kategori</label>
                <select name="kategori" id="kategori">
                    <?php foreach ($daftar_kategori as $k) { ?>
                        <option value="<?php echo $k; ?>" <?php if ($data['kategori'] == $k) { echo 'selected'; } ?>><?php echo $k; ?></option>
                    <?php } ?>
                    <?php if (!in_array($data['kategori'], $daftar_kategori)) { ?>
                        <option value="<?php echo e($data['kategori']); ?>" selected><?php echo e($data['kategori']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="kota">Kota / Kabupaten</label>
                <input type="text" name="kota" id="kota" value="<?php echo e($data['kota']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
            </div>
            <div class="form-grup">
                <label for="harga_tiket">Harga Tiket Senin-Jumat (Rp)</label>
                <input type="number" name="harga_tiket" id="harga_tiket" min="0" value="<?php echo (int)$data['harga_tiket']; ?>" required>
                <small>Isi 0 jika gratis</small>
            </div>
            <div class="form-grup">
                <label for="harga_libur">Harga Tiket Sabtu-Minggu (Rp)</label>
                <input type="number" name="harga_libur" id="harga_libur" min="0" value="<?php echo (int)$data['harga_libur']; ?>" required>
                <small>Isi 0 jika harganya sama setiap hari</small>
            </div>
            <div class="form-grup">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <?php foreach ($daftar_status as $s) { ?>
                        <option value="<?php echo $s; ?>" <?php if ($data['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="catatan_status">Catatan Status</label>
                <input type="text" name="catatan_status" id="catatan_status" value="<?php echo e($data['catatan_status']); ?>">
                <small>Contoh: Ditutup sementara karena cuaca buruk</small>
            </div>
            <div class="form-grup">
                <label for="sumber">Sumber Informasi Harga</label>
                <input type="text" name="sumber" id="sumber" value="<?php echo e($data['sumber']); ?>">
                <small>Contoh: Pengumuman resmi pengelola, tanggal berlaku</small>
            </div>
            <div class="form-grup">
                <label for="gambar">Gambar</label>
                <?php if ($data['gambar'] != '') { ?>
                    <div style="width:160px; height:100px; margin-bottom:6px;"><?php echo gambar_html($data['gambar'], $data['nama'], '../'); ?></div>
                <?php } ?>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp">
                <small>JPG, PNG atau WEBP, maksimal 2 MB</small>
            </div>
            <button class="tombol" type="submit">Simpan</button>
            <a class="tombol tombol-abu" href="destinasi.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_kategori = array('Gunung', 'Pantai', 'Air Terjun', 'Taman Nasional', 'Wisata Sejarah', 'Wisata Buatan', 'Lainnya');
$daftar_status = array('buka', 'ditutup', 'perbaikan');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama']);
        $kategori = $_POST['kategori'];
        $kota = trim($_POST['kota']);
        $deskripsi = trim($_POST['deskripsi']);
        $harga = (int)$_POST['harga_tiket'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan_status']);

        if ($nama == '' || $kota == '' || $deskripsi == '' || $harga < 0 || !in_array($status, $daftar_status)) {
            set_pesan('Data belum lengkap atau tidak valid.', 'error');
            header('Location: destinasi.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM destinasi WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE destinasi SET nama = ?, kategori = ?, kota = ?, deskripsi = ?, harga_tiket = ?, status = ?, catatan_status = ?, gambar = ? WHERE id = ?", 'ssssisssi', array($nama, $kategori, $kota, $deskripsi, $harga, $status, $catatan, $gambar, $id));
            set_pesan('Destinasi berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO destinasi (nama, kategori, kota, deskripsi, harga_tiket, status, catatan_status, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'ssssisss', array($nama, $kategori, $kota, $deskripsi, $harga, $status, $catatan, $gambar));
            set_pesan('Destinasi baru berhasil ditambahkan.');
        }
        header('Location: destinasi.php');
        exit;
    }

    if ($aksi_post == 'status_cepat') {
        $id = (int)$_POST['id'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan_status']);
        if (in_array($status, $daftar_status)) {
            jalankan("UPDATE destinasi SET status = ?, catatan_status = ? WHERE id = ?", 'ssi', array($status, $catatan, $id));
            set_pesan('Status destinasi berhasil diubah.');
        }
        header('Location: destinasi.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM destinasi WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM destinasi WHERE id = ?", 'i', array($id));
            set_pesan('Destinasi berhasil dihapus.');
        }
        header('Location: destinasi.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'nama' => '', 'kategori' => 'Gunung', 'kota' => '', 'deskripsi' => '', 'harga_tiket' => 0, 'status' => 'buka', 'catatan_status' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM destinasi WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Destinasi tidak ditemukan.', 'error');
        header('Location: destinasi.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM destinasi ORDER BY nama");
}

$judul = 'Kelola Destinasi';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <h1>Kelola Destinasi</h1>
        <a class="tombol tombol-oranye" href="destinasi.php?aksi=tambah">+ Tambah Destinasi</a>
    </div>
    <p>Gunakan kolom <strong>Status</strong> untuk mengubah informasi penutupan atau perbaikan secara cepat.</p>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kota</th>
                <th>Harga</th>
                <th>Status dan Catatan</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $d) { ?>
                <tr>
                    <td><?php echo e($d['nama']); ?></td>
                    <td><?php echo e($d['kategori']); ?></td>
                    <td><?php echo e($d['kota']); ?></td>
                    <td><?php echo rupiah($d['harga_tiket']); ?></td>
                    <td>
                        <form class="form-inline" method="post" action="destinasi.php">
                            <input type="hidden" name="aksi" value="status_cepat">
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            <select name="status">
                                <?php foreach ($daftar_status as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php if ($d['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                                <?php } ?>
                            </select>
                            <input type="text" name="catatan_status" placeholder="Catatan" value="<?php echo e($d['catatan_status']); ?>">
                            <button class="tombol tombol-kecil" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="destinasi.php?aksi=edit&id=<?php echo $d['id']; ?>">Edit</a>
                            <form method="post" action="destinasi.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus destinasi ini beserta tiket, ulasan dan favoritnya?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Destinasi' : 'Tambah Destinasi'; ?></h2>
        <form method="post" action="destinasi.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="nama">Nama Destinasi</label>
                <input type="text" name="nama" id="nama" value="<?php echo e($data['nama']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="kategori">Kategori</label>
                <select name="kategori" id="kategori">
                    <?php foreach ($daftar_kategori as $k) { ?>
                        <option value="<?php echo $k; ?>" <?php if ($data['kategori'] == $k) { echo 'selected'; } ?>><?php echo $k; ?></option>
                    <?php } ?>
                    <?php if (!in_array($data['kategori'], $daftar_kategori)) { ?>
                        <option value="<?php echo e($data['kategori']); ?>" selected><?php echo e($data['kategori']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="kota">Kota / Kabupaten</label>
                <input type="text" name="kota" id="kota" value="<?php echo e($data['kota']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
            </div>
            <div class="form-grup">
                <label for="harga_tiket">Harga Tiket (Rp)</label>
                <input type="number" name="harga_tiket" id="harga_tiket" min="0" value="<?php echo (int)$data['harga_tiket']; ?>" required>
                <small>Isi 0 jika gratis</small>
            </div>
            <div class="form-grup">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <?php foreach ($daftar_status as $s) { ?>
                        <option value="<?php echo $s; ?>" <?php if ($data['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-grup">
                <label for="catatan_status">Catatan Status</label>
                <input type="text" name="catatan_status" id="catatan_status" value="<?php echo e($data['catatan_status']); ?>">
                <small>Contoh: Ditutup sementara karena cuaca buruk</small>
            </div>
            <div class="form-grup">
                <label for="gambar">Gambar</label>
                <?php if ($data['gambar'] != '') { ?>
                    <div style="width:160px; height:100px; margin-bottom:6px;"><?php echo gambar_html($data['gambar'], $data['nama'], '../'); ?></div>
                <?php } ?>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp">
                <small>JPG, PNG atau WEBP, maksimal 2 MB</small>
            </div>
            <button class="tombol" type="submit">Simpan</button>
            <a class="tombol tombol-abu" href="destinasi.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
