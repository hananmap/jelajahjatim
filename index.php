<<<<<<< HEAD
<?php
include 'includes/fungsi.php';

$info = ambil_semua("SELECT id, nama, status, catatan_status FROM destinasi WHERE status != 'buka' ORDER BY nama");
$destinasi = ambil_semua("SELECT * FROM destinasi ORDER BY id LIMIT 4");
$budaya = ambil_semua("SELECT * FROM budaya ORDER BY id LIMIT 4");

$judul_agenda = 'Agenda Mendatang';
$agenda = ambil_semua("SELECT * FROM agenda WHERE tanggal >= CURDATE() AND status != 'selesai' ORDER BY tanggal LIMIT 3");
if (count($agenda) == 0) {
    $judul_agenda = 'Agenda Terbaru';
    $agenda = ambil_semua("SELECT * FROM agenda ORDER BY tanggal DESC LIMIT 3");
}

$n_destinasi = ambil_satu("SELECT COUNT(*) AS n FROM destinasi");
$n_budaya = ambil_satu("SELECT COUNT(*) AS n FROM budaya");
$n_agenda = ambil_satu("SELECT COUNT(*) AS n FROM agenda");
$n_kota = ambil_satu("SELECT COUNT(DISTINCT kota) AS n FROM destinasi");

$judul = 'Beranda';
$tanpa_banner = true;
$lebar_penuh = true;
include 'includes/header.php';
?>

<section class="hero-besar">
    <div class="hero-lapisan"></div>
    <div class="hero-isi">
        <p class="hero-kecil">Sistem Informasi Wisata, Budaya dan Agenda Daerah</p>
        <h1>Jelajah <span>Jatim</span></h1>
        <p class="hero-deskripsi">Temukan destinasi wisata, budaya dan agenda acara di Jawa Timur dalam satu website.</p>
        <form class="form-cari" action="destinasi.php" method="get">
            <input type="text" name="q" placeholder="Cari destinasi, contoh: Bromo">
            <button class="tombol tombol-oranye" type="submit">Cari</button>
        </form>
        <div class="hero-tombol">
            <a class="tombol-putih" href="destinasi.php">Lihat Destinasi</a>
            <a class="tombol-garis" href="agenda.php">Lihat Agenda</a>
        </div>
    </div>
</section>

<div class="container">
    <div class="strip-angka">
        <div>
            <div class="angka"><?php echo $n_destinasi['n']; ?></div>
            <div class="label">Destinasi Wisata</div>
        </div>
        <div>
            <div class="angka"><?php echo $n_budaya['n']; ?></div>
            <div class="label">Budaya Daerah</div>
        </div>
        <div>
            <div class="angka"><?php echo $n_agenda['n']; ?></div>
            <div class="label">Agenda Acara</div>
        </div>
        <div>
            <div class="angka"><?php echo $n_kota['n']; ?></div>
            <div class="label">Kota dan Kabupaten</div>
        </div>
    </div>

    <?php if (count($info) > 0) { ?>
        <div class="alert alert-peringatan info-penting">
            <strong>Informasi Penting Destinasi</strong>
            <ul>
                <?php foreach ($info as $i) { ?>
                    <li>
                        <a href="destinasi_detail.php?id=<?php echo $i['id']; ?>"><?php echo e($i['nama']); ?></a>
                        (<?php echo e($i['status']); ?>)
                        <?php if ($i['catatan_status'] != '') { echo '- ' . e($i['catatan_status']); } ?>
                    </li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <h2 class="judul-bagian">Apa yang Bisa Kamu Temukan</h2>
    <div class="grid-tiga">
        <a class="menu-kartu" href="destinasi.php">
            <div class="menu-judul">Destinasi Wisata</div>
            <p>Gunung, pantai, air terjun dan taman nasional lengkap dengan harga tiket dan status buka atau tutup.</p>
        </a>
        <a class="menu-kartu" href="budaya.php">
            <div class="menu-judul">Budaya Daerah</div>
            <p>Mengenal tari, seni pertunjukan, upacara adat dan kerajinan khas Jawa Timur.</p>
        </a>
        <a class="menu-kartu" href="agenda.php">
            <div class="menu-judul">Agenda Daerah</div>
            <p>Pantau festival dan acara budaya, termasuk kabar jadwal yang diundur atau dibatalkan.</p>
        </a>
    </div>

    <div class="judul-bagian-baris">
        <h2 class="judul-bagian">Destinasi Pilihan</h2>
        <a href="destinasi.php">Lihat semua</a>
    </div>
    <div class="grid">
        <?php foreach ($destinasi as $d) { ?>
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

    <div class="judul-bagian-baris">
        <h2 class="judul-bagian">Budaya Daerah</h2>
        <a href="budaya.php">Lihat semua</a>
    </div>
    <div class="grid">
        <?php foreach ($budaya as $b) { ?>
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

    <div class="judul-bagian-baris">
        <h2 class="judul-bagian"><?php echo $judul_agenda; ?></h2>
        <a href="agenda.php">Lihat semua</a>
    </div>
    <?php if (count($agenda) == 0) { ?>
        <div class="kosong">Belum ada agenda.</div>
    <?php } ?>
    <?php foreach ($agenda as $a) { ?>
        <div class="agenda-item">
            <div class="agenda-tanggal">
                <div class="hari"><?php echo date('j', strtotime($a['tanggal'])); ?></div>
                <div class="bulan"><?php echo e(substr(tanggal_indo($a['tanggal']), strpos(tanggal_indo($a['tanggal']), ' ') + 1)); ?></div>
            </div>
            <div class="agenda-isi">
                <h3><?php echo e($a['judul']); ?> <?php echo badge_status($a['status']); ?></h3>
                <p class="lokasi"><?php echo e($a['lokasi']); ?>, <?php echo e($a['kota']); ?></p>
                <?php if ($a['catatan'] != '') { ?>
                    <p><em><?php echo e($a['catatan']); ?></em></p>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

    <h2 class="judul-bagian">Cara Membeli Tiket</h2>
    <div class="grid-tiga">
        <div class="langkah">
            <div class="nomor">1</div>
            <strong>Pilih destinasi</strong>
            <p>Cari destinasi dan cek status serta harga tiketnya.</p>
        </div>
        <div class="langkah">
            <div class="nomor">2</div>
            <strong>Login atau daftar</strong>
            <p>Pembelian tiket hanya untuk pengguna yang sudah login.</p>
        </div>
        <div class="langkah">
            <div class="nomor">3</div>
            <strong>Beli tiket</strong>
            <p>Pilih tanggal dan jumlah, lalu simpan kode tiketmu di menu Tiket Saya.</p>
        </div>
    </div>

    <?php if (!sudah_login()) { ?>
        <div class="ajakan">
            <div>
                <h2>Siap berkunjung ke Jawa Timur?</h2>
                <p>Daftar gratis untuk membeli tiket, menyimpan favorit dan menulis ulasan.</p>
            </div>
            <div class="ajakan-tombol">
                <a class="tombol-putih" href="register.php">Daftar Sekarang</a>
                <a class="tombol-garis" href="login.php">Login</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
||||||| empty tree
=======
<?php
include 'includes/fungsi.php';

$info = ambil_semua("SELECT id, nama, status, catatan_status FROM destinasi WHERE status != 'buka' ORDER BY nama");
$destinasi = ambil_semua("SELECT * FROM destinasi ORDER BY id LIMIT 4");
$budaya = ambil_semua("SELECT * FROM budaya ORDER BY id LIMIT 4");
$agenda = ambil_semua("SELECT * FROM agenda WHERE tanggal >= CURDATE() AND status != 'selesai' ORDER BY tanggal LIMIT 3");

$judul = 'Beranda';
include 'includes/header.php';
?>

<section class="hero">
    <h1>Jelajahi Jawa Timur</h1>
    <p>Temukan destinasi wisata, budaya daerah dan agenda acara di Jawa Timur dalam satu website.</p>
    <form class="form-cari" action="destinasi.php" method="get">
        <input type="text" name="q" placeholder="Cari destinasi, contoh: Bromo">
        <button class="tombol tombol-oranye" type="submit">Cari</button>
    </form>
</section>

<?php if (count($info) > 0) { ?>
    <div class="alert alert-peringatan info-penting">
        <strong>Informasi Penting Destinasi</strong>
        <ul>
            <?php foreach ($info as $i) { ?>
                <li>
                    <a href="destinasi_detail.php?id=<?php echo $i['id']; ?>"><?php echo e($i['nama']); ?></a>
                    (<?php echo e($i['status']); ?>)
                    <?php if ($i['catatan_status'] != '') { echo '- ' . e($i['catatan_status']); } ?>
                </li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<?php if (!sudah_login()) { ?>
    <div class="alert alert-info">
        Kamu belum login. <a href="login.php">Login</a> atau <a href="register.php">daftar</a> untuk membeli tiket masuk, menyimpan favorit dan menulis ulasan.
    </div>
<?php } ?>

<div class="judul-bagian-baris">
    <h2 class="judul-bagian">Destinasi Wisata</h2>
    <a href="destinasi.php">Lihat semua</a>
</div>
<div class="grid">
    <?php foreach ($destinasi as $d) { ?>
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

<div class="judul-bagian-baris">
    <h2 class="judul-bagian">Budaya Daerah</h2>
    <a href="budaya.php">Lihat semua</a>
</div>
<div class="grid">
    <?php foreach ($budaya as $b) { ?>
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

<div class="judul-bagian-baris">
    <h2 class="judul-bagian">Agenda Mendatang</h2>
    <a href="agenda.php">Lihat semua</a>
</div>
<?php if (count($agenda) == 0) { ?>
    <div class="kosong">Belum ada agenda mendatang.</div>
<?php } ?>
<?php foreach ($agenda as $a) { ?>
    <div class="agenda-item">
        <div class="agenda-tanggal">
            <div class="hari"><?php echo date('j', strtotime($a['tanggal'])); ?></div>
            <div class="bulan"><?php echo e(substr(tanggal_indo($a['tanggal']), strpos(tanggal_indo($a['tanggal']), ' ') + 1)); ?></div>
        </div>
        <div class="agenda-isi">
            <h3><?php echo e($a['judul']); ?> <?php echo badge_status($a['status']); ?></h3>
            <p class="lokasi"><?php echo e($a['lokasi']); ?>, <?php echo e($a['kota']); ?></p>
            <?php if ($a['catatan'] != '') { ?>
                <p><em><?php echo e($a['catatan']); ?></em></p>
            <?php } ?>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
