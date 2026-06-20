-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: perpus_mini
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anggota`
--

DROP TABLE IF EXISTS `anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggota` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggota_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota`
--

LOCK TABLES `anggota` WRITE;
/*!40000 ALTER TABLE `anggota` DISABLE KEYS */;
INSERT INTO `anggota` VALUES (11,'20250804051','Zaenal Alfian','082174635019','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(12,'20250804053','Muhammad Faisal','085690347821','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(13,'20250804068','Fabianto Wahyu Kuncoro Jakti','081239475016','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(14,'20250804069','Firmadi Biastiko','087740239185','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(15,'20250804070','Dody Solih Setiawan','089563174082','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(16,'20250804071','Irfan Akbari Habibi','085210473986','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(17,'20250804072','Muhammad Irsyad','083159204673','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(18,'20250804073','Bandrio Taruna Sati','081763490258','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(19,'20250804074','Hilda Aini Syifa','088140275693','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(20,'20250804075','Beta Trisatya Herlambang','085873014962','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(21,'20250804076','Dixon Dhargono','082349167053','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(22,'20250804077','M. Iqbal Reza Elyasa','081458230197','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(23,'20250804078','Noerachman Adi Pratama','089720348156','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(24,'20250804079','Fricylia Rusdiana Putri','087861943027','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(25,'20250804080','Virna Miftahuljannah','085174206983','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(26,'20250804081','Warto','083801937465','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(27,'20250804082','Bagas Aria Sativa','081957483016','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(28,'20250804085','Daffa Valdisyah','085326471908','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL),(29,'20250804086','Mochamad Darmawan Hardjakusumah','088740195362','2026-05-13 09:16:37','2026-05-13 09:25:37',NULL);
/*!40000 ALTER TABLE `anggota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `buku`
--

DROP TABLE IF EXISTS `buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `buku` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pengarang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `buku_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `buku`
--

LOCK TABLES `buku` WRITE;
/*!40000 ALTER TABLE `buku` DISABLE KEYS */;
INSERT INTO `buku` VALUES (1,'BK001','Laskar Pelangi','Andrea Hirata',2,'2026-05-13 08:37:57','2026-05-13 09:31:26',NULL),(2,'BK002','Sang Pemimpi','Andrea Hirata',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(3,'BK003','Edensor','Andrea Hirata',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(4,'BK004','Maryamah Karpov','Andrea Hirata',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(5,'BK005','Bumi Manusia','Pramoedya Ananta Toer',1,'2026-05-13 08:37:57','2026-05-13 09:31:26',NULL),(6,'BK006','Anak Semua Bangsa','Pramoedya Ananta Toer',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(7,'BK007','Jejak Langkah','Pramoedya Ananta Toer',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(8,'BK008','Rumah Kaca','Pramoedya Ananta Toer',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(9,'BK009','Perahu Kertas','Dee Lestari',3,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(10,'BK010','Supernova: Kesatria, Putri, dan Bintang Jatuh','Dee Lestari',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(11,'BK011','Negeri 5 Menara','Ahmad Fuadi',3,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(12,'BK012','Ranah 3 Warna','Ahmad Fuadi',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(13,'BK013','Pulang','Tere Liye',3,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(14,'BK014','Rembulan Tenggelam di Wajahmu','Tere Liye',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(15,'BK015','Hujan','Tere Liye',3,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(16,'BK016','Bumi','Tere Liye',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(17,'BK017','Ronggeng Dukuh Paruk','Ahmad Tohari',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(18,'BK018','Dilan 1990','Pidi Baiq',3,'2026-05-13 08:37:57','2026-05-13 09:31:26',NULL),(19,'BK019','Dilan 1991','Pidi Baiq',3,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL),(20,'BK020','Ayah','Andrea Hirata',2,'2026-05-13 08:37:57','2026-05-13 08:37:57',NULL);
/*!40000 ALTER TABLE `buku` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `denda`
--

DROP TABLE IF EXISTS `denda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `denda` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `peminjaman_id` bigint unsigned NOT NULL,
  `jumlah` int unsigned NOT NULL,
  `status` enum('belum_lunas','lunas') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `denda_peminjaman_id_foreign` (`peminjaman_id`),
  CONSTRAINT `denda_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `denda`
--

LOCK TABLES `denda` WRITE;
/*!40000 ALTER TABLE `denda` DISABLE KEYS */;
INSERT INTO `denda` VALUES (1,7,3000,'belum_lunas','2026-05-13 09:31:26','2026-05-13 09:31:26'),(2,8,5000,'belum_lunas','2026-05-13 09:31:26','2026-05-13 09:31:26'),(3,9,4000,'lunas','2026-05-13 09:31:26','2026-05-13 09:31:26'),(4,10,2000,'lunas','2026-05-13 09:31:26','2026-05-13 09:31:26');
/*!40000 ALTER TABLE `denda` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_05_13_153240_create_anggota_table',1),(5,'2026_05_13_153240_create_buku_table',1),(6,'2026_05_13_153241_create_peminjaman_table',1),(7,'2026_05_13_153242_create_denda_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman`
--

DROP TABLE IF EXISTS `peminjaman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anggota_id` bigint unsigned NOT NULL,
  `buku_id` bigint unsigned NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali_rencana` date NOT NULL,
  `tgl_kembali_aktual` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dipinjam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjaman_anggota_id_foreign` (`anggota_id`),
  KEY `peminjaman_buku_id_foreign` (`buku_id`),
  CONSTRAINT `peminjaman_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peminjaman_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman`
--

LOCK TABLES `peminjaman` WRITE;
/*!40000 ALTER TABLE `peminjaman` DISABLE KEYS */;
INSERT INTO `peminjaman` VALUES (2,11,1,'2026-05-10','2026-05-17',NULL,'dipinjam','2026-05-13 09:31:26','2026-05-13 09:31:26'),(3,12,5,'2026-05-08','2026-05-15',NULL,'dipinjam','2026-05-13 09:31:26','2026-05-13 09:31:26'),(4,14,18,'2026-05-01','2026-05-08',NULL,'dipinjam','2026-05-13 09:31:26','2026-05-13 09:31:26'),(5,16,9,'2026-04-25','2026-05-02','2026-05-01','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26'),(6,19,11,'2026-04-20','2026-04-27','2026-04-27','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26'),(7,18,13,'2026-04-15','2026-04-22','2026-04-25','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26'),(8,21,15,'2026-04-10','2026-04-17','2026-04-22','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26'),(9,20,2,'2026-04-01','2026-04-08','2026-04-12','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26'),(10,17,3,'2026-03-25','2026-04-01','2026-04-03','dikembalikan','2026-05-13 09:31:26','2026-05-13 09:31:26');
/*!40000 ALTER TABLE `peminjaman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petugas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Petugas','petugas','$2y$12$6/8NrT5isSnIeYMPxaGDQO6tloTQAtHsRZ2iY655WEY4ARfKz5Hl2','petugas','2026-05-13 08:37:57','2026-05-13 08:37:57',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-14 17:37:57
