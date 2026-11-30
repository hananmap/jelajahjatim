<<<<<<< HEAD
CREATE DATABASE IF NOT EXISTS jelajah_jatim CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE jelajah_jatim;

DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS favorit;
DROP TABLE IF EXISTS tiket;
DROP TABLE IF EXISTS agenda;
DROP TABLE IF EXISTS budaya;
DROP TABLE IF EXISTS destinasi;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE destinasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kota VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga_tiket INT NOT NULL DEFAULT 0,
    harga_libur INT NOT NULL DEFAULT 0,
    status ENUM('buka','ditutup','perbaikan') NOT NULL DEFAULT 'buka',
    catatan_status VARCHAR(255) DEFAULT '',
    sumber VARCHAR(255) DEFAULT '',
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE budaya (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    asal_daerah VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kota VARCHAR(100) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('terjadwal','diundur','dibatalkan','selesai') NOT NULL DEFAULT 'terjadwal',
    catatan VARCHAR(255) DEFAULT '',
    sumber VARCHAR(255) DEFAULT '',
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tiket (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    jumlah INT NOT NULL,
    total INT NOT NULL,
    status ENUM('berhasil','dibatalkan') NOT NULL DEFAULT 'berhasil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favorit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    UNIQUE KEY unik_favorit (user_id, destinasi_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    rating TINYINT NOT NULL,
    komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (nama, username, email, password, role) VALUES
('Administrator', 'admin', 'admin@jelajahjatim.test', '$2y$10$TZt7qAtlEtGRdJ4MRm1c6enmDEcG08KT301fg2jypM8lJcxplRok.', 'admin'),
('Pengguna Demo', 'user', 'user@jelajahjatim.test', '$2y$10$DH8PlPkBCxfv2M8acc2Ih.eB1n11Cbr3QM0moxTVXWQZ1n5OZgHLG', 'user');

INSERT INTO destinasi (nama, kategori, kota, deskripsi, harga_tiket, harga_libur, status, catatan_status, sumber) VALUES
('Gunung Bromo', 'Gunung', 'Probolinggo, Pasuruan, Malang, Lumajang', 'Gunung api aktif di kawasan Taman Nasional Bromo Tengger Semeru (TNBTS) yang wilayahnya mencakup Probolinggo, Pasuruan, Malang dan Lumajang. Pengunjung biasa menikmati matahari terbit dari titik pandang Penanjakan, lautan pasir, dan kawah Bromo. Kawasan ini juga menjadi tempat tinggal Suku Tengger.\n\nKawasan Bromo sempat ditutup akibat kebakaran hutan dan lahan, lalu dibuka kembali pada 20 Agustus 2026.', 54000, 79000, 'buka', 'Kuota kunjungan 2.752 orang per hari dan tiket dipesan lewat kanal resmi TNBTS (informasi Agustus 2026). Cek kembali sebelum berangkat.', 'Tarif wisatawan nusantara berlaku 30 Oktober 2024 (pengumuman Balai Besar TNBTS, RCTI+). Status pembukaan: Investortrust, 23 Agustus 2026.'),
('Kawah Ijen', 'Gunung', 'Banyuwangi dan Bondowoso', 'Kompleks gunung api di perbatasan Banyuwangi dan Bondowoso dengan danau kawah berwarna toska. Ijen dikenal lewat fenomena api biru (blue fire) yang terlihat pada dini hari serta aktivitas para penambang belerang tradisional. Kawasan wisatanya dikelola sebagai Taman Wisata Alam (TWA) Kawah Ijen.', 20000, 30000, 'buka', '', 'Tarif wisatawan nusantara berlaku 30 Oktober 2024 (Detik Jatim, 28 Oktober 2024).'),
('Air Terjun Tumpak Sewu', 'Air Terjun', 'Lumajang', 'Air terjun tirai dengan banyak aliran air yang jatuh dari tebing melengkung. Lokasinya berada di Desa Sidomulyo, Kecamatan Pronojiwo, Kabupaten Lumajang, dan berbatasan dengan Desa Ampelgading, Kabupaten Malang. Kondisi jalur turun bisa licin, jadi gunakan alas kaki yang sesuai.', 20000, 0, 'buka', '', 'Tarif Rp20.000 ditetapkan 17 Maret 2025 (Metro TV, 4 Desember 2025).'),
('Pantai Papuma', 'Pantai', 'Jember', 'Pantai berpasir putih di Kabupaten Jember dengan tebing dan batu karang di tepinya. Nama Papuma adalah singkatan dari Pasir Putih Malikan. Sejak 2 Januari 2026, tiket Pantai Papuma dan Pantai Watu Ulo digabung menjadi satu tiket terpadu dengan satu pintu masuk.', 12500, 0, 'buka', '', 'Tiket terpadu Papuma dan Watu Ulo berlaku 2 Januari 2026 (Times Indonesia).'),
('Taman Nasional Baluran', 'Taman Nasional', 'Situbondo', 'Taman nasional di Kecamatan Banyuputih, Kabupaten Situbondo, tepatnya di Jalan Raya Banyuwangi-Situbondo km 35. Baluran dijuluki Africa van Java karena Savana Bekol yang tampak seperti sabana Afrika saat musim kemarau. Di sini pengunjung dapat melihat banteng, rusa timor, monyet, lutung dan merak di habitat aslinya.', 16000, 18500, 'buka', '', 'Tarif wisatawan nusantara menurut Detik Jatim, 22 September 2022. Tarif dapat berubah, cek ke pengelola TN Baluran.');

INSERT INTO budaya (nama, kategori, asal_daerah, deskripsi) VALUES
('Reog Ponorogo', 'Seni Pertunjukan', 'Ponorogo', 'Kesenian tradisional dari Ponorogo yang menampilkan barongan singa dengan hiasan bulu merak (dadak merak) berukuran besar. Pertunjukannya diiringi penari jathil, warok dan bujang ganong. Pada 2024 UNESCO mencatat Reog Ponorogo dalam daftar warisan budaya takbenda yang memerlukan perlindungan mendesak.'),
('Tari Remo', 'Tari', 'Jombang dan Surabaya', 'Tari tradisional Jawa Timur yang awalnya dibawakan sebagai pembuka pertunjukan ludruk. Gerakannya dinamis dan tegas, dengan gelang kaki berlonceng yang berbunyi mengiringi langkah penarinya. Kini Tari Remo juga dipakai untuk menyambut tamu dalam berbagai acara.'),
('Karapan Sapi', 'Tradisi', 'Madura', 'Perlombaan adu cepat sepasang sapi yang menarik kereta kayu (kaleles) dengan joki berdiri di atasnya. Karapan sapi adalah tradisi khas masyarakat Madura dan biasa diadakan setelah musim panen.'),
('Ludruk', 'Seni Pertunjukan', 'Surabaya dan Jombang', 'Teater tradisional Jawa Timur yang dibawakan dalam bahasa dan dialek Jawa Timuran. Ceritanya sering berisi humor dan sindiran tentang kehidupan sehari-hari, dengan Tari Remo dan lawakan kidungan sebagai bagian dari pertunjukan.'),
('Jaranan', 'Tari', 'Kediri, Tulungagung dan Trenggalek', 'Tarian dengan properti kuda dari anyaman bambu (jaran kepang) yang ditarikan berkelompok dan diiringi gamelan. Jaranan berkembang di banyak daerah Jawa Timur dengan variasi gaya di tiap daerah.'),
('Batik Madura', 'Kerajinan', 'Bangkalan, Sampang, Pamekasan dan Sumenep', 'Batik khas Madura yang dikenal dengan warna-warna berani seperti merah, hijau dan kuning serta motif flora. Pembuatannya masih banyak dikerjakan secara manual oleh pengrajin lokal.'),
('Yadnya Kasada', 'Upacara Adat', 'Suku Tengger, Probolinggo', 'Upacara adat masyarakat Tengger yang dilaksanakan di sekitar Pura Luhur Poten dan kawah Gunung Bromo. Warga membawa hasil bumi dan ternak untuk dilarung ke kawah sebagai wujud syukur dan persembahan. Kegiatan wisata di Bromo biasanya ditutup sementara selama peringatan ini.'),
('Wayang Topeng Malang', 'Seni Pertunjukan', 'Malang', 'Pertunjukan drama tari bertopeng khas Malang. Cerita yang dibawakan biasanya bersumber dari kisah Panji, dengan penari mengenakan topeng dan diiringi gamelan.');

INSERT INTO agenda (judul, kota, lokasi, tanggal, deskripsi, status, catatan, sumber) VALUES
('Peringatan Yadnya Kasada dan Penutupan Wisata Bromo', 'Probolinggo', 'Kawasan Gunung Bromo', '2026-05-30', 'Wisata Gunung Bromo ditutup sementara selama peringatan Yadnya Kasada oleh masyarakat Tengger, mulai 30 Mei 2026 pukul 00.00 WIB sampai 2 Juni 2026 pukul 23.59 WIB.', 'selesai', '', 'Katadata, 25 Mei 2026'),
('Banyuwangi Ethno Carnival 2026', 'Banyuwangi', 'Taman Blambangan sampai Kantor Bupati Banyuwangi', '2026-07-10', 'Karnaval kostum bertema etnik yang diadakan setiap tahun sebagai bagian dari Banyuwangi Festival. Pelaksanaan 10 sampai 12 Juli 2026 dengan rute parade sepanjang sekitar 2,5 km.', 'selesai', '', 'Indonesia.travel (Kementerian Pariwisata)'),
('Surabaya Vaganza: Festival of Lights 2026', 'Surabaya', 'Tugu Pahlawan sampai Monumen Bambu Runcing', '2026-08-22', 'Parade bunga dan budaya dengan kendaraan hias, kostum kreatif, tari tradisional dan musik. Rute dari Tugu Pahlawan di Jalan Pahlawan menuju Monumen Bambu Runcing di Jalan Jenderal Sudirman. Masuk gratis.', 'selesai', '', 'Indonesia.travel (Kementerian Pariwisata)');

INSERT INTO tiket (kode, user_id, destinasi_id, tanggal_kunjungan, jumlah, total, status) VALUES
('JJ0001DEMO', 2, 1, '2027-02-10', 2, 108000, 'berhasil'),
('JJ0002DEMO', 2, 3, '2027-03-05', 3, 60000, 'berhasil'),
('JJ0003DEMO', 2, 4, '2027-01-20', 4, 50000, 'berhasil');

INSERT INTO favorit (user_id, destinasi_id) VALUES (2, 1), (2, 5);
||||||| empty tree
=======
CREATE DATABASE IF NOT EXISTS jelajah_jatim CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE jelajah_jatim;

DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS favorit;
DROP TABLE IF EXISTS tiket;
DROP TABLE IF EXISTS agenda;
DROP TABLE IF EXISTS budaya;
DROP TABLE IF EXISTS destinasi;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE destinasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    kota VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga_tiket INT NOT NULL DEFAULT 0,
    status ENUM('buka','ditutup','perbaikan') NOT NULL DEFAULT 'buka',
    catatan_status VARCHAR(255) DEFAULT '',
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE budaya (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    asal_daerah VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kota VARCHAR(100) NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('terjadwal','diundur','dibatalkan','selesai') NOT NULL DEFAULT 'terjadwal',
    catatan VARCHAR(255) DEFAULT '',
    gambar VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tiket (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    jumlah INT NOT NULL,
    total INT NOT NULL,
    status ENUM('berhasil','dibatalkan') NOT NULL DEFAULT 'berhasil',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favorit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    UNIQUE KEY unik_favorit (user_id, destinasi_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destinasi_id INT NOT NULL,
    rating TINYINT NOT NULL,
    komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destinasi_id) REFERENCES destinasi(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (nama, username, email, password, role) VALUES
('Administrator', 'admin', 'admin@jelajahjatim.test', '$2y$10$TZt7qAtlEtGRdJ4MRm1c6enmDEcG08KT301fg2jypM8lJcxplRok.', 'admin'),
('Pengguna Demo', 'user', 'user@jelajahjatim.test', '$2y$10$DH8PlPkBCxfv2M8acc2Ih.eB1n11Cbr3QM0moxTVXWQZ1n5OZgHLG', 'user');

INSERT INTO destinasi (nama, kategori, kota, deskripsi, harga_tiket, status, catatan_status) VALUES
('Gunung Bromo', 'Gunung', 'Probolinggo, Pasuruan, Malang, Lumajang', 'Gunung berapi aktif di kawasan Taman Nasional Bromo Tengger Semeru. Terkenal dengan pemandangan matahari terbit dari Penanjakan, lautan pasir, dan kawah yang masih mengepulkan asap. Wisatawan biasanya berangkat dini hari menggunakan jip menuju titik pandang.', 35000, 'buka', ''),
('Kawah Ijen', 'Gunung', 'Banyuwangi', 'Gunung dengan kawah berwarna toska yang menjadi salah satu daya tarik utama Banyuwangi. Pengunjung dapat mendaki pada dini hari untuk melihat fenomena api biru dan para penambang belerang tradisional.', 30000, 'perbaikan', 'Jalur pendakian sedang diperbaiki, pengunjung diminta mengikuti arahan petugas.'),
('Air Terjun Tumpak Sewu', 'Air Terjun', 'Lumajang', 'Air terjun tirai dengan banyak aliran air yang jatuh dari tebing melengkung. Dikenal juga sebagai Niagara-nya Jawa Timur dan sering menjadi lokasi favorit para fotografer.', 20000, 'buka', ''),
('Pantai Papuma', 'Pantai', 'Jember', 'Pantai berpasir putih dengan batu karang besar di tepi pantainya. Nama Papuma berasal dari Pasir Putih Malikan. Cocok untuk menikmati matahari terbenam bersama keluarga.', 15000, 'buka', ''),
('Taman Nasional Baluran', 'Taman Nasional', 'Situbondo', 'Kawasan konservasi dengan savana luas yang sering dijuluki Africa van Java. Di sini pengunjung bisa melihat banteng, rusa, dan berbagai jenis burung di habitat aslinya.', 25000, 'buka', ''),
('Pantai Balekambang', 'Pantai', 'Malang', 'Pantai di Malang Selatan dengan pura kecil di atas pulau karang yang terhubung jembatan. Suasananya sering dibandingkan dengan Tanah Lot di Bali.', 15000, 'ditutup', 'Ditutup sementara karena cuaca buruk dan gelombang tinggi.'),
('Candi Penataran', 'Wisata Sejarah', 'Blitar', 'Kompleks candi terbesar di Jawa Timur peninggalan masa Kerajaan Kediri hingga Majapahit. Dindingnya dipenuhi relief cerita yang menarik untuk dipelajari.', 10000, 'buka', ''),
('Wisata Bahari Lamongan', 'Wisata Buatan', 'Lamongan', 'Taman rekreasi keluarga dengan wahana permainan air, replika menara Eiffel dan berbagai pertunjukan. Cocok untuk liburan bersama anak-anak.', 50000, 'buka', '');

INSERT INTO budaya (nama, kategori, asal_daerah, deskripsi) VALUES
('Reog Ponorogo', 'Seni Pertunjukan', 'Ponorogo', 'Kesenian tradisional yang menampilkan topeng singa barong berukuran besar dengan hiasan bulu merak di bagian atasnya. Pertunjukannya diiringi penari jathil, warok dan bujang ganong. Reog menjadi ikon kebanggaan masyarakat Ponorogo dan sering ditampilkan pada festival tahunan.'),
('Tari Remo', 'Tari', 'Jombang dan Surabaya', 'Tari tradisional yang awalnya dibawakan sebagai pembuka pertunjukan ludruk. Gerakannya dinamis dan tegas, dengan gelang kaki bergemerincing yang mengiringi setiap langkah penarinya. Kini Tari Remo dipakai untuk menyambut tamu dalam berbagai acara.'),
('Karapan Sapi', 'Tradisi', 'Madura', 'Perlombaan adu cepat sepasang sapi yang menarik kereta kayu dengan joki berdiri di atasnya. Tradisi ini sudah ada sejak lama dan menjadi kebanggaan masyarakat Madura, terutama setelah musim panen.'),
('Ludruk', 'Seni Pertunjukan', 'Surabaya dan Jombang', 'Teater tradisional yang dibawakan dengan bahasa sehari-hari dan dialek khas Jawa Timuran. Ceritanya sering berisi humor dan sindiran sosial yang dekat dengan kehidupan masyarakat.'),
('Jaranan', 'Tari', 'Kediri dan Tulungagung', 'Tarian dengan properti kuda anyaman bambu yang dimainkan secara berkelompok. Pertunjukannya diiringi gamelan dan biasanya menampilkan adegan trance atau kesurupan.'),
('Batik Madura', 'Kerajinan', 'Bangkalan dan Pamekasan', 'Batik dengan warna-warna berani seperti merah, hijau dan kuning dengan motif bunga serta tumbuhan. Pembuatannya masih dikerjakan tangan oleh pengrajin lokal.'),
('Yadnya Kasada', 'Upacara Adat', 'Tengger, Probolinggo', 'Upacara adat masyarakat Suku Tengger yang diadakan di kawah Gunung Bromo. Warga membawa hasil bumi dan ternak untuk dilemparkan ke kawah sebagai tanda syukur dan persembahan.'),
('Wayang Topeng Malang', 'Seni Pertunjukan', 'Malang', 'Pertunjukan drama tari yang seluruh penarinya mengenakan topeng. Cerita yang dibawakan biasanya diambil dari kisah Panji dan dipentaskan dengan iringan gamelan.');

INSERT INTO agenda (judul, kota, lokasi, tanggal, deskripsi, status, catatan) VALUES
('Festival Reog Nasional', 'Ponorogo', 'Alun-alun Ponorogo', '2027-06-04', 'Festival tahunan yang mempertemukan kelompok reog dari berbagai daerah. Rangkaian acara berisi pawai budaya dan lomba reog.', 'terjadwal', ''),
('Jember Fashion Carnaval', 'Jember', 'Jalan Raya Jember', '2027-08-14', 'Karnaval busana dengan kostum besar dan kreatif yang berjalan di sepanjang jalan utama kota. Acara ini sudah dikenal sampai mancanegara.', 'terjadwal', ''),
('Karapan Sapi Piala Presiden', 'Bangkalan', 'Stadion Bangkalan', '2027-10-23', 'Final perlombaan karapan sapi se-Madura yang dihadiri para pemilik sapi karapan terbaik dari empat kabupaten.', 'diundur', 'Jadwal diundur dari pekan sebelumnya karena menyesuaikan kesiapan lokasi.'),
('Yadnya Kasada', 'Probolinggo', 'Pura Luhur Poten, Bromo', '2027-06-12', 'Upacara adat masyarakat Tengger yang dilaksanakan di lautan pasir dan kawah Bromo.', 'terjadwal', ''),
('Festival Rujak Uleg', 'Surabaya', 'Jalan Kembang Jepun', '2027-05-22', 'Festival kuliner dan budaya khas Surabaya dengan lomba mengulek rujak dan parade pakaian adat.', 'terjadwal', ''),
('Banyuwangi Ethno Carnival', 'Banyuwangi', 'Pusat Kota Banyuwangi', '2027-09-18', 'Karnaval kostum bertema etnik yang mengangkat budaya suku Osing dan kekayaan alam Banyuwangi.', 'terjadwal', ''),
('Pasar Malam Kota Lama', 'Malang', 'Kayutangan Heritage', '2026-10-10', 'Pasar malam dengan tema tempo dulu di kawasan kota lama. Acara sudah selesai dilaksanakan.', 'selesai', '');

INSERT INTO tiket (kode, user_id, destinasi_id, tanggal_kunjungan, jumlah, total, status) VALUES
('JJ0001DEMO', 2, 1, '2027-02-10', 2, 70000, 'berhasil'),
('JJ0002DEMO', 2, 3, '2027-03-05', 3, 60000, 'berhasil'),
('JJ0003DEMO', 2, 4, '2027-01-20', 4, 60000, 'berhasil');

INSERT INTO favorit (user_id, destinasi_id) VALUES (2, 1), (2, 5);

INSERT INTO ulasan (user_id, destinasi_id, rating, komentar) VALUES
(2, 1, 5, 'Pemandangan sunrise-nya bagus sekali, tapi berangkat dini hari dan bawa jaket tebal.'),
(2, 3, 4, 'Air terjunnya indah, jalan turunnya lumayan licin jadi pakai sepatu yang nyaman.');
>>>>>>> bff2327c8f9a12ee9e6ed9b54f6c12454683f5ea
