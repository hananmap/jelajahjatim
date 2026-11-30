<<<<<<< HEAD
<?php include_once __DIR__ . '/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul); ?> - Jelajah Jatim</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-isi">
        <a class="logo" href="index.php">Jelajah<span>Jatim</span></a>
        <button class="menu-toggle" id="menuToggle" type="button">Menu</button>
        <nav id="menuNav">
            <a class="<?php echo menu_aktif('index.php'); ?>" href="index.php">Beranda</a>
            <a class="<?php echo menu_aktif('destinasi.php'); ?>" href="destinasi.php">Destinasi</a>
            <a class="<?php echo menu_aktif('budaya.php'); ?>" href="budaya.php">Budaya</a>
            <a class="<?php echo menu_aktif('agenda.php'); ?>" href="agenda.php">Agenda</a>
            <?php if (is_admin()) { ?>
                <a href="admin/index.php">Panel Admin</a>
                <a href="logout.php" class="tombol-nav">Logout</a>
            <?php } elseif (sudah_login()) { ?>
                <a class="<?php echo menu_aktif('favorit.php'); ?>" href="favorit.php">Favorit</a>
                <a class="<?php echo menu_aktif('tiket_saya.php'); ?>" href="tiket_saya.php">Tiket Saya</a>
                <a class="<?php echo menu_aktif('profil.php'); ?>" href="profil.php">Profil</a>
                <a href="logout.php" class="tombol-nav">Logout</a>
            <?php } else { ?>
                <a class="<?php echo menu_aktif('login.php'); ?>" href="login.php">Login</a>
                <a href="register.php" class="tombol-nav">Daftar</a>
            <?php } ?>
        </nav>
    </div>
</header>
<?php if (!isset($tanpa_banner)) { ?>
<section class="banner">
    <div class="container">
        <h1><?php echo e($judul); ?></h1>
        <?php if (isset($subjudul) && $subjudul != '') { ?><p><?php echo e($subjudul); ?></p><?php } ?>
    </div>
</section>
<?php } ?>
<main class="<?php echo isset($lebar_penuh) ? 'konten-penuh' : 'container konten'; ?>">
<?php if (isset($lebar_penuh)) { echo '<div class="container pesan-atas">'; tampil_pesan(); echo '</div>'; } else { tampil_pesan(); } ?>
||||||| empty tree
=======
<?php include_once __DIR__ . '/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul); ?> - Jelajah Jatim</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-isi">
        <a class="logo" href="index.php">Jelajah<span>Jatim</span></a>
        <button class="menu-toggle" id="menuToggle" type="button">Menu</button>
        <nav id="menuNav">
            <a class="<?php echo menu_aktif('index.php'); ?>" href="index.php">Beranda</a>
            <a class="<?php echo menu_aktif('destinasi.php'); ?>" href="destinasi.php">Destinasi</a>
            <a class="<?php echo menu_aktif('budaya.php'); ?>" href="budaya.php">Budaya</a>
            <a class="<?php echo menu_aktif('agenda.php'); ?>" href="agenda.php">Agenda</a>
            <?php if (is_admin()) { ?>
                <a href="admin/index.php">Panel Admin</a>
                <a href="logout.php" class="tombol-nav">Logout</a>
            <?php } elseif (sudah_login()) { ?>
                <a class="<?php echo menu_aktif('favorit.php'); ?>" href="favorit.php">Favorit</a>
                <a class="<?php echo menu_aktif('tiket_saya.php'); ?>" href="tiket_saya.php">Tiket Saya</a>
                <a class="<?php echo menu_aktif('profil.php'); ?>" href="profil.php">Profil</a>
                <a href="logout.php" class="tombol-nav">Logout</a>
            <?php } else { ?>
                <a class="<?php echo menu_aktif('login.php'); ?>" href="login.php">Login</a>
                <a href="register.php" class="tombol-nav">Daftar</a>
            <?php } ?>
        </nav>
    </div>
</header>
<main class="container konten">
<?php tampil_pesan(); ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
