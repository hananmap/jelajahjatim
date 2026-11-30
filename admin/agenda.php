<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_status = array('terjadwal', 'diundur', 'dibatalkan', 'selesai');

function tanggal_valid($tanggal) {
    $cek = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $cek && $cek->format('Y-m-d') == $tanggal;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $judul_agenda = trim($_POST['judul']);
        $kota = trim($_POST['kota']);
        $lokasi = trim($_POST['lokasi']);
        $tanggal = $_POST['tanggal'];
        $deskripsi = trim($_POST['deskripsi']);
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan']);
        $sumber = trim($_POST['sumber']);

        if ($judul_agenda == '' || $kota == '' || $lokasi == '' || $deskripsi == '' || !tanggal_valid($tanggal) || !in_array($status, $daftar_status)) {
            set_pesan('Data belum lengkap atau tidak valid.', 'error');
            header('Location: agenda.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM agenda WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE agenda SET judul = ?, kota = ?, lokasi = ?, tanggal = ?, deskripsi = ?, status = ?, catatan = ?, sumber = ?, gambar = ? WHERE id = ?", 'sssssssssi', array($judul_agenda, $kota, $lokasi, $tanggal, $deskripsi, $status, $catatan, $sumber, $gambar, $id));
            set_pesan('Agenda berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO agenda (judul, kota, lokasi, tanggal, deskripsi, status, catatan, sumber, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", 'sssssssss', array($judul_agenda, $kota, $lokasi, $tanggal, $deskripsi, $status, $catatan, $sumber, $gambar));
            set_pesan('Agenda baru berhasil ditambahkan.');
        }
        header('Location: agenda.php');
        exit;
    }

    if ($aksi_post == 'jadwal_cepat') {
        $id = (int)$_POST['id'];
        $tanggal = $_POST['tanggal'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan']);
        if (tanggal_valid($tanggal) && in_array($status, $daftar_status)) {
            jalankan("UPDATE agenda SET tanggal = ?, status = ?, catatan = ? WHERE id = ?", 'sssi', array($tanggal, $status, $catatan, $id));
            set_pesan('Jadwal agenda berhasil diubah.');
        } else {
            set_pesan('Tanggal atau status tidak valid.', 'error');
        }
        header('Location: agenda.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM agenda WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM agenda WHERE id = ?", 'i', array($id));
            set_pesan('Agenda berhasil dihapus.');
        }
        header('Location: agenda.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'judul' => '', 'kota' => '', 'lokasi' => '', 'tanggal' => date('Y-m-d'), 'deskripsi' => '', 'status' => 'terjadwal', 'catatan' => '', 'sumber' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM agenda WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Agenda tidak ditemukan.', 'error');
        header('Location: agenda.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM agenda ORDER BY tanggal DESC");
}

$judul = 'Kelola Agenda';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <span></span>
        <a class="tombol tombol-oranye" href="agenda.php?aksi=tambah">+ Tambah Agenda</a>
    </div>
    <p>Gunakan kolom <strong>Jadwal</strong> untuk mengundurkan atau membatalkan agenda dengan cepat.</p>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Judul</th>
                <th>Kota</th>
                <th>Jadwal</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $a) { ?>
                <tr>
                    <td><?php echo e($a['judul']); ?><br><?php echo badge_status($a['status']); ?></td>
                    <td><?php echo e($a['kota']); ?></td>
                    <td>
                        <form class="form-inline" method="post" action="agenda.php">
                            <input type="hidden" name="aksi" value="jadwal_cepat">
                            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                            <input type="date" name="tanggal" value="<?php echo e($a['tanggal']); ?>">
                            <select name="status">
                                <?php foreach ($daftar_status as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php if ($a['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                                <?php } ?>
                            </select>
                            <input type="text" name="catatan" placeholder="Catatan" value="<?php echo e($a['catatan']); ?>">
                            <button class="tombol tombol-kecil" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="agenda.php?aksi=edit&id=<?php echo $a['id']; ?>">Edit</a>
                            <form method="post" action="agenda.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus agenda ini?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Agenda' : 'Tambah Agenda'; ?></h2>
        <form method="post" action="agenda.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="judul">Judul Agenda</label>
                <input type="text" name="judul" id="judul" value="<?php echo e($data['judul']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="kota">Kota / Kabupaten</label>
                <input type="text" name="kota" id="kota" value="<?php echo e($data['kota']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="lokasi">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" value="<?php echo e($data['lokasi']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?php echo e($data['tanggal']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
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
                <label for="catatan">Catatan Perubahan</label>
                <input type="text" name="catatan" id="catatan" value="<?php echo e($data['catatan']); ?>">
                <small>Contoh: Jadwal diundur karena cuaca</small>
            </div>
            <div class="form-grup">
                <label for="sumber">Sumber Informasi</label>
                <input type="text" name="sumber" id="sumber" value="<?php echo e($data['sumber']); ?>">
                <small>Contoh: Pengumuman resmi penyelenggara atau Kemenpar</small>
            </div>
            <div class="form-grup">
                <label for="gambar">Gambar</label>
                <?php if ($data['gambar'] != '') { ?>
                    <div style="width:160px; height:100px; margin-bottom:6px;"><?php echo gambar_html($data['gambar'], $data['judul'], '../'); ?></div>
                <?php } ?>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp">
                <small>JPG, PNG atau WEBP, maksimal 2 MB</small>
            </div>
            <button class="tombol" type="submit">Simpan</button>
            <a class="tombol tombol-abu" href="agenda.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_status = array('terjadwal', 'diundur', 'dibatalkan', 'selesai');

function tanggal_valid($tanggal) {
    $cek = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $cek && $cek->format('Y-m-d') == $tanggal;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $judul_agenda = trim($_POST['judul']);
        $kota = trim($_POST['kota']);
        $lokasi = trim($_POST['lokasi']);
        $tanggal = $_POST['tanggal'];
        $deskripsi = trim($_POST['deskripsi']);
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan']);

        if ($judul_agenda == '' || $kota == '' || $lokasi == '' || $deskripsi == '' || !tanggal_valid($tanggal) || !in_array($status, $daftar_status)) {
            set_pesan('Data belum lengkap atau tidak valid.', 'error');
            header('Location: agenda.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM agenda WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE agenda SET judul = ?, kota = ?, lokasi = ?, tanggal = ?, deskripsi = ?, status = ?, catatan = ?, gambar = ? WHERE id = ?", 'ssssssssi', array($judul_agenda, $kota, $lokasi, $tanggal, $deskripsi, $status, $catatan, $gambar, $id));
            set_pesan('Agenda berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO agenda (judul, kota, lokasi, tanggal, deskripsi, status, catatan, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)", 'ssssssss', array($judul_agenda, $kota, $lokasi, $tanggal, $deskripsi, $status, $catatan, $gambar));
            set_pesan('Agenda baru berhasil ditambahkan.');
        }
        header('Location: agenda.php');
        exit;
    }

    if ($aksi_post == 'jadwal_cepat') {
        $id = (int)$_POST['id'];
        $tanggal = $_POST['tanggal'];
        $status = $_POST['status'];
        $catatan = trim($_POST['catatan']);
        if (tanggal_valid($tanggal) && in_array($status, $daftar_status)) {
            jalankan("UPDATE agenda SET tanggal = ?, status = ?, catatan = ? WHERE id = ?", 'sssi', array($tanggal, $status, $catatan, $id));
            set_pesan('Jadwal agenda berhasil diubah.');
        } else {
            set_pesan('Tanggal atau status tidak valid.', 'error');
        }
        header('Location: agenda.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM agenda WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM agenda WHERE id = ?", 'i', array($id));
            set_pesan('Agenda berhasil dihapus.');
        }
        header('Location: agenda.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'judul' => '', 'kota' => '', 'lokasi' => '', 'tanggal' => date('Y-m-d'), 'deskripsi' => '', 'status' => 'terjadwal', 'catatan' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM agenda WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Agenda tidak ditemukan.', 'error');
        header('Location: agenda.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM agenda ORDER BY tanggal DESC");
}

$judul = 'Kelola Agenda';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <h1>Kelola Agenda</h1>
        <a class="tombol tombol-oranye" href="agenda.php?aksi=tambah">+ Tambah Agenda</a>
    </div>
    <p>Gunakan kolom <strong>Jadwal</strong> untuk mengundurkan atau membatalkan agenda dengan cepat.</p>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Judul</th>
                <th>Kota</th>
                <th>Jadwal</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $a) { ?>
                <tr>
                    <td><?php echo e($a['judul']); ?><br><?php echo badge_status($a['status']); ?></td>
                    <td><?php echo e($a['kota']); ?></td>
                    <td>
                        <form class="form-inline" method="post" action="agenda.php">
                            <input type="hidden" name="aksi" value="jadwal_cepat">
                            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                            <input type="date" name="tanggal" value="<?php echo e($a['tanggal']); ?>">
                            <select name="status">
                                <?php foreach ($daftar_status as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php if ($a['status'] == $s) { echo 'selected'; } ?>><?php echo ucfirst($s); ?></option>
                                <?php } ?>
                            </select>
                            <input type="text" name="catatan" placeholder="Catatan" value="<?php echo e($a['catatan']); ?>">
                            <button class="tombol tombol-kecil" type="submit">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="agenda.php?aksi=edit&id=<?php echo $a['id']; ?>">Edit</a>
                            <form method="post" action="agenda.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus agenda ini?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Agenda' : 'Tambah Agenda'; ?></h2>
        <form method="post" action="agenda.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="judul">Judul Agenda</label>
                <input type="text" name="judul" id="judul" value="<?php echo e($data['judul']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="kota">Kota / Kabupaten</label>
                <input type="text" name="kota" id="kota" value="<?php echo e($data['kota']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="lokasi">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" value="<?php echo e($data['lokasi']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?php echo e($data['tanggal']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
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
                <label for="catatan">Catatan Perubahan</label>
                <input type="text" name="catatan" id="catatan" value="<?php echo e($data['catatan']); ?>">
                <small>Contoh: Jadwal diundur karena cuaca</small>
            </div>
            <div class="form-grup">
                <label for="gambar">Gambar</label>
                <?php if ($data['gambar'] != '') { ?>
                    <div style="width:160px; height:100px; margin-bottom:6px;"><?php echo gambar_html($data['gambar'], $data['judul'], '../'); ?></div>
                <?php } ?>
                <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png,.webp">
                <small>JPG, PNG atau WEBP, maksimal 2 MB</small>
            </div>
            <button class="tombol" type="submit">Simpan</button>
            <a class="tombol tombol-abu" href="agenda.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
