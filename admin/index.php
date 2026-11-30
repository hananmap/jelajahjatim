<<<<<<< HEAD
<?php
include '../includes/fungsi.php';
wajib_admin();

$jml_destinasi = ambil_satu("SELECT COUNT(*) AS n FROM destinasi");
$jml_budaya = ambil_satu("SELECT COUNT(*) AS n FROM budaya");
$jml_agenda = ambil_satu("SELECT COUNT(*) AS n FROM agenda");
$jml_user = ambil_satu("SELECT COUNT(*) AS n FROM users WHERE role = 'user'");
$jml_tiket = ambil_satu("SELECT COALESCE(SUM(jumlah), 0) AS n, COALESCE(SUM(total), 0) AS pendapatan FROM tiket WHERE status = 'berhasil'");

$bermasalah = ambil_semua("SELECT id, nama, status, catatan_status FROM destinasi WHERE status != 'buka' ORDER BY nama");
$agenda_berubah = ambil_semua("SELECT id, judul, tanggal, status, catatan FROM agenda WHERE status IN ('diundur', 'dibatalkan') ORDER BY tanggal");

$grafik = ambil_semua("SELECT d.nama, COALESCE(SUM(t.jumlah), 0) AS total FROM destinasi d LEFT JOIN tiket t ON t.destinasi_id = d.id AND t.status = 'berhasil' GROUP BY d.id, d.nama ORDER BY d.nama");
$nama_grafik = array();
$data_grafik = array();
foreach ($grafik as $g) {
    $nama_grafik[] = $g['nama'];
    $data_grafik[] = (int)$g['total'];
}

$judul = 'Dashboard Admin';
include '../includes/admin_header.php';
?>

<p>Halo, <?php echo e($_SESSION['nama']); ?>. Kelola informasi destinasi, budaya dan agenda dari sini.</p>

<div class="statistik">
    <div class="kotak">
        <div class="angka"><?php echo $jml_destinasi['n']; ?></div>
        <div class="label">Destinasi</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_budaya['n']; ?></div>
        <div class="label">Budaya</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_agenda['n']; ?></div>
        <div class="label">Agenda</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_user['n']; ?></div>
        <div class="label">Pengguna</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_tiket['n']; ?></div>
        <div class="label">Tiket terjual</div>
    </div>
    <div class="kotak">
        <div class="angka" style="font-size:20px;"><?php echo rupiah($jml_tiket['pendapatan']); ?></div>
        <div class="label">Total penjualan</div>
    </div>
</div>

<div class="panel">
    <h3>Tiket Terjual per Destinasi</h3>
    <div id="grafikTiket" style="min-height:320px;"></div>
</div>

<div class="detail" style="grid-template-columns:1fr 1fr;">
    <div class="panel">
        <h3>Destinasi Tidak Normal</h3>
        <?php if (count($bermasalah) == 0) { ?>
            <p>Semua destinasi sedang buka.</p>
        <?php } ?>
        <?php foreach ($bermasalah as $b) { ?>
            <p>
                <a href="destinasi.php?aksi=edit&id=<?php echo $b['id']; ?>"><strong><?php echo e($b['nama']); ?></strong></a>
                <?php echo badge_status($b['status']); ?><br>
                <small><?php echo e($b['catatan_status']); ?></small>
            </p>
        <?php } ?>
        <a class="tombol tombol-kecil" href="destinasi.php">Kelola Status Destinasi</a>
    </div>
    <div class="panel">
        <h3>Agenda Diundur / Dibatalkan</h3>
        <?php if (count($agenda_berubah) == 0) { ?>
            <p>Tidak ada perubahan jadwal agenda.</p>
        <?php } ?>
        <?php foreach ($agenda_berubah as $a) { ?>
            <p>
                <a href="agenda.php?aksi=edit&id=<?php echo $a['id']; ?>"><strong><?php echo e($a['judul']); ?></strong></a>
                <?php echo badge_status($a['status']); ?><br>
                <small><?php echo tanggal_indo($a['tanggal']); ?> - <?php echo e($a['catatan']); ?></small>
            </p>
        <?php } ?>
        <a class="tombol tombol-kecil" href="agenda.php">Kelola Agenda</a>
    </div>
</div>

<script src="https://code.highcharts.com/11.4.8/highcharts.js"></script>
<script>
    if (typeof Highcharts !== 'undefined') {
        Highcharts.chart('grafikTiket', {
            chart: { type: 'column' },
            title: { text: null },
            xAxis: { categories: <?php echo json_encode($nama_grafik); ?> },
            yAxis: { title: { text: 'Jumlah tiket' }, allowDecimals: false },
            legend: { enabled: false },
            credits: { enabled: false },
            series: [{ name: 'Tiket terjual', color: '#1f6f5c', data: <?php echo json_encode($data_grafik); ?> }]
        });
    } else {
        document.getElementById('grafikTiket').innerText = 'Grafik tidak dapat dimuat (butuh koneksi internet).';
    }
</script>

<?php include '../includes/admin_footer.php'; ?>
||||||| empty tree
=======
<?php
include '../includes/fungsi.php';
wajib_admin();

$jml_destinasi = ambil_satu("SELECT COUNT(*) AS n FROM destinasi");
$jml_budaya = ambil_satu("SELECT COUNT(*) AS n FROM budaya");
$jml_agenda = ambil_satu("SELECT COUNT(*) AS n FROM agenda");
$jml_user = ambil_satu("SELECT COUNT(*) AS n FROM users WHERE role = 'user'");
$jml_tiket = ambil_satu("SELECT COALESCE(SUM(jumlah), 0) AS n, COALESCE(SUM(total), 0) AS pendapatan FROM tiket WHERE status = 'berhasil'");

$bermasalah = ambil_semua("SELECT id, nama, status, catatan_status FROM destinasi WHERE status != 'buka' ORDER BY nama");
$agenda_berubah = ambil_semua("SELECT id, judul, tanggal, status, catatan FROM agenda WHERE status IN ('diundur', 'dibatalkan') ORDER BY tanggal");

$grafik = ambil_semua("SELECT d.nama, COALESCE(SUM(t.jumlah), 0) AS total FROM destinasi d LEFT JOIN tiket t ON t.destinasi_id = d.id AND t.status = 'berhasil' GROUP BY d.id, d.nama ORDER BY d.nama");
$nama_grafik = array();
$data_grafik = array();
foreach ($grafik as $g) {
    $nama_grafik[] = $g['nama'];
    $data_grafik[] = (int)$g['total'];
}

$judul = 'Dashboard';
include '../includes/admin_header.php';
?>

<h1>Dashboard Admin</h1>
<p>Halo, <?php echo e($_SESSION['nama']); ?>. Kelola informasi destinasi, budaya dan agenda dari sini.</p>

<div class="statistik">
    <div class="kotak">
        <div class="angka"><?php echo $jml_destinasi['n']; ?></div>
        <div class="label">Destinasi</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_budaya['n']; ?></div>
        <div class="label">Budaya</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_agenda['n']; ?></div>
        <div class="label">Agenda</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_user['n']; ?></div>
        <div class="label">Pengguna</div>
    </div>
    <div class="kotak">
        <div class="angka"><?php echo $jml_tiket['n']; ?></div>
        <div class="label">Tiket terjual</div>
    </div>
    <div class="kotak">
        <div class="angka" style="font-size:20px;"><?php echo rupiah($jml_tiket['pendapatan']); ?></div>
        <div class="label">Total penjualan</div>
    </div>
</div>

<div class="panel">
    <h3>Tiket Terjual per Destinasi</h3>
    <div id="grafikTiket" style="min-height:320px;"></div>
</div>

<div class="detail" style="grid-template-columns:1fr 1fr;">
    <div class="panel">
        <h3>Destinasi Tidak Normal</h3>
        <?php if (count($bermasalah) == 0) { ?>
            <p>Semua destinasi sedang buka.</p>
        <?php } ?>
        <?php foreach ($bermasalah as $b) { ?>
            <p>
                <a href="destinasi.php?aksi=edit&id=<?php echo $b['id']; ?>"><strong><?php echo e($b['nama']); ?></strong></a>
                <?php echo badge_status($b['status']); ?><br>
                <small><?php echo e($b['catatan_status']); ?></small>
            </p>
        <?php } ?>
        <a class="tombol tombol-kecil" href="destinasi.php">Kelola Status Destinasi</a>
    </div>
    <div class="panel">
        <h3>Agenda Diundur / Dibatalkan</h3>
        <?php if (count($agenda_berubah) == 0) { ?>
            <p>Tidak ada perubahan jadwal agenda.</p>
        <?php } ?>
        <?php foreach ($agenda_berubah as $a) { ?>
            <p>
                <a href="agenda.php?aksi=edit&id=<?php echo $a['id']; ?>"><strong><?php echo e($a['judul']); ?></strong></a>
                <?php echo badge_status($a['status']); ?><br>
                <small><?php echo tanggal_indo($a['tanggal']); ?> - <?php echo e($a['catatan']); ?></small>
            </p>
        <?php } ?>
        <a class="tombol tombol-kecil" href="agenda.php">Kelola Agenda</a>
    </div>
</div>

<script src="https://code.highcharts.com/11.4.8/highcharts.js"></script>
<script>
    if (typeof Highcharts !== 'undefined') {
        Highcharts.chart('grafikTiket', {
            chart: { type: 'column' },
            title: { text: null },
            xAxis: { categories: <?php echo json_encode($nama_grafik); ?> },
            yAxis: { title: { text: 'Jumlah tiket' }, allowDecimals: false },
            legend: { enabled: false },
            credits: { enabled: false },
            series: [{ name: 'Tiket terjual', color: '#1f6f5c', data: <?php echo json_encode($data_grafik); ?> }]
        });
    } else {
        document.getElementById('grafikTiket').innerText = 'Grafik tidak dapat dimuat (butuh koneksi internet).';
    }
</script>

<?php include '../includes/admin_footer.php'; ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
