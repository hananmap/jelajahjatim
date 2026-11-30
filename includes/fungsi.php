<<<<<<< HEAD
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/../koneksi.php';

function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function ambil_semua($sql, $tipe = '', $param = array()) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = array();
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $data[] = $baris;
    }
    mysqli_stmt_close($stmt);
    return $data;
}

function ambil_satu($sql, $tipe = '', $param = array()) {
    $data = ambil_semua($sql, $tipe, $param);
    if (count($data) > 0) {
        return $data[0];
    }
    return null;
}

function jalankan($sql, $tipe = '', $param = array()) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function sudah_login() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function set_pesan($teks, $jenis = 'sukses') {
    $_SESSION['pesan'] = array($teks, $jenis);
}

function tampil_pesan() {
    if (isset($_SESSION['pesan'])) {
        echo '<div class="alert alert-' . e($_SESSION['pesan'][1]) . '">' . e($_SESSION['pesan'][0]) . '</div>';
        unset($_SESSION['pesan']);
    }
}

function wajib_login() {
    if (!sudah_login()) {
        set_pesan('Silakan login terlebih dahulu untuk memakai fitur ini.', 'info');
        header('Location: login.php');
        exit;
    }
}

function wajib_user() {
    wajib_login();
    if (is_admin()) {
        set_pesan('Fitur ini hanya untuk akun pengguna biasa.', 'error');
        header('Location: index.php');
        exit;
    }
}

function wajib_admin() {
    if (!is_admin()) {
        if (sudah_login()) {
            set_pesan('Halaman ini hanya untuk admin.', 'error');
            header('Location: ../index.php');
        } else {
            set_pesan('Silakan login sebagai admin.', 'info');
            header('Location: ../login.php');
        }
        exit;
    }
}

function rupiah($angka) {
    if ((int)$angka == 0) {
        return 'Gratis';
    }
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function tanggal_indo($tanggal) {
    $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $waktu = strtotime($tanggal);
    return date('j', $waktu) . ' ' . $bulan[(int)date('n', $waktu)] . ' ' . date('Y', $waktu);
}

function harga_untuk($d, $tanggal) {
    if ($d['harga_libur'] > 0 && $tanggal != '' && date('N', strtotime($tanggal)) >= 6) {
        return (int)$d['harga_libur'];
    }
    return (int)$d['harga_tiket'];
}

function badge_status($status) {
    $label = array(
        'buka' => 'Buka',
        'ditutup' => 'Ditutup',
        'perbaikan' => 'Perbaikan',
        'terjadwal' => 'Terjadwal',
        'diundur' => 'Diundur',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
        'berhasil' => 'Berhasil'
    );
    $nama = isset($label[$status]) ? $label[$status] : $status;
    return '<span class="badge badge-' . e($status) . '">' . e($nama) . '</span>';
}

function bintang($angka) {
    $angka = (int)round($angka);
    return str_repeat('★', $angka) . str_repeat('☆', 5 - $angka);
}

function gambar_html($file, $nama, $base = '') {
    if ($file != '' && file_exists(__DIR__ . '/../uploads/' . $file)) {
        return '<img src="' . $base . 'uploads/' . e($file) . '" alt="' . e($nama) . '">';
    }
    $warna = strlen($nama) % 5;
    return '<div class="gambar-kosong warna-' . $warna . '">' . e(mb_substr($nama, 0, 1)) . '</div>';
}

function upload_gambar($field, $lama = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] != 0) {
        return $lama;
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $boleh = array('jpg', 'jpeg', 'png', 'webp');
    if (!in_array($ext, $boleh) || $_FILES[$field]['size'] > 2 * 1024 * 1024) {
        return $lama;
    }
    $nama = time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../uploads/' . $nama)) {
        hapus_gambar($lama);
        return $nama;
    }
    return $lama;
}

function hapus_gambar($file) {
    if ($file != '' && file_exists(__DIR__ . '/../uploads/' . $file)) {
        unlink(__DIR__ . '/../uploads/' . $file);
    }
}

function menu_aktif($file) {
    return basename($_SERVER['PHP_SELF']) == $file ? 'aktif' : '';
}
?>
||||||| empty tree
=======
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/../koneksi.php';

function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

function ambil_semua($sql, $tipe = '', $param = array()) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = array();
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $data[] = $baris;
    }
    mysqli_stmt_close($stmt);
    return $data;
}

function ambil_satu($sql, $tipe = '', $param = array()) {
    $data = ambil_semua($sql, $tipe, $param);
    if (count($data) > 0) {
        return $data[0];
    }
    return null;
}

function jalankan($sql, $tipe = '', $param = array()) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($tipe != '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function sudah_login() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function set_pesan($teks, $jenis = 'sukses') {
    $_SESSION['pesan'] = array($teks, $jenis);
}

function tampil_pesan() {
    if (isset($_SESSION['pesan'])) {
        echo '<div class="alert alert-' . e($_SESSION['pesan'][1]) . '">' . e($_SESSION['pesan'][0]) . '</div>';
        unset($_SESSION['pesan']);
    }
}

function wajib_login() {
    if (!sudah_login()) {
        set_pesan('Silakan login terlebih dahulu untuk memakai fitur ini.', 'info');
        header('Location: login.php');
        exit;
    }
}

function wajib_user() {
    wajib_login();
    if (is_admin()) {
        set_pesan('Fitur ini hanya untuk akun pengguna biasa.', 'error');
        header('Location: index.php');
        exit;
    }
}

function wajib_admin() {
    if (!is_admin()) {
        if (sudah_login()) {
            set_pesan('Halaman ini hanya untuk admin.', 'error');
            header('Location: ../index.php');
        } else {
            set_pesan('Silakan login sebagai admin.', 'info');
            header('Location: ../login.php');
        }
        exit;
    }
}

function rupiah($angka) {
    if ((int)$angka == 0) {
        return 'Gratis';
    }
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function tanggal_indo($tanggal) {
    $bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
    $waktu = strtotime($tanggal);
    return date('j', $waktu) . ' ' . $bulan[(int)date('n', $waktu)] . ' ' . date('Y', $waktu);
}

function badge_status($status) {
    $label = array(
        'buka' => 'Buka',
        'ditutup' => 'Ditutup',
        'perbaikan' => 'Perbaikan',
        'terjadwal' => 'Terjadwal',
        'diundur' => 'Diundur',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
        'berhasil' => 'Berhasil'
    );
    $nama = isset($label[$status]) ? $label[$status] : $status;
    return '<span class="badge badge-' . e($status) . '">' . e($nama) . '</span>';
}

function bintang($angka) {
    $angka = (int)round($angka);
    return str_repeat('★', $angka) . str_repeat('☆', 5 - $angka);
}

function gambar_html($file, $nama, $base = '') {
    if ($file != '' && file_exists(__DIR__ . '/../uploads/' . $file)) {
        return '<img src="' . $base . 'uploads/' . e($file) . '" alt="' . e($nama) . '">';
    }
    $warna = strlen($nama) % 5;
    return '<div class="gambar-kosong warna-' . $warna . '">' . e(mb_substr($nama, 0, 1)) . '</div>';
}

function upload_gambar($field, $lama = '') {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] != 0) {
        return $lama;
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $boleh = array('jpg', 'jpeg', 'png', 'webp');
    if (!in_array($ext, $boleh) || $_FILES[$field]['size'] > 2 * 1024 * 1024) {
        return $lama;
    }
    $nama = time() . '_' . rand(100, 999) . '.' . $ext;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../uploads/' . $nama)) {
        hapus_gambar($lama);
        return $nama;
    }
    return $lama;
}

function hapus_gambar($file) {
    if ($file != '' && file_exists(__DIR__ . '/../uploads/' . $file)) {
        unlink(__DIR__ . '/../uploads/' . $file);
    }
}

function menu_aktif($file) {
    return basename($_SERVER['PHP_SELF']) == $file ? 'aktif' : '';
}
?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
