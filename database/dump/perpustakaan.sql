/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: perpustakaan
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `buku`
--

DROP TABLE IF EXISTS `buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `buku` (
  `id_buku` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_kategori` bigint(20) unsigned NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `jenis` enum('ebook','fisik') NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar_sampul` varchar(255) DEFAULT NULL,
  `path_berkas` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_buku`),
  KEY `buku_id_kategori_foreign` (`id_kategori`),
  CONSTRAINT `buku_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `buku`
--

LOCK TABLES `buku` WRITE;
/*!40000 ALTER TABLE `buku` DISABLE KEYS */;
INSERT INTO `buku` VALUES
(1,1,'Belajar Laravel Dasar','Eko Siswanto, M.KOM','fisik','Koleksi Belajar Laravel Dasar di perpustakaan digital SIBINER.','sampul/sampul_6af43febe2108.png',NULL,1,'2026-11-08 23:49:27','2026-12-16 00:01:13'),
(2,1,'Pemrograman Web Lanjut','Rahmat Hidayat','fisik','Koleksi Pemrograman Web Lanjut di perpustakaan digital SIBINER.',NULL,NULL,5,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(3,1,'Panduan Belajar PHP untuk Pemula','Andre Pratama','fisik','Koleksi Dasar-Dasar PHP di perpustakaan digital SIBINER.','sampul/sampul_6af441c142f60.jpg',NULL,11,'2026-11-08 23:49:27','2026-12-16 23:08:43'),
(4,1,'Basis Data MySQL','Agus Santoso','fisik','Koleksi Basis Data MySQL di perpustakaan digital SIBINER.',NULL,NULL,4,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(5,1,'Struktur Data dan Algoritma','Dr. Joseph Teguh Santoso, S.Kom, M.Kom','fisik','Koleksi Algoritma dan Struktur Data di perpustakaan digital SIBINER.','sampul/sampul_6af442c03033f.jpg',NULL,6,'2026-11-08 23:49:27','2026-11-11 03:26:08'),
(6,1,'Pengantar JavaScript','Nadia Putri','ebook','Koleksi Pengantar JavaScript di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(7,1,'Rekayasa Perangkat Lunak','Fahmi Setiawan','fisik','Koleksi Rekayasa Perangkat Lunak di perpustakaan digital SIBINER.',NULL,NULL,3,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(8,2,'Manajemen Organisasi Mahasiswa','Siti Aminah','fisik','Koleksi Manajemen Organisasi Mahasiswa di perpustakaan digital SIBINER.',NULL,NULL,5,'2026-11-08 23:49:27','2026-12-16 23:06:35'),
(9,2,'Dasar-Dasar Manajemen','Abd. Rohman, M.AP','fisik','Koleksi Dasar-Dasar Manajemen di perpustakaan digital SIBINER.','sampul/sampul_6af43ed6391e8.png',NULL,NULL,'2026-11-08 23:49:27','2026-11-11 03:09:26'),
(10,2,'Kepemimpinan dan Kerja Tim','Rizky Ananda','ebook','Koleksi Kepemimpinan dan Kerja Tim di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(11,2,'Manajemen Proyek Sistem Informasi','Laila Rahma','fisik','Koleksi Manajemen Proyek Sistem Informasi di perpustakaan digital SIBINER.',NULL,NULL,1,'2026-11-08 23:49:27','2026-12-16 23:15:10'),
(12,2,'Kewirausahaan Digital','Tim SIBINER','ebook','Koleksi Kewirausahaan Digital di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(13,3,'Bahasa Indonesia untuk Perguruan Tinggi','Agustina Putri Reistanti Sholihul Anwar','fisik','Koleksi Bahasa Indonesia untuk Perguruan Tinggi di perpustakaan digital SIBINER.','sampul/sampul_6af4404b02f03.png',NULL,8,'2026-11-08 23:49:27','2026-11-11 03:15:39'),
(14,3,'English for Information Systems','Andri Suherman','ebook','Koleksi English for Information Systems di perpustakaan digital SIBINER.','sampul/sampul_6af4409701a71.jpg',NULL,7,'2026-11-08 23:49:27','2026-11-11 03:16:55'),
(15,3,'Penulisan Karya Ilmiah','Yuni Kartika','fisik','Koleksi Penulisan Karya Ilmiah di perpustakaan digital SIBINER.',NULL,NULL,4,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(16,3,'Tata Bahasa Inggris Praktis','Dian Permata','ebook','Koleksi Tata Bahasa Inggris Praktis di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(17,3,'Public Speaking untuk Mahasiswa','Rina Marlina','fisik','Koleksi Public Speaking untuk Mahasiswa di perpustakaan digital SIBINER.',NULL,NULL,3,'2026-11-08 23:49:27','2026-12-16 23:08:39'),
(18,4,'Matematika Diskrit','Joko Susilo','fisik','Koleksi Matematika Diskrit di perpustakaan digital SIBINER.',NULL,NULL,5,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(19,4,'Statistika Terapan','Nur Aini','fisik','Koleksi Statistika Terapan di perpustakaan digital SIBINER.',NULL,NULL,4,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(20,4,'Kalkulus Dasar','Eko Nugroho','ebook','Koleksi Kalkulus Dasar di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(21,4,'Aljabar Linear Elementer','Siti Salamah Br Ginting, M.Pd.','fisik','Koleksi Aljabar Linear di perpustakaan digital SIBINER.','sampul/sampul_6af43fae4dc11.jpg',NULL,15,'2026-11-08 23:49:27','2026-12-10 02:06:49'),
(22,4,'Logika Matematika','Surya Dharma','fisik','Koleksi Logika Matematika di perpustakaan digital SIBINER.',NULL,NULL,2,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(23,5,'Panduan Mahasiswa Baru','Tim SIBINER','ebook','Koleksi Panduan Mahasiswa Baru di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(24,5,'Etika Profesi Teknologi Informasi','Wulan Sari','fisik','Koleksi Etika Profesi Teknologi Informasi di perpustakaan digital SIBINER.',NULL,NULL,5,'2026-11-08 23:49:27','2026-12-16 23:19:11'),
(25,5,'Pengantar Sistem Informasi','Bayu Aji','fisik','Koleksi Pengantar Sistem Informasi di perpustakaan digital SIBINER.',NULL,NULL,7,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(26,5,'Literasi Digital','Citra Dewi','ebook','Koleksi Literasi Digital di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(27,5,'Keamanan Informasi Dasar','Imam Fauzi','ebook','Koleksi Keamanan Informasi Dasar di perpustakaan digital SIBINER.',NULL,NULL,NULL,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(28,5,'Pengantar Ilmu Komputer','Lutfi Hakim','fisik','Koleksi Pengantar Ilmu Komputer di perpustakaan digital SIBINER.',NULL,NULL,5,'2026-11-08 23:49:27','2026-11-08 23:49:27'),
(29,6,'Filsafat dan Filsafat Ilmu','Isfaroh, M.Ag.','fisik','Berisi penjelasan terkait filsafat','sampul/sampul_6af43f5363008.jpg',NULL,23,'2026-11-11 03:11:31','2026-11-11 03:11:31'),
(30,1,'Laravel 12','Sanya Voltra','fisik','panduan praktis berbasis solusi untuk mengembangkan aplikasi web Laravel 12','sampul/sampul_6af442685c4f1.webp',NULL,10,'2026-11-11 03:24:40','2026-12-16 23:06:24');
/*!40000 ALTER TABLE `buku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `kategori_nama_unique` (`nama`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES
(1,'Pemrograman','2026-11-08 23:49:25','2026-11-08 23:49:25'),
(2,'Manajemen','2026-11-08 23:49:25','2026-11-08 23:49:25'),
(3,'Bahasa','2026-11-08 23:49:25','2026-11-08 23:49:25'),
(4,'Matematika','2026-11-08 23:49:25','2026-11-08 23:49:25'),
(5,'Umum','2026-11-08 23:49:25','2026-11-08 23:49:25'),
(6,'Filsafat','2026-11-11 03:09:59','2026-11-11 03:09:59'),
(7,'sastra jawa','2026-12-16 23:26:25','2026-12-16 23:26:25'),
(8,'sastra indonesia','2026-12-16 23:26:43','2026-12-16 23:26:43'),
(9,'mipa','2026-12-16 23:26:51','2026-12-16 23:26:51'),
(10,'bahasa inggris','2026-12-16 23:27:07','2026-12-16 23:27:07'),
(11,'ilmu bahasa','2026-12-16 23:27:23','2026-12-16 23:27:23'),
(12,'novel','2026-12-16 23:27:44','2026-12-16 23:27:44');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kerusakan_buku`
--

DROP TABLE IF EXISTS `kerusakan_buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kerusakan_buku` (
  `id_kerusakan` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_buku` bigint(20) unsigned NOT NULL,
  `dilaporkan_oleh` bigint(20) unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `tingkat` enum('ringan','sedang','berat','hilang') NOT NULL,
  `jumlah` int(10) unsigned NOT NULL DEFAULT 1,
  `keterangan` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_kerusakan`),
  KEY `kerusakan_buku_id_buku_foreign` (`id_buku`),
  KEY `kerusakan_buku_dilaporkan_oleh_foreign` (`dilaporkan_oleh`),
  CONSTRAINT `kerusakan_buku_dilaporkan_oleh_foreign` FOREIGN KEY (`dilaporkan_oleh`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL,
  CONSTRAINT `kerusakan_buku_id_buku_foreign` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kerusakan_buku`
--

LOCK TABLES `kerusakan_buku` WRITE;
/*!40000 ALTER TABLE `kerusakan_buku` DISABLE KEYS */;
INSERT INTO `kerusakan_buku` VALUES
(1,21,1,'2026-12-02','hilang',1,'di bawa pulang','2026-12-02 00:58:19','2026-12-02 00:58:19'),
(2,1,4,'2026-12-17','ringan',1,'buku hilang','2026-12-16 23:13:34','2026-12-16 23:13:34'),
(3,22,4,'2026-12-17','ringan',1,'buku sobek','2026-12-16 23:14:00','2026-12-16 23:14:00'),
(4,15,4,'2026-12-17','sedang',1,'buku basah','2026-12-16 23:14:28','2026-12-16 23:14:28'),
(5,11,4,'2026-12-17','berat',1,'buku kehilangan','2026-12-16 23:15:10','2026-12-16 23:15:10'),
(6,11,4,'2026-12-17','sedang',1,'buku sebagian halaman hilang','2026-12-16 23:16:07','2026-12-16 23:16:07'),
(7,7,4,'2026-12-17','ringan',1,'buku basah','2026-12-16 23:16:41','2026-12-16 23:16:41'),
(8,19,4,'2026-12-17','sedang',1,'buku sebagian halaman hilang','2026-12-16 23:17:24','2026-12-16 23:17:24'),
(9,15,4,'2026-12-17','sedang',1,'buku rusak','2026-12-16 23:17:57','2026-12-16 23:17:57'),
(10,25,4,'2026-12-17','ringan',1,'buku di bawa pulang','2026-12-16 23:18:36','2026-12-16 23:18:36'),
(11,24,4,'2026-12-17','hilang',1,'buku hancur','2026-12-16 23:19:11','2026-12-16 23:19:11');
/*!40000 ALTER TABLE `kerusakan_buku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_10_19_071004_create_pengguna_table',1),
(5,'2026_10_19_071018_create_kategori_table',1),
(6,'2026_10_19_071019_create_buku_table',1),
(7,'2026_10_19_071020_create_peminjaman_table',1),
(8,'2026_11_27_100000_tambah_peran_petugas_pada_pengguna',2),
(9,'2026_11_27_110000_tambah_status_diserahkan_pada_peminjaman',3),
(10,'2026_11_27_120000_tambah_stok_pada_buku',4),
(11,'2026_12_02_100000_tambah_peran_superadmin_pada_pengguna',5),
(12,'2026_12_02_110000_create_kerusakan_buku_table',6),
(13,'2026_12_10_093001_create_personal_access_tokens_table',7);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman` (
  `id_peminjaman` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` bigint(20) unsigned NOT NULL,
  `id_buku` bigint(20) unsigned NOT NULL,
  `diverifikasi_oleh` bigint(20) unsigned DEFAULT NULL,
  `status` enum('diajukan','disetujui','ditolak','dipinjam','diserahkan','selesai') NOT NULL DEFAULT 'diajukan',
  `diajukan_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `batas_waktu` date DEFAULT NULL,
  `dikembalikan_pada` timestamp NULL DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_peminjaman`),
  KEY `peminjaman_id_pengguna_foreign` (`id_pengguna`),
  KEY `peminjaman_id_buku_foreign` (`id_buku`),
  KEY `peminjaman_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  CONSTRAINT `peminjaman_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `peminjaman_id_buku_foreign` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`),
  CONSTRAINT `peminjaman_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES
(1,2,13,3,'selesai','2026-11-11 22:01:04','2026-11-19','2026-11-26 21:50:31','membaca','2026-11-11 22:01:04','2026-11-26 21:50:31'),
(2,2,9,3,'selesai','2026-11-26 21:22:21','2026-12-04','2026-11-26 21:47:05','manajemen','2026-11-26 21:22:21','2026-11-26 21:47:05'),
(3,2,20,3,'selesai','2026-11-26 21:49:04','2026-12-04','2026-11-26 21:52:26','kalkulus','2026-11-26 21:49:04','2026-11-26 21:52:26'),
(4,2,21,1,'selesai','2026-11-26 22:28:05','2026-12-09','2026-12-02 00:15:06','aljabar','2026-11-26 22:28:05','2026-12-02 00:15:06'),
(5,2,1,3,'selesai','2026-12-10 02:31:57','2026-12-17','2026-12-16 00:01:13',NULL,'2026-12-10 02:31:57','2026-12-16 00:01:13'),
(6,2,14,1,'selesai','2026-12-10 02:52:22','2026-12-23','2026-12-16 23:06:29',NULL,'2026-12-10 02:52:22','2026-12-16 23:06:29'),
(7,2,30,1,'selesai','2026-12-15 23:57:08','2026-12-23','2026-12-16 23:06:24',NULL,'2026-12-15 23:57:08','2026-12-16 23:06:24'),
(8,2,8,4,'selesai','2026-12-16 23:05:24','2026-12-24','2026-12-16 23:06:35',NULL,'2026-12-16 23:05:24','2026-12-16 23:06:35'),
(9,2,10,4,'selesai','2026-12-16 23:07:23','2026-12-24','2026-12-16 23:08:34',NULL,'2026-12-16 23:07:23','2026-12-16 23:08:34'),
(10,2,17,4,'selesai','2026-12-16 23:07:35','2026-12-24','2026-12-16 23:08:39',NULL,'2026-12-16 23:07:35','2026-12-16 23:08:39'),
(11,2,3,4,'selesai','2026-12-16 23:07:46','2026-12-24','2026-12-16 23:08:43',NULL,'2026-12-16 23:07:46','2026-12-16 23:08:43');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id_pengguna` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('superadmin','admin','petugas','pengguna') NOT NULL DEFAULT 'pengguna',
  `nim` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `pengguna_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES
(1,'Admin SIBINER','admin@sibiner.test','$2y$12$NK8xsqacWpNL9plXYD64Lu2AcBu2/iO31PfulD/ZHYzhj9pREWdPG','admin',NULL,'2026-11-08 23:49:27','2026-11-26 21:11:40'),
(2,'Mahasiswa Demo','mahasiswa@sibiner.test','$2y$12$BPYQHah4aPv.C/YlLK7QturFYtoKONM.YkhWeRDiInwlxoAAlVsV2','pengguna','2023000001','2026-11-11 21:46:51','2026-11-26 21:11:40'),
(3,'Petugas Perpustakaan','petugas@sibiner.test','$2y$12$mfxJOPk3HhhcsIWOLphipuESLmFIF.ZN4J2XrR/OXMn4VrJAFbncO','petugas',NULL,'2026-11-26 21:11:40','2026-11-26 21:11:40'),
(4,'Super Admin SIBINER','superadmin@sibiner.test','$2y$12$vmBxdfa.rylg8cl4uyn6k.mPvRBDc67NQfc9gXXG00tyKOwkwY4Y6','superadmin',NULL,'2026-12-02 00:05:16','2026-12-02 00:05:16'),
(5,'admin wahyu','wahyulaila@sibiner','$2y$12$yCjkgPePbZMJzESPgMDOLeTGFUiSRXIIBVpUUUNNaXOC8tlJnhgyG','pengguna',NULL,'2026-12-02 00:09:31','2026-12-02 00:09:31'),
(6,'anggun','anggun12@gmail.com','$2y$12$ik3BUxj2E4eAzRZZr4ellejxFpKIYYV7LaLdtc2HNu6VnpBek9B3i','pengguna',NULL,'2026-12-16 23:20:24','2026-12-16 23:20:24'),
(7,'wahyu','wahyu234@gmail.com','$2y$12$h5YiEwESqNRyND11/JBnY.9k0CdMqt9WWRKLJv7UhB4n3BEDYrigy','pengguna',NULL,'2026-12-16 23:21:15','2026-12-16 23:21:15'),
(8,'laell','laell45@gmail.com','$2y$12$ivZPEk67HZdd5P.cHqQxXurv.qGAW4lxQ14quMyBFnkL5EplTLUxu','pengguna',NULL,'2026-12-16 23:22:00','2026-12-16 23:22:00'),
(9,'laefer','laefer76@gmail.com','$2y$12$bDPYRrS9NTbIa0vO0DYksukpktSCgPwTJX4HS36aap9Fq7a4mRGoK','pengguna',NULL,'2026-12-16 23:23:03','2026-12-16 23:23:03'),
(10,'afriza','afriza87@gmail.com','$2y$12$Nk43CRUPHzM/I06I3ToSpu8mzqH21bwcQiJK.fohZ3acSooIBmt8y','pengguna',NULL,'2026-12-16 23:24:00','2026-12-16 23:24:00'),
(11,'meigi','meigi45@gmail.com','$2y$12$Xbg3N49uV.TeIZlulWy/peOSQXqiGGcYzSVwOgQkMkx/VQmBA6SVq','pengguna',NULL,'2026-12-16 23:24:49','2026-12-16 23:24:49');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES
(1,'App\\Models\\Pengguna',1,'api-sibiner','fd582634dca4da8aef99cf62f729c290e589bdb1c1661408ee47e1b578df36f6','[\"*\"]','2026-12-10 02:31:53',NULL,'2026-12-10 02:31:46','2026-12-10 02:31:53'),
(2,'App\\Models\\Pengguna',2,'api-sibiner','6149601943c90136910783d5d8734400a35f8600ea621ea5e3805b57176cf662','[\"*\"]','2026-12-10 02:32:00',NULL,'2026-12-10 02:31:57','2026-12-10 02:32:00');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('CcZBqJQOItByTlLsPIuaVwmaKDq9SRZ3umnJX7xQ',4,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiamlyOTg2VkNvM1hDbzJuZUVlSjFGQkxBREN2VFdOR0wxeGRaN1lUZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWt1IjtzOjU6InJvdXRlIjtzOjEwOiJidWt1LmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYWRlNGZjYjc1MWI4ODkyNDM4NTg5MWY2MzU4ZWZiMGU1OWQ3NmM1MTE1NDQ1MzY4OWEzNDM4ZGM1ODYyM2VkMCI7fQ==',1797490125);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'perpustakaan'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 13:54:03
