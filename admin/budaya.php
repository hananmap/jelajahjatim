<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_kategori = array('Tari', 'Seni Pertunjukan', 'Tradisi', 'Upacara Adat', 'Kerajinan', 'Kuliner', 'Lainnya');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama']);
        $kategori = $_POST['kategori'];
        $asal = trim($_POST['asal_daerah']);
        $deskripsi = trim($_POST['deskripsi']);

        if ($nama == '' || $asal == '' || $deskripsi == '') {
            set_pesan('Data belum lengkap.', 'error');
            header('Location: budaya.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM budaya WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE budaya SET nama = ?, kategori = ?, asal_daerah = ?, deskripsi = ?, gambar = ? WHERE id = ?", 'sssssi', array($nama, $kategori, $asal, $deskripsi, $gambar, $id));
            set_pesan('Data budaya berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO budaya (nama, kategori, asal_daerah, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)", 'sssss', array($nama, $kategori, $asal, $deskripsi, $gambar));
            set_pesan('Data budaya baru berhasil ditambahkan.');
        }
        header('Location: budaya.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM budaya WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM budaya WHERE id = ?", 'i', array($id));
            set_pesan('Data budaya berhasil dihapus.');
        }
        header('Location: budaya.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'nama' => '', 'kategori' => 'Tari', 'asal_daerah' => '', 'deskripsi' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM budaya WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Data budaya tidak ditemukan.', 'error');
        header('Location: budaya.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM budaya ORDER BY nama");
}

$judul = 'Kelola Budaya';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <span></span>
        <a class="tombol tombol-oranye" href="budaya.php?aksi=tambah">+ Tambah Budaya</a>
    </div>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Asal Daerah</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $b) { ?>
                <tr>
                    <td><?php echo e($b['nama']); ?></td>
                    <td><?php echo e($b['kategori']); ?></td>
                    <td><?php echo e($b['asal_daerah']); ?></td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="budaya.php?aksi=edit&id=<?php echo $b['id']; ?>">Edit</a>
                            <form method="post" action="budaya.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus data budaya ini?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Budaya' : 'Tambah Budaya'; ?></h2>
        <form method="post" action="budaya.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="nama">Nama Budaya</label>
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
                <label for="asal_daerah">Asal Daerah</label>
                <input type="text" name="asal_daerah" id="asal_daerah" value="<?php echo e($data['asal_daerah']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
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
            <a class="tombol tombol-abu" href="budaya.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

$daftar_kategori = array('Tari', 'Seni Pertunjukan', 'Tradisi', 'Upacara Adat', 'Kerajinan', 'Kuliner', 'Lainnya');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi_post = $_POST['aksi'];

    if ($aksi_post == 'simpan') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama']);
        $kategori = $_POST['kategori'];
        $asal = trim($_POST['asal_daerah']);
        $deskripsi = trim($_POST['deskripsi']);

        if ($nama == '' || $asal == '' || $deskripsi == '') {
            set_pesan('Data belum lengkap.', 'error');
            header('Location: budaya.php?aksi=' . ($id > 0 ? 'edit&id=' . $id : 'tambah'));
            exit;
        }

        if ($id > 0) {
            $lama = ambil_satu("SELECT gambar FROM budaya WHERE id = ?", 'i', array($id));
            $gambar = upload_gambar('gambar', $lama ? $lama['gambar'] : '');
            jalankan("UPDATE budaya SET nama = ?, kategori = ?, asal_daerah = ?, deskripsi = ?, gambar = ? WHERE id = ?", 'sssssi', array($nama, $kategori, $asal, $deskripsi, $gambar, $id));
            set_pesan('Data budaya berhasil diperbarui.');
        } else {
            $gambar = upload_gambar('gambar', '');
            jalankan("INSERT INTO budaya (nama, kategori, asal_daerah, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)", 'sssss', array($nama, $kategori, $asal, $deskripsi, $gambar));
            set_pesan('Data budaya baru berhasil ditambahkan.');
        }
        header('Location: budaya.php');
        exit;
    }

    if ($aksi_post == 'hapus') {
        $id = (int)$_POST['id'];
        $lama = ambil_satu("SELECT gambar FROM budaya WHERE id = ?", 'i', array($id));
        if ($lama) {
            hapus_gambar($lama['gambar']);
            jalankan("DELETE FROM budaya WHERE id = ?", 'i', array($id));
            set_pesan('Data budaya berhasil dihapus.');
        }
        header('Location: budaya.php');
        exit;
    }
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'list';
$data = array('id' => 0, 'nama' => '', 'kategori' => 'Tari', 'asal_daerah' => '', 'deskripsi' => '', 'gambar' => '');

if ($aksi == 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $cari = ambil_satu("SELECT * FROM budaya WHERE id = ?", 'i', array($id));
    if (!$cari) {
        set_pesan('Data budaya tidak ditemukan.', 'error');
        header('Location: budaya.php');
        exit;
    }
    $data = $cari;
}

$daftar = array();
if ($aksi == 'list') {
    $daftar = ambil_semua("SELECT * FROM budaya ORDER BY nama");
}

$judul = 'Kelola Budaya';
include '../includes/admin_header.php';
?>

<?php if ($aksi == 'list') { ?>
    <div class="atas-tabel">
        <h1>Kelola Budaya</h1>
        <a class="tombol tombol-oranye" href="budaya.php?aksi=tambah">+ Tambah Budaya</a>
    </div>

    <div class="tabel-scroll">
        <table class="tabel">
            <tr>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Asal Daerah</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($daftar as $b) { ?>
                <tr>
                    <td><?php echo e($b['nama']); ?></td>
                    <td><?php echo e($b['kategori']); ?></td>
                    <td><?php echo e($b['asal_daerah']); ?></td>
                    <td>
                        <div class="aksi">
                            <a class="tombol tombol-kecil tombol-oranye" href="budaya.php?aksi=edit&id=<?php echo $b['id']; ?>">Edit</a>
                            <form method="post" action="budaya.php">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?php echo $b['id']; ?>">
                                <button class="tombol tombol-kecil tombol-merah" type="submit" data-konfirmasi="Hapus data budaya ini?">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php } else { ?>
    <div class="form-kotak form-lebar">
        <h2><?php echo $data['id'] > 0 ? 'Edit Budaya' : 'Tambah Budaya'; ?></h2>
        <form method="post" action="budaya.php" enctype="multipart/form-data">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <div class="form-grup">
                <label for="nama">Nama Budaya</label>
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
                <label for="asal_daerah">Asal Daerah</label>
                <input type="text" name="asal_daerah" id="asal_daerah" value="<?php echo e($data['asal_daerah']); ?>" required>
            </div>
            <div class="form-grup">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?php echo e($data['deskripsi']); ?></textarea>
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
            <a class="tombol tombol-abu" href="budaya.php">Batal</a>
        </form>
    </div>
<?php } ?>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
