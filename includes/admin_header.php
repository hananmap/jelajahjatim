<<<<<<< HEAD
<?php include_once __DIR__ . '/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul); ?> - Admin Jelajah Jatim</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="halaman-admin">
<header class="navbar navbar-admin">
    <div class="container nav-isi">
        <a class="logo" href="index.php">Admin<span>Jatim</span></a>
        <button class="menu-toggle" id="menuToggle" type="button">Menu</button>
        <nav id="menuNav">
            <a class="<?php echo menu_aktif('index.php'); ?>" href="index.php">Dashboard</a>
            <a class="<?php echo menu_aktif('destinasi.php'); ?>" href="destinasi.php">Destinasi</a>
            <a class="<?php echo menu_aktif('budaya.php'); ?>" href="budaya.php">Budaya</a>
            <a class="<?php echo menu_aktif('agenda.php'); ?>" href="agenda.php">Agenda</a>
            <a class="<?php echo menu_aktif('tiket.php'); ?>" href="tiket.php">Tiket</a>
            <a class="<?php echo menu_aktif('user.php'); ?>" href="user.php">Pengguna</a>
            <a href="../index.php">Lihat Website</a>
            <a href="../logout.php" class="tombol-nav">Logout</a>
        </nav>
    </div>
</header>
<section class="banner">
    <div class="container">
        <h1><?php echo e($judul); ?></h1>
    </div>
</section>
<main class="container konten">
<?php tampil_pesan(); ?>
||||||| empty tree
=======
<?php include_once __DIR__ . '/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul); ?> - Admin Jelajah Jatim</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="halaman-admin">
<header class="navbar navbar-admin">
    <div class="container nav-isi">
        <a class="logo" href="index.php">Admin<span>Jatim</span></a>
        <button class="menu-toggle" id="menuToggle" type="button">Menu</button>
        <nav id="menuNav">
            <a class="<?php echo menu_aktif('index.php'); ?>" href="index.php">Dashboard</a>
            <a class="<?php echo menu_aktif('destinasi.php'); ?>" href="destinasi.php">Destinasi</a>
            <a class="<?php echo menu_aktif('budaya.php'); ?>" href="budaya.php">Budaya</a>
            <a class="<?php echo menu_aktif('agenda.php'); ?>" href="agenda.php">Agenda</a>
            <a class="<?php echo menu_aktif('tiket.php'); ?>" href="tiket.php">Tiket</a>
            <a class="<?php echo menu_aktif('user.php'); ?>" href="user.php">Pengguna</a>
            <a href="../index.php">Lihat Website</a>
            <a href="../logout.php" class="tombol-nav">Logout</a>
        </nav>
    </div>
</header>
<main class="container konten">
<?php tampil_pesan(); ?>
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
