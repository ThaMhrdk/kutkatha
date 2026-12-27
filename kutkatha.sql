-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: kutkatha
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `author_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `views_count` int(11) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_author_id_foreign` (`author_id`),
  CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,3,'5 Tanda Anda Membutuhkan Bantuan Profesional untuk Kesehatan Mental','5-tanda-anda-membutuhkan-bantuan-profesional-untuk-kesehatan-mental','Mengenali tanda-tanda kapan konsultasi dengan psikolog klinis diperlukan demi menjaga kesejahteraan jiwa.','Kesehatan mental sama pentingnya dengan kesehatan fisik dalam menunjang kualitas hidup masyarakat Kutai Kartanegara.\n\nPerhatikan lima tanda berikut: perubahan suasana hati ekstrem berkepanjangan, menurunnya fungsi akademik atau pekerjaan, gangguan tidur serta nafsu makan menetap, penarikan diri dari lingkungan sosial, serta munculnya dorongan membahayakan diri.\n\nBerkonsultasi lebih dini bersama tenaga psikolog klinis terverifikasi membantu mempercepat proses pemulihan.','images/articles/bantuan-profesional-psikolog.svg','Kesehatan Mental','published',315,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,5,'Menjaga Keseimbangan Hidup dengan Teknik Mindfulness dan Journaling','menjaga-keseimbangan-hidup-dengan-teknik-mindfulness-dan-journaling','Rutinitas harian sederhana untuk menjaga fokus, ketenangan pikiran, dan perkembangan diri berkelanjutan.','Mindfulness dan penulisan jurnal syukur membantu melatih kesadaran penuh tanpa menghakimi pikiran yang muncul sehari-hari.\n\nMulailah dengan lima menit pernapasan sadar setiap pagi, evaluasi prioritas harian secara wajar, dan catat tiga hal baik yang patut disyukuri menjelang tidur malam guna memperkuat ketangguhan mental jangka panjang.','images/articles/mindfulness-journaling.svg','Tips & Trik','published',275,'2026-12-22 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,4,'Cara Mengatasi Overthinking dan Kecemasan Berlebih Sehari-hari','cara-mengatasi-overthinking-dan-kecemasan-berlebih-sehari-hari','Langkah praktis menenangkan pikiran saat panik, jantung berdebar, dan overthinking malam hari melanda.','Kecemasan berlebih dan overthinking sering muncul ketika pikiran berulang kali memprediksi skenario terburuk sebelum kejadian berlangsung.\n\n1. **Teknik Grounding 5-4-3-2-1**\nAlihkan perhatian ke momen kini dengan menyebut lima benda terlihat, empat terasa, tiga terdengar, dua tercium, dan satu dikecap.\n\n2. **Pernapasan Diafragma 4-7-8**\nTarik napas empat detik, tahan tujuh detik, dan hembuskan perlahan delapan detik untuk menurunkan laju detak jantung.\n\n3. **Jurnal Kekhawatiran Terjadwal**\nCatat hal-hal yang dicemaskan 1 jam sebelum tidur sehingga kepala lebih tenang saat beristirahat.','images/articles/overthinking-kecemasan.svg','Kecemasan','published',420,'2026-12-21 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,3,'Strategi Mengelola Burnout dan Tekanan Kerja Agar Tetap Sehat','strategi-mengelola-burnout-dan-tekanan-kerja-agar-tetap-sehat','Panduan memulihkan energi mental akibat beban deadline, lembur, dan tuntutan pekerjaan berulang.','Burnout dan stres kerja terjadi ketika tuntutan pekerjaan atau perkuliahan terus melampaui kapasitas pemulihan fisik dan psikologis seseorang.\n\n1. **Prioritas tugas realistis**\nPecah target besar menjadi daftar harian terukur dan komunikasikan tenggat dengan tim.\n\n2. **Jeda pemulihan berkala**\nAmbil istirahat singkat 5-10 menit setiap 90 menit bekerja guna menurunkan ketegangan otot leher dan pikiran.\n\n3. **Batasan waktu istirahat**\nJaga durasi tidur 7-8 jam agar regulasi emosi tidak mudah meledak keesokan hari.','images/articles/burnout-kerja-sehat.svg','Stres Berat','published',380,'2026-12-20 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,3,'Mengenali Gejala Depresi Berat dan Langkah Mendapatkan Dukungan Klinis','mengenali-gejala-depresi-berat-dan-langkah-mendapatkan-dukungan-klinis','Memahami tanda awal kelelahan emosional mendalam, rasa hampa berkepanjangan, dan pentingnya pendampingan psikolog klinis.','Perasaan hampa yang menetap berminggu-minggu, kehilangan minat terhadap aktivitas yang biasa disukai, gangguan tidur drastis, serta keputusasaan merupakan sinyal penting untuk segera mencari pendampingan psikolog klinis.\n\n1. **Akui kondisi secara jujur tanpa menyalahkan diri**\nDepresi bukan tanda kelemahan pribadi, melainkan kondisi psikologis yang dapat ditangani secara profesional.\n\n2. **Bangun komunikasi dengan orang tepercaya**\nBeri tahu anggota keluarga atau sahabat terdekat agar Anda tidak menanggung beban emosional sendirian.\n\n3. **Jadwalkan asesmen psikologis**\nKonseling terarah membantu menyusun langkah pemulihan bertahap sesuai kebutuhan pribadi.','images/articles/depresi-dukungan-klinis.svg','Depresi','published',460,'2026-12-19 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `schedule_id` bigint(20) unsigned NOT NULL,
  `booking_code` varchar(255) NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled','rescheduled') NOT NULL DEFAULT 'pending',
  `complaint` text DEFAULT NULL COMMENT 'Keluhan user',
  `sentiment_label` varchar(50) DEFAULT NULL COMMENT 'Kelas sentimen Naive Bayes: Depresi/Mendesak, Stres Berat, Kecemasan, Umum/Stabil',
  `priority_score` decimal(4,2) DEFAULT NULL COMMENT 'Skor prioritas / probabilitas posterior P(c|d) antara 0.00 - 1.00',
  `notes` text DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_schedule_id_foreign` (`schedule_id`),
  CONSTRAINT `bookings_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,7,1,'KTH-BCXTVFPN','pending','Beban deadline tugas akhir kuliah dan pekerjaan paruh waktu membuat saya burnout serta sering merasa kelelahan.','Stres Berat',0.68,'Mohon jadwal konseling via chat sesuai ketersediaan sore.',NULL,NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,7,2,'KTH-H8JR8N5W','pending','Saya ingin menata ulang jadwal istirahat, target studi semester lima, dan keseimbangan aktivitas harian.','Umum/Stabil',0.40,'Sesi evaluasi rutinitas mahasiswa di Tenggarong.',NULL,NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,8,3,'KTH-K3B2NTG2','pending','Saya merasa sangat hampa, putus asa, menangis setiap malam, dan sempat muncul pikiran untuk menyakiti diri sendiri.','Depresi/Mendesak',0.69,'Membutuhkan prioritas pendampingan klinis segera.',NULL,NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,9,4,'KTH-NYNOPCYW','pending','Jantung saya sering berdebar kencang, overthinking, panik mendadak, dan sulit tidur setiap malam menjelang ujian.','Kecemasan',0.65,'Menunggu verifikasi transfer pembayaran.',NULL,NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,7,5,'KTH-8SEAR08P','confirmed','Akhir-akhir ini sering kewalahan menghadapi tenggat proyek lapangan dan jam tidur kurang teratur.','Stres Berat',0.41,'Sesi chat berlangsung bersama Psikolog Anantha.','2026-12-24 02:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,7,6,'KTH-A7UQFYOV','completed','Sulit berkonsentrasi dan merasa cemas berlebihan sebelum berbicara di seminar kampus.','Kecemasan',0.38,'Konsultasi sesi pertama telah rampung.','2026-12-24 02:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,11,7,'KTH-NCCCRHDM','completed','Mengalami kelelahan kerja lembur di Muara Badak sehingga emosi mudah meledak saat pulang ke rumah.','Stres Berat',0.62,'Konsultasi manajemen stres pekerja industri.','2026-12-24 02:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(8,17,31,'KTH-6EC1TIJV','completed','Sering mengalami kecemasan akademik menjelang responsi praktikum.','Kecemasan',0.40,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(9,13,32,'KTH-OOKHYRXG','completed','Kesulitan membagi waktu belajar kelompok dan istirahat malam.','Umum/Stabil',0.34,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(10,22,33,'KTH-LJXAKBYT','confirmed','Lelah berkepanjangan dan stres berat menyusun laporan proyek.','Stres Berat',0.60,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(11,35,61,'KTH-N4QNEJET','completed','Ingin memperbaiki pola komunikasi hangat bersama keluarga di rumah.','Umum/Stabil',0.46,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(12,27,62,'KTH-DM4BPNHN','completed','Menjaga ketenangan pikiran saat adaptasi lingkungan baru.','Umum/Stabil',0.37,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(13,29,63,'KTH-ICLXK4JK','pending','Overthinking saat malam hari dan sulit memulai tidur nyenyak.','Kecemasan',0.56,'Sesi konseling masyarakat Kutai Kartanegara.',NULL,NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(14,24,91,'KTH-RGAXUXU7','completed','Burnout pekerjaan lapangan dan membutuhkan teknik relaksasi harian.','Stres Berat',0.43,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(15,32,92,'KTH-GJAHSFYZ','confirmed','Manajemen energi harian dan kestabilan fokus selama proyek.','Stres Berat',0.44,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(16,8,8,'KTH-8AK5REJE','confirmed','Butuh pendampingan manajemen kecemasan dan keseimbangan jadwal studi akhir.','Umum/Stabil',0.32,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(17,8,64,'KTH-EKMA9WH6','completed','Konsultasi rutin pengelolaan stres akademik dan pola tidur berkualitas.','Umum/Stabil',0.44,'Sesi konseling masyarakat Kutai Kartanegara.','2026-12-23 08:16:43',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `campaigns`
--

DROP TABLE IF EXISTS `campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'general',
  `target_audience` varchar(255) NOT NULL DEFAULT 'all',
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('draft','active','ended','cancelled') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `campaigns_slug_unique` (`slug`),
  KEY `campaigns_created_by_foreign` (`created_by`),
  KEY `campaigns_status_start_date_end_date_index` (`status`,`start_date`,`end_date`),
  CONSTRAINT `campaigns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaigns`
--

LOCK TABLES `campaigns` WRITE;
/*!40000 ALTER TABLE `campaigns` DISABLE KEYS */;
INSERT INTO `campaigns` VALUES (1,40,'Gerakan Kutai Kartanegara Peduli Kesehatan Mental 2026','kukar-peduli-kesehatan-mental-2026','Kampanye edukasi pencegahan stres kerja dan dukungan sebaya di komunitas lokal.','Program layanan informasi kesehatan mental terpadu bagi pelajar, pekerja, dan keluarga di Kutai Kartanegara.',NULL,'mental_health_awareness','all','2026-12-24','2027-02-24','active',1,0,'2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consultation_id` bigint(20) unsigned NOT NULL,
  `sender_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_consultation_id_foreign` (`consultation_id`),
  KEY `chat_messages_sender_id_foreign` (`sender_id`),
  CONSTRAINT `chat_messages_consultation_id_foreign` FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES (1,1,7,'Selamat siang Dok, seminggu ini jam tidur saya masih kurang teratur karena beban proyek.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,1,3,'Selamat siang Anantha, terima kasih sudah melapor. Mari kita telaah pemicu beban harian dan pola istirahat Anda.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,2,7,'Terima kasih atas sesi konseling hari ini Dok, sarannya sangat jelas.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,3,11,'Terima kasih atas sesi konseling hari ini Dok, sarannya sangat jelas.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,6,22,'Selamat siang Dok, terima kasih sudah mengonfirmasi jadwal sesi hari ini.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,10,32,'Selamat siang Dok, terima kasih sudah mengonfirmasi jadwal sesi hari ini.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,11,8,'Selamat siang Dok, terima kasih sudah mengonfirmasi jadwal sesi hari ini.',NULL,0,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consultations`
--

DROP TABLE IF EXISTS `consultations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `consultations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `summary` text DEFAULT NULL COMMENT 'Ringkasan konsultasi',
  `diagnosis` text DEFAULT NULL,
  `recommendation` text DEFAULT NULL,
  `follow_up_notes` text DEFAULT NULL,
  `next_session_date` date DEFAULT NULL,
  `status` enum('ongoing','completed') NOT NULL DEFAULT 'ongoing',
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consultations_booking_id_unique` (`booking_id`),
  CONSTRAINT `consultations_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consultations`
--

LOCK TABLES `consultations` WRITE;
/*!40000 ALTER TABLE `consultations` DISABLE KEYS */;
INSERT INTO `consultations` VALUES (1,5,NULL,NULL,NULL,NULL,NULL,'ongoing','2026-12-24 07:56:43',NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,6,'Pasien menunjukkan indikasi kecemasan ringan dan kelelahan penyesuaian aktivitas kerja/kuliah selama dua pekan terakhir.','Stres penyesuaian ringan dengan ketegangan situasional.','Terapkan latihan pernapasan diafragma 4-7-8 dua kali sehari, kurangi paparan gawai satu jam sebelum tidur, dan susun jadwal blok waktu realistis.','Evaluasi perkembangan kualitas tidur setelah 7 hari.','2026-12-31','completed','2026-12-22 08:16:43','2026-12-22 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,7,'Pasien menunjukkan indikasi kecemasan ringan dan kelelahan penyesuaian aktivitas kerja/kuliah selama dua pekan terakhir.','Stres penyesuaian ringan dengan ketegangan situasional.','Terapkan latihan pernapasan diafragma 4-7-8 dua kali sehari, kurangi paparan gawai satu jam sebelum tidur, dan susun jadwal blok waktu realistis.','Evaluasi perkembangan kualitas tidur setelah 7 hari.','2026-12-31','completed','2026-12-22 08:16:43','2026-12-22 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,8,'Pasien mengalami kecemasan situasional menjelang responsi praktikum dan memerlukan teknik stabilisasi fokus.','Kecemasan akademik situasional ringan.','Praktikkan latihan pernapasan 4-7-8 sebelum ujian dan susun simulasi presentasi bertahap.','Evaluasi tingkat kecemasan setelah responsi pekan depan.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,9,'Pasien kesulitan mengatur prioritas kerja kelompok dan jam tidur harian selama periode tugas besar.','Ketidakseimbangan manajemen waktu dan kelelahan ringan.','Gunakan teknik blok waktu Pomodoro 25/5 dan tetapkan batas waktu istirahat pukul 22.30.','Tinjau catatan tidur mingguan saat sesi kontrol opsional.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,10,NULL,NULL,NULL,NULL,NULL,'ongoing','2026-12-24 08:01:43',NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,11,'Sesi berfokus pada peningkatan komunikasi asertif dan pemahaman batasan sehat antaranggota keluarga.','Hambatan komunikasi interpersonal keluarga.','Terapkan pola kalimat berbasis perasaan (\"Saya merasa...\") pada diskusi keluarga akhir pekan.','Catat perubahan respons komunikasi selama dua pekan ke depan.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(8,12,'Pasien sedang menyesuaikan diri dengan lingkungan belajar baru dan membutuhkan penguatan rutinitas suportif.','Penyesuaian lingkungan baru tanpa gejala klinis berat.','Bangun rutinitas pagi 10 menit mindfulness dan bergabung dengan komunitas aktivitas positif lokal.','Lanjutkan jurnal adaptasi mingguan secara mandiri.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(9,14,'Pasien mengalami gejala awal kelelahan kerja lapangan akibat jam lembur beruntun.','Burnout kerja tahap awal.','Sisipkan jeda mikro peregangan setiap 90 menit kerja dan nonaktifkan notifikasi kerja malam hari.','Pantau energi harian dan kualitas istirahat selama 14 hari.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(10,15,NULL,NULL,NULL,NULL,NULL,'ongoing','2026-12-24 08:01:43',NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(11,16,NULL,NULL,NULL,NULL,NULL,'ongoing','2026-12-24 08:01:43',NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(12,17,'Sesi evaluasi berkala menunjukkan perbaikan pola tidur dan kesiapan menghadapi jadwal akademik akhir.','Pemeliharaan regulasi stres akademik rutin.','Pertahankan kebersihan tidur tanpa gawai 45 menit sebelum istirahat dan evaluasi stres tiap minggu.','Sesi kontrol berkala dijadwalkan sesuai kebutuhan pasien.',NULL,'completed','2026-12-21 08:16:43','2026-12-21 09:01:43','2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `consultations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `feedbacks`
--

DROP TABLE IF EXISTS `feedbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedbacks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `consultation_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `rating` int(11) NOT NULL COMMENT '1-5 stars',
  `comment` text DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `feedbacks_consultation_id_unique` (`consultation_id`),
  KEY `feedbacks_user_id_foreign` (`user_id`),
  CONSTRAINT `feedbacks_consultation_id_foreign` FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedbacks`
--

LOCK TABLES `feedbacks` WRITE;
/*!40000 ALTER TABLE `feedbacks` DISABLE KEYS */;
INSERT INTO `feedbacks` VALUES (1,3,11,5,'Penjelasan psikolog sangat empatik, terstruktur, dan rekomendasi manajemen stres langsung bisa diterapkan.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,4,17,5,'Ibu Hani sangat sabar mendengarkan cerita saya dan memberi panduan pernapasan praktis.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,5,13,5,'Rekomendasi manajemen jadwal konseling langsung bisa saya terapkan di minggu yang sama.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,7,35,5,'Konseling bersama Ibu Mumpuni terasa hangat dan penuh perspektif menenangkan.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,8,27,5,'Penjelasan sangat terstruktur dan mudah dipahami.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,9,24,5,'Terima kasih Ibu Siti atas panduan peregangan dan batas kerja sehatnya.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,12,8,5,'Sesi konseling sangat membantu dan komunikatif dalam menyusun langkah pemulihan harian.',0,'2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `feedbacks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_comments`
--

DROP TABLE IF EXISTS `forum_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `content` text NOT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `is_psikolog_answer` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forum_comments_post_id_foreign` (`post_id`),
  KEY `forum_comments_user_id_foreign` (`user_id`),
  KEY `forum_comments_parent_id_foreign` (`parent_id`),
  CONSTRAINT `forum_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `forum_comments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `forum_comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `forum_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `forum_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_comments`
--

LOCK TABLES `forum_comments` WRITE;
/*!40000 ALTER TABLE `forum_comments` DISABLE KEYS */;
INSERT INTO `forum_comments` VALUES (1,1,8,NULL,'Terima kasih penjelasannya Dok, teknik pernapasannya sangat membantu saat presentasi.',0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47'),(2,1,9,NULL,'Saya juga merasakan hal serupa dan merasa lebih tenang setelah membaca diskusi ini.',1,0,'2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `forum_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_posts`
--

DROP TABLE IF EXISTS `forum_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `topic_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `content` text NOT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `is_best_answer` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forum_posts_topic_id_foreign` (`topic_id`),
  KEY `forum_posts_user_id_foreign` (`user_id`),
  CONSTRAINT `forum_posts_topic_id_foreign` FOREIGN KEY (`topic_id`) REFERENCES `forum_topics` (`id`) ON DELETE CASCADE,
  CONSTRAINT `forum_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_posts`
--

LOCK TABLES `forum_posts` WRITE;
/*!40000 ALTER TABLE `forum_posts` DISABLE KEYS */;
INSERT INTO `forum_posts` VALUES (1,1,3,'Halo, respons cemas menjelang presentasi adalah sinyal alami tubuh. Coba teknik pernapasan 4-7-8 tiga menit sebelum tampil dan latihan grounding 5-4-3-2-1 agar sistem saraf lebih tenang.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,1,19,'Saya juga pernah mengalami hal serupa saat presentasi proyek semester. Latihan simulasi 2 kali dengan teman kelompok sangat membantu mengurangi gugup!',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,2,3,'Penting untuk menetapkan batasan jeda mikro setiap 90 menit kerja serta menyepakati waktu bebas gawai setelah jam kerja agar energi mental dapat pulih bertahap.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,2,24,'Setuju, mematikan notifikasi pekerjaan setelah jam 8 malam terbukti bikin tidur lebih nyenyak.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,3,3,'Langkah yang bagus! Anda dapat menerapkan blok waktu Pomodoro 25/5 dan evaluasi mingguan ringan setiap Minggu sore agar target akademik serta istirahat tetap seimbang.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,3,29,'Saya biasa menaruh jadwal deadline mingguan di kalender Minggu malam supaya tugas tidak menumpuk di akhir pekan.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,4,3,'Apabila rasa hampa dan hilangnya minat berlangsung lebih dari dua minggu hingga mengganggu aktivitas harian, segera ajak untuk berkonsultasi langsung dengan psikolog klinis guna asesmen dan pendampingan aman.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(8,4,32,'Terima kasih penjelasannya Dok, sangat membantu agar kami tahu kapan harus segera mendampingi teman ke konseling.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(9,5,4,'Pecah target responsi menjadi bagian kecil 30 menit lalu beri jeda hidrasi dan peregangan otot bahu agar fokus kembali stabil tanpa terjebak overthinking.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(10,5,19,'Semangat! Membuat checklist per sub-bab biasanya bikin target terlihat lebih realistis dan tenang.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(11,6,5,'Kolaborasi positif seperti sesi belajar berpasangan 45 menit dan berjalan kaki 20 menit sore hari sangat baik menjaga hormon endorfin dan kebersamaan tim.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(12,6,24,'Di kelas kami biasanya jadwalkan diskusi singkat 20 menit setelah kelas selesai agar progres tetap kompak.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(13,7,4,'Kurang tidur kronis menurunkan ambang regulasi stres secara drastis. Prioritaskan tidur inti minimal 6-7 jam malam ini dan kurangi kafein setelah pukul 15.00.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(14,7,29,'Jangan paksakan begadang terus menerus, tidur cukup justru bikin debugging dan penulisan jauh lebih cepat esok pagi.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(15,8,5,'Gunakan teknik kalimat berbasis perasaan (\"Saya merasa...\", bukan menyalahkan) serta pilih waktu berbicara santai setelah makan malam bersama.',0,1,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(16,8,32,'Sangat relate! Menjelaskan agenda mingguan di awal pekan cukup membantu orang tua memahami kesibukan kita.',0,0,'2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `forum_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_topics`
--

DROP TABLE IF EXISTS `forum_topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_topics` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `sentiment_label` varchar(50) DEFAULT NULL COMMENT 'Kategori sentimen otomatis topik forum oleh Naive Bayes',
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `views_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `forum_topics_slug_unique` (`slug`),
  KEY `forum_topics_user_id_foreign` (`user_id`),
  CONSTRAINT `forum_topics_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_topics`
--

LOCK TABLES `forum_topics` WRITE;
/*!40000 ALTER TABLE `forum_topics` DISABLE KEYS */;
INSERT INTO `forum_topics` VALUES (1,7,'Bagaimana cara mengatasi jantung berdebar dan kecemasan saat presentasi?','bagaimana-cara-mengatasi-jantung-berdebar-dan-kecemasan-saat-presentasi','Kecemasan','Saya sering merasa cemas berlebihan, overthinking, dan tangan berkeringat dingin ketika harus presentasi di depan kelas atau rapat kantor.','Kecemasan',0,1,0,32,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,8,'Cara memulihkan burnout akibat shift kerja panjang dan lembur proyek','cara-memulihkan-burnout-akibat-shift-kerja-panjang-dan-lembur-proyek','Karir','Belakangan beban kerja menumpuk dan lembur terus-menerus di Muara Badak membuat fisik kelelahan serta emosi mudah tersulut di rumah.','Stres Berat',0,0,0,140,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,9,'Mengatur jadwal harian agar kuliah dan organisasi mahasiswa tetap seimbang','mengatur-jadwal-harian-agar-kuliah-dan-organisasi-mahasiswa-tetap-seimbang','Pendidikan','Saya ingin menata rutinitas belajar harian, olahraga ringan pagi hari, dan manajemen waktu supaya perkembangan diri tetap optimal semester ini.','Umum/Stabil',0,0,0,115,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,10,'Kapan perasaan sedih berkepanjangan dan hampa perlu dikonsultasikan segera?','kapan-perasaan-sedih-berkepanjangan-dan-hampa-perlu-dikonsultasikan-segera','Depresi','Teman dekat saya hampir sebulan terakhir mengurung diri, kehilangan minat beraktivitas, menangis tiap malam, dan merasa putus asa terhadap masa depan.','Depresi/Mendesak',0,0,0,25,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,17,'Mengatasi rasa khawatir berlebihan menghadapi minggu responsi dan tugas besar','mengatasi-rasa-khawatir-berlebihan-menghadapi-minggu-responsi-dan-tugas-besar','Kecemasan','Menjelang evaluasi tugas besar, pikiran saya terus berputar memikirkan kemungkinan gagal hingga susah fokus membaca materi.','Kecemasan',0,0,0,84,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,13,'Menjaga motivasi belajar konsisten bersama teman satu kelompok kuliah','menjaga-motivasi-belajar-konsisten-bersama-teman-satu-kelompok-kuliah','Tips & Motivasi','Kami sedang menyusun rutinitas belajar mingguan dan olahraga sore ringan agar seluruh anggota kelompok tetap bugar selama semester berjalan.','Umum/Stabil',0,0,0,52,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,22,'Kelelahan fisik dan mental akibat kurang tidur menjelang tenggat laporan','kelelahan-fisik-dan-mental-akibat-kurang-tidur-menjelang-tenggat-laporan','Stres Berat','Sudah hampir seminggu tidur di bawah empat jam karena mengerjakan laporan dan praktikum bertumpuk hingga kepala terasa berat.','Stres Berat',0,0,0,151,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(8,35,'Tips membangun komunikasi sehat saat berdiskusi dengan keluarga di rumah','tips-membangun-komunikasi-sehat-saat-berdiskusi-dengan-keluarga-di-rumah','Hubungan','Sering terjadi salah paham kecil ketika menjelaskan kesibukan kuliah kepada orang tua di rumah, adakah cara komunikasi yang tenang?','Umum/Stabil',0,0,0,139,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(9,41,'Sering merasa cemas berlebihan dan sulit tidur di malam hari','mengatasi-overthinking-cemas-malam','Kecemasan','Akhir-akhir ini jantung terasa berdebar dan pikiran terus khawatir menjelang tidur malam.','Kecemasan',1,0,0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47'),(10,41,'Sulit menjaga komunikasi sehat dengan pasangan jarak jauh','komunikasi-hubungan-sering-bertengkar','Hubungan','Setiap kali ada salah paham kami mudah bertengkar dan cemburu berlebihan sehingga hubungan terasa melelahkan.','Stres Berat',0,0,0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47'),(11,41,'Mengalami burnout karena tekanan target pekerjaan kantor dan lembur','burnout-target-pekerjaan-kantor','Karir','Beban kerja menumpuk membuat fokus menurun dan sempat terpikir ingin resign karena kelelahan mental.','Stres Berat',1,0,0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47'),(12,41,'Tekanan tuntutan orang tua yang sering membandingkan dengan saudara','konflik-tuntutan-orang-tua-keluarga','Keluarga','Situasi di rumah terasa kaku saat berbicara dengan ayah dan ibu terkait pilihan hidup keluarga.','Stres Berat',1,0,0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47'),(13,41,'Berbagi tips menjaga kesehatan mental lewat journaling dan mindfulness pagi','tips-journaling-meditasi-pagi','Tips & Motivasi','Rutinitas menulis jurnal syukur serta latihan pernapasan selama sepuluh menit setiap pagi membantu menenangkan pikiran.','Umum/Stabil',0,0,0,0,'2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `forum_topics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_pengguna_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_pekerjaan_table',1),(4,'2024_01_02_000001_create_psikolog_table',1),(5,'2024_01_02_000002_create_jadwal_table',1),(6,'2024_01_02_000003_create_pemesanan_table',1),(7,'2024_01_02_000004_create_pembayaran_table',1),(8,'2024_01_02_000005_create_konsultasi_table',1),(9,'2024_01_02_000006_create_umpan_balik_table',1),(10,'2024_01_02_000007_create_topik_forum_table',1),(11,'2024_01_02_000008_create_postingan_forum_table',1),(12,'2024_01_02_000009_create_komentar_forum_table',1),(13,'2024_01_02_000010_create_artikel_table',1),(14,'2024_01_02_000011_create_laporan_table',1),(15,'2024_01_02_000012_create_pesan_chat_table',1),(16,'2024_01_02_000013_create_notifications_table',1),(17,'2024_01_02_000014_create_campaigns_table',1),(18,'2024_01_02_000015_add_profile_fields_to_users_table',1),(19,'2025_12_23_095630_create_personal_access_tokens_table',1),(20,'2026_12_02_000001_add_naive_bayes_ml_fields_to_bookings_and_forum_topics_table',1),(21,'2026_12_03_000001_create_moderation_logs_and_sensor_logs_tables',1),(22,'2026_12_24_000001_harden_schema_constraints_and_indexes',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `moderation_logs`
--

DROP TABLE IF EXISTS `moderation_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `moderation_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint(20) unsigned NOT NULL,
  `target_type` varchar(50) NOT NULL,
  `target_id` bigint(20) unsigned NOT NULL,
  `action` varchar(50) NOT NULL,
  `old_value` varchar(255) DEFAULT NULL,
  `new_value` varchar(255) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `moderation_logs_admin_id_foreign` (`admin_id`),
  KEY `moderation_logs_target_type_target_id_index` (`target_type`,`target_id`),
  KEY `moderation_logs_target_id_index` (`target_id`),
  KEY `moderation_logs_action_index` (`action`),
  CONSTRAINT `moderation_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `moderation_logs`
--

LOCK TABLES `moderation_logs` WRITE;
/*!40000 ALTER TABLE `moderation_logs` DISABLE KEYS */;
INSERT INTO `moderation_logs` VALUES (1,39,'forum_topic',9,'reclassify','Lainnya','Kecemasan','Klasifikasi baseline Multinomial Naive Bayes terverifikasi admin','2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `moderation_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `payment_code` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('transfer','ewallet','cash') DEFAULT NULL,
  `status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `proof_of_payment` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  UNIQUE KEY `payments_booking_id_unique` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'PAY-1EKW3JPSKB',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(2,2,'PAY-1FCQZLJ6OJ',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(3,3,'PAY-V8EEFXILLA',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(4,4,'PAY-VMKSOXZUXO',150000.00,'transfer','pending',NULL,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(5,5,'PAY-8DH5IGAFDV',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(6,6,'PAY-FTIARNVPEP',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(7,7,'PAY-M37FMVYFWO',150000.00,'transfer','paid',NULL,'2026-12-24 01:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(8,8,'PAY-GS6HXVS5ET',125000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(9,9,'PAY-6XVMSWCVYA',125000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(10,10,'PAY-FP0YEITC3W',125000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(11,11,'PAY-UIR5BIRWNS',175000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(12,12,'PAY-SOMRJMYWCY',175000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(13,13,'PAY-AHY45CJAYD',175000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(14,14,'PAY-WEIZPLOINW',135000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(15,15,'PAY-FV9JFQ7CEY',135000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(16,16,'PAY-OLGMAPHSI6',150000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43'),(17,17,'PAY-2DAMAUZIOT',175000.00,'transfer','paid',NULL,'2026-12-23 08:16:43','2026-12-24 08:16:43','2026-12-24 08:16:43');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `psikologs`
--

DROP TABLE IF EXISTS `psikologs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `psikologs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `str_number` varchar(255) NOT NULL COMMENT 'Nomor STR Psikolog',
  `specialization` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `education` text DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `experience_years` int(11) NOT NULL DEFAULT 0,
  `consultation_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `verification_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verified_at` timestamp NULL DEFAULT NULL,
  `str_document` varchar(255) DEFAULT NULL,
  `certificate_document` varchar(255) DEFAULT NULL,
  `average_rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `total_reviews` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `psikologs_str_number_unique` (`str_number`),
  UNIQUE KEY `psikologs_user_id_unique` (`user_id`),
  CONSTRAINT `psikologs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `psikologs`
--

LOCK TABLES `psikologs` WRITE;
/*!40000 ALTER TABLE `psikologs` DISABLE KEYS */;
INSERT INTO `psikologs` VALUES (1,3,'STR-PSI-2024001','Psikologi Klinis','Psikolog klinis dengan pengalaman 8 tahun menangani gangguan mood, depresi, stres kerja, dan kecemasan di Kutai Kartanegara menggunakan Cognitive Behavioral Therapy (CBT).','S2 Psikologi Klinis - Universitas Indonesia','CBT Practitioner Certificate, HIMPSI Klinis Aktif',8,150000.00,'verified','2026-12-24 08:16:31',NULL,NULL,5.00,1,'2026-12-24 08:16:31','2026-12-24 08:16:47'),(2,4,'STR-PSI-2024002','Psikologi Anak & Remaja','Berfokus pada perkembangan anak dan remaja, kesiapan belajar siswa, serta penanganan kecemasan akademik bekerja sama dengan sekolah-sekolah di Kutai Kartanegara.','S2 Psikologi Perkembangan - Universitas Airlangga','Certified Child & Adolescent Counselor',5,125000.00,'verified','2026-12-24 08:16:32',NULL,NULL,5.00,2,'2026-12-24 08:16:32','2026-12-24 08:16:47'),(3,5,'STR-PSI-2024003','Psikologi Keluarga','Pakar konseling keluarga, pranikah, dan pengasuhan anak untuk membantu keluarga muda membangun komunikasi yang sehat dan suportif.','S3 Psikologi Keluarga - Universitas Gadjah Mada','Certified Marriage & Family Therapist',10,175000.00,'verified','2026-12-24 08:16:32',NULL,NULL,5.00,3,'2026-12-24 08:16:32','2026-12-24 08:16:47'),(4,6,'STR-PSI-2024004','Psikologi Industri & Organisasi','Menangani burnout pekerja sektor industri, pertambangan, dan pegawai layanan publik di wilayah Kutai Kartanegara serta pembinaan resiliensi karier.','S2 Psikologi Profesi - Universitas Padjadjaran',NULL,6,135000.00,'verified','2026-12-24 08:16:33',NULL,NULL,5.00,1,'2026-12-24 08:16:33','2026-12-24 08:16:47'),(5,37,'STR-PSI-2024006','Psikologi Klinis','Menangani kecemasan dewasa, manajemen stres kerja, dan pemulihan burnout.','S2 Psikologi Klinis - Universitas Padjadjaran','Mindfulness-Based Stress Reduction Facilitator',6,140000.00,'verified','2026-12-24 08:16:45',NULL,NULL,4.70,0,'2026-12-24 08:16:45','2026-12-24 08:16:45'),(6,38,'STR-PSI-2024005','Psikologi Industri & Organisasi','Konseling karier, kesiapan kerja, serta keseimbangan kehidupan profesional.','S2 Psikologi Profesi - Universitas Airlangga','Industrial Organizational Assessment Specialist',7,135000.00,'verified','2026-12-24 08:16:45',NULL,NULL,4.60,0,'2026-12-24 08:16:45','2026-12-24 08:16:45'),(7,42,'STR-KUKAR-PENDING-01','Psikologi Klinis',NULL,NULL,NULL,4,125000.00,'pending',NULL,'str-documents/str-bagus-pending.pdf','certificates/cert-bagus-pending.pdf',0.00,0,'2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `psikologs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `report_type` varchar(255) NOT NULL COMMENT 'monthly, quarterly, annual',
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `total_consultations` int(11) NOT NULL DEFAULT 0,
  `total_users` int(11) NOT NULL DEFAULT 0,
  `total_psikologs` int(11) NOT NULL DEFAULT 0,
  `statistics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`statistics`)),
  `summary` text DEFAULT NULL,
  `status` enum('draft','sent') NOT NULL DEFAULT 'draft',
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reports_created_by_foreign` (`created_by`),
  CONSTRAINT `reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
INSERT INTO `reports` VALUES (1,1,'Laporan Ringkas Layanan Kesehatan Mental Desember 2026','monthly','2026-12-01','2026-12-24',8,31,6,'{\"consultations_by_type\":{\"online\":2,\"offline\":1,\"chat\":5},\"average_rating\":5}','Rekap awal integrasi layanan konseling, rekomendasi psikolog, dan komunitas Kutai Kathana.','sent','2026-12-24 08:16:47','2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedules`
--

DROP TABLE IF EXISTS `schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `psikolog_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `consultation_type` enum('online','offline','chat') NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `location` varchar(255) DEFAULT NULL COMMENT 'Untuk offline consultation',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedules_psikolog_id_foreign` (`psikolog_id`),
  CONSTRAINT `schedules_psikolog_id_foreign` FOREIGN KEY (`psikolog_id`) REFERENCES `psikologs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedules`
--

LOCK TABLES `schedules` WRITE;
/*!40000 ALTER TABLE `schedules` DISABLE KEYS */;
INSERT INTO `schedules` VALUES (1,1,'2026-12-25','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(2,1,'2026-12-25','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(3,1,'2026-12-25','14:00:00','15:00:00','offline',0,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:43'),(4,1,'2026-12-28','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(5,1,'2026-12-28','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(6,1,'2026-12-28','14:00:00','15:00:00','offline',0,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:43'),(7,1,'2026-12-29','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(8,1,'2026-12-29','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:43'),(9,1,'2026-12-29','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(10,1,'2026-12-30','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(11,1,'2026-12-30','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(12,1,'2026-12-30','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(13,1,'2026-12-31','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(14,1,'2026-12-31','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(15,1,'2026-12-31','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(16,1,'2027-01-01','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(17,1,'2027-01-01','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(18,1,'2027-01-01','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(19,1,'2027-01-04','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(20,1,'2027-01-04','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(21,1,'2027-01-04','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(22,1,'2027-01-05','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(23,1,'2027-01-05','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(24,1,'2027-01-05','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(25,1,'2027-01-06','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(26,1,'2027-01-06','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(27,1,'2027-01-06','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(28,1,'2027-01-07','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(29,1,'2027-01-07','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(30,1,'2027-01-07','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:31','2026-12-24 08:16:31'),(31,2,'2026-12-25','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:43'),(32,2,'2026-12-25','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:43'),(33,2,'2026-12-25','14:00:00','15:00:00','offline',0,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:43'),(34,2,'2026-12-28','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(35,2,'2026-12-28','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(36,2,'2026-12-28','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(37,2,'2026-12-29','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(38,2,'2026-12-29','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(39,2,'2026-12-29','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(40,2,'2026-12-30','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(41,2,'2026-12-30','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(42,2,'2026-12-30','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(43,2,'2026-12-31','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(44,2,'2026-12-31','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(45,2,'2026-12-31','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(46,2,'2027-01-01','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(47,2,'2027-01-01','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(48,2,'2027-01-01','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(49,2,'2027-01-04','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(50,2,'2027-01-04','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(51,2,'2027-01-04','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(52,2,'2027-01-05','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(53,2,'2027-01-05','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(54,2,'2027-01-05','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(55,2,'2027-01-06','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(56,2,'2027-01-06','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(57,2,'2027-01-06','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(58,2,'2027-01-07','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(59,2,'2027-01-07','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(60,2,'2027-01-07','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(61,3,'2026-12-25','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:43'),(62,3,'2026-12-25','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:43'),(63,3,'2026-12-25','14:00:00','15:00:00','offline',0,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:43'),(64,3,'2026-12-28','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:43'),(65,3,'2026-12-28','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(66,3,'2026-12-28','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(67,3,'2026-12-29','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(68,3,'2026-12-29','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(69,3,'2026-12-29','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(70,3,'2026-12-30','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(71,3,'2026-12-30','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(72,3,'2026-12-30','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(73,3,'2026-12-31','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(74,3,'2026-12-31','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(75,3,'2026-12-31','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(76,3,'2027-01-01','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(77,3,'2027-01-01','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(78,3,'2027-01-01','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(79,3,'2027-01-04','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(80,3,'2027-01-04','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(81,3,'2027-01-04','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(82,3,'2027-01-05','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(83,3,'2027-01-05','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(84,3,'2027-01-05','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(85,3,'2027-01-06','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(86,3,'2027-01-06','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(87,3,'2027-01-06','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(88,3,'2027-01-07','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(89,3,'2027-01-07','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(90,3,'2027-01-07','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:32','2026-12-24 08:16:32'),(91,4,'2026-12-25','09:00:00','10:00:00','chat',0,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:43'),(92,4,'2026-12-25','11:00:00','12:00:00','online',0,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:43'),(93,4,'2026-12-25','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(94,4,'2026-12-28','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(95,4,'2026-12-28','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(96,4,'2026-12-28','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(97,4,'2026-12-29','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(98,4,'2026-12-29','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(99,4,'2026-12-29','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(100,4,'2026-12-30','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(101,4,'2026-12-30','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(102,4,'2026-12-30','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(103,4,'2026-12-31','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(104,4,'2026-12-31','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(105,4,'2026-12-31','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(106,4,'2027-01-01','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(107,4,'2027-01-01','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(108,4,'2027-01-01','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(109,4,'2027-01-04','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(110,4,'2027-01-04','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(111,4,'2027-01-04','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(112,4,'2027-01-05','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(113,4,'2027-01-05','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(114,4,'2027-01-05','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(115,4,'2027-01-06','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(116,4,'2027-01-06','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(117,4,'2027-01-06','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(118,4,'2027-01-07','09:00:00','10:00:00','chat',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(119,4,'2027-01-07','11:00:00','12:00:00','online',1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(120,4,'2027-01-07','14:00:00','15:00:00','offline',1,'Klinik Kutai Kathana, Jl. Wolter Monginsidi, Tenggarong','2026-12-24 08:16:33','2026-12-24 08:16:33'),(121,1,'2026-12-26','09:00:00','10:00:00','online',1,NULL,'2026-12-24 08:16:44','2026-12-24 08:16:44'),(122,1,'2026-12-27','11:00:00','12:00:00','chat',1,NULL,'2026-12-24 08:16:44','2026-12-24 08:16:44'),(123,2,'2026-12-26','09:00:00','10:00:00','online',1,NULL,'2026-12-24 08:16:44','2026-12-24 08:16:44'),(124,2,'2026-12-27','11:00:00','12:00:00','offline',1,'RSUD AM Parikesit Tenggarong','2026-12-24 08:16:44','2026-12-24 08:16:44'),(125,3,'2026-12-26','09:00:00','10:00:00','offline',1,'RSUD AM Parikesit Tenggarong','2026-12-24 08:16:45','2026-12-24 08:16:45'),(126,5,'2026-12-26','09:00:00','10:00:00','offline',1,'RSUD AM Parikesit Tenggarong','2026-12-24 08:16:45','2026-12-24 08:16:45'),(127,5,'2026-12-27','11:00:00','12:00:00','chat',1,NULL,'2026-12-24 08:16:45','2026-12-24 08:16:45'),(128,6,'2026-12-26','09:00:00','10:00:00','online',1,NULL,'2026-12-24 08:16:45','2026-12-24 08:16:45');
/*!40000 ALTER TABLE `schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sensor_logs`
--

DROP TABLE IF EXISTS `sensor_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sensor_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` varchar(64) NOT NULL,
  `location` varchar(255) NOT NULL DEFAULT 'Ruang Konseling Kutai Kartanegara',
  `temperature_c` decimal(5,2) NOT NULL,
  `humidity_rh` decimal(5,2) NOT NULL,
  `status` enum('normal','warning','alert') NOT NULL DEFAULT 'normal',
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sensor_logs_device_id_index` (`device_id`),
  KEY `sensor_logs_status_index` (`status`),
  KEY `sensor_logs_recorded_at_index` (`recorded_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sensor_logs`
--

LOCK TABLES `sensor_logs` WRITE;
/*!40000 ALTER TABLE `sensor_logs` DISABLE KEYS */;
INSERT INTO `sensor_logs` VALUES (1,'ESP32-DHT22-R1','Ruang Konseling 1 Klinik Kukar',24.40,54.00,'normal','2026-12-24 08:01:47','2026-12-24 08:16:47','2026-12-24 08:16:47'),(2,'ESP32-DHT22-R2','Ruang Konseling 2 Klinik Kukar',30.80,70.50,'warning','2026-12-24 08:11:47','2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `sensor_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','psikolog','admin','pemerintah') NOT NULL DEFAULT 'user',
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `preferences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`preferences`)),
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Kutkatha','admin@kutkatha.com','2026-12-24 08:16:31','$2y$12$JhapCEuvHT3anAqWTuYUI.zN7G5SabiGBMiMP/gKlKRAMumRApmb.','admin','081254100001','Jl. KH. Ahmad Dahlan No. 12, Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(2,'Dinas Kesehatan Kab. Kutai Kartanegara','dinkes@kutkatha.com','2026-12-24 08:16:31','$2y$12$Yn.CxLv08jJWAIRuv326BOzI/vaVpqhXmSXUUCgosNWfLn1OUpeOe','pemerintah','0541661234','Jl. Wolter Monginsidi No. 1, Timbau, Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(3,'Muhammad Anantha Mahardika, M.Psi','anantha@kutkatha.com','2026-12-24 08:16:31','$2y$12$cfBA84i4SC4U9JU9FvD0LeKQ9fp1vO5NAw4dHXf33VEF2wNFd.0yC','psikolog','081254101001','Jl. Robert Wolter Monginsidi, Timbau, Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:31','2026-12-24 08:16:31'),(4,'Hani Nadia Hendra, M.Psi','hani@kutkatha.com','2026-12-24 08:16:32','$2y$12$1VpiJM9ti5ptOHVTbfpyt.Ju54MdQ8zeDE.RfgYgnpqcsqwYG2KiO','psikolog','081254101002','Jl. Patin No. 18, Melayu, Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(5,'Mumpuni Nur Idzati, M.Psi','mumpuni@kutkatha.com','2026-12-24 08:16:32','$2y$12$EEW0UysT2jVLjwKSbJp/OuL.uCn7k7cH8r8eIZvSl.sPLlIK3uA.6','psikolog','081254101003','Jl. Kartini No. 7, Loa Ipuh, Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:32','2026-12-24 08:16:32'),(6,'Siti Rahmawati, M.Psi','siti.rahma@kutkatha.com','2026-12-24 08:16:33','$2y$12$Re5Rhsv5O3VCMlncoujbeuFHoer6anhnonwHe1sTkyIa4QL9cJ9/S','psikolog','081254101004','Jl. Mulawarman No. 45, Tenggarong Seberang, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(7,'Anantha Mahardika','dika@kutkatha.com','2026-12-24 08:16:33','$2y$12$yDLixp.wmDAfpG/jQ9EaE.CBK30CIjqR9nV/ouWIYvesqU7RwqpT.','user','081254200001','Kelurahan Timbau, Kec. Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(8,'Hani Nadia Hendra','nadia@kutkatha.com','2026-12-24 08:16:33','$2y$12$6pnRsjOrq3Trf7M0AuN69Ol6BvIlH8qKAmCZLERrMtHZ5F4mNUya6','user','081254200002','Desa Loa Janan Ulu, Kec. Loa Janan, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:33','2026-12-24 08:16:33'),(9,'Rizky Ramadhan','rizky@kutkatha.com','2026-12-24 08:16:34','$2y$12$vUVk6NU5ERfqGTYGn8fojeghz3uHh5/RHmzetscwBZOUIK9r3eY4u','user','081254200003','Desa Manunggal Jaya, Kec. Tenggarong Seberang, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:34','2026-12-24 08:16:34'),(10,'Putri Wulandari','putri@kutkatha.com','2026-12-24 08:16:34','$2y$12$r2HInbqFMTQzXPDLR7YKIu87WEssNnqnCmTsNW3g3ftAgXJImzKti','user','081254200004','Kelurahan Kuala Samboja, Kec. Samboja, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:34','2026-12-24 08:16:34'),(11,'Budi Santoso','budi@kutkatha.com','2026-12-24 08:16:34','$2y$12$fjGMJff23nT7gGgg40FbNOnUeHC5PX9yJN39sJg7qTOq3TGdA0jUG','user','081254200005','Desa Badak Baru, Kec. Muara Badak, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:34','2026-12-24 08:16:34'),(12,'Aisyah Maharani','aisyah@kutkatha.com','2026-12-24 08:16:35','$2y$12$TH.RqZPugMfMeC9KmRlEzOJ07deqZBOm5mu.OE1HRsmdj079M5vAe','user','081254200006','Kelurahan Sangasanga Dalam, Kec. Sangasanga, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:35','2026-12-24 08:16:35'),(13,'Azhar Khairu Hafidz','azhar@kutkatha.com','2026-12-24 08:16:35','$2y$12$YJBOrMkjrfzPFNV59813W.hJu0LKfGxLPYRI2ztRRjw8DUezti4gS','user','081254200007','Kec. Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:35','2026-12-24 08:16:35'),(14,'Nashrullah Al Himni Rusydi','nashrullah@kutkatha.com','2026-12-24 08:16:35','$2y$12$2qJkm3WNoXIot7MDk09mpujTWVvJQTb/biEHxDrEqq76SSeRi3G2m','user','081254200008','Kec. Loa Janan, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:35','2026-12-24 08:16:35'),(15,'Aziz Faturrahman Anwar','aziz@kutkatha.com','2026-12-24 08:16:36','$2y$12$.FxtvA4o9Y4tec9SDkf6Mu9CaqWPTkxYLaCBGr/TFh8cVrG22Wc.a','user','081254200009','Kec. Tenggarong Seberang, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:36','2026-12-24 08:16:36'),(16,'Muhammad Arkan Farrel Rizky','arkan@kutkatha.com','2026-12-24 08:16:36','$2y$12$ZTD6ifaLUCG5kN/3.jXDFO2chAkZe/FpveZzTQ/XryQO2z5b1GqlC','user','081254200010','Kec. Samboja, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:36','2026-12-24 08:16:36'),(17,'Salsabila Rahmadina','salsabila.r@kutkatha.com','2026-12-24 08:16:37','$2y$12$jtgAXns8FVJk5T9eiZRYaOzDfL8xCcDkaIyVXg9ZmqYUd74TJEAAq','user','081254200011','Kec. Muara Badak, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:37','2026-12-24 08:16:37'),(18,'Edliza Belvaedria Annoor','edliza@kutkatha.com','2026-12-24 08:16:37','$2y$12$e0kQ3PWzwlJ49kZTY.5pRuVpg5XWLRQ5hvd7LvREehHgDtQQHCuSG','user','081254200012','Kec. Sangasanga, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:37','2026-12-24 08:16:37'),(19,'Reifa Dhea Safitri','reifa@kutkatha.com','2026-12-24 08:16:37','$2y$12$Ye7ENGDF3uo/OXlbBufXGO2g1LiGxL7hlOb/A5yUr2YR4VKMNNj76','user','081254200013','Kec. Loa Kulu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:37','2026-12-24 08:16:37'),(20,'Salwa Nafisah','salwa@kutkatha.com','2026-12-24 08:16:38','$2y$12$N5qUjOijUqtSusCJyHw5QOM/y0d3aQhQKMrmi8sPaaXlX.z.A0gs.','user','081254200014','Kec. Anggana, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:38','2026-12-24 08:16:38'),(21,'Nabillah Nuraini Putri','nabillah@kutkatha.com','2026-12-24 08:16:38','$2y$12$eklr6TkzhRMD4CRr74ib.umfOuz5qLD5abwxMQ3A173IXuGGsNJrK','user','081254200015','Kec. Sebulu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:38','2026-12-24 08:16:38'),(22,'Michael Eluzai Situmorang','michael@kutkatha.com','2026-12-24 08:16:38','$2y$12$Ga0pjk1dFOydUXuWvtR9z.krZFDmKXlP1mr05pUjYlSNtG0b69AvK','user','081254200016','Kec. Marangkayu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:38','2026-12-24 08:16:38'),(23,'M. Afif Khadafi','afif@kutkatha.com','2026-12-24 08:16:39','$2y$12$1GHE8uFsf.VR.cwKkGMu6uO3VRckwdHpOWKqZP8myALzGM7FwibSq','user','081254200017','Kec. Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:39','2026-12-24 08:16:39'),(24,'Alvin Estu Ananta','alvin@kutkatha.com','2026-12-24 08:16:39','$2y$12$fprMz/DZNoDuzCIDbhV7PupsfaOXiXjXB/gkIXpQaZEMS6E3KdDYu','user','081254200018','Kec. Loa Janan, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:39','2026-12-24 08:16:39'),(25,'Salsabila Putri','salsabila.p@kutkatha.com','2026-12-24 08:16:39','$2y$12$e8yWq9dcqPsWA8EvPzM2NelIhYmre0tMVkj/P4YuY.Q6QDD3SJ/eq','user','081254200019','Kec. Tenggarong Seberang, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:39','2026-12-24 08:16:39'),(26,'Ahmad Ammar Salas','ammar@kutkatha.com','2026-12-24 08:16:40','$2y$12$cqIVPUZrRfo4wbMELkVoieuK7ClXU.t0tg3U8e/q5btLbp.XPw/Ha','user','081254200020','Kec. Samboja, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:40','2026-12-24 08:16:40'),(27,'Muhammad Fikri Putra Siswoyo','fikri@kutkatha.com','2026-12-24 08:16:40','$2y$12$Z2/imm20B3nSmHgIn.Q1IODvOrTo.E/Ji/GVOuxDAAFoGLd2jg6oi','user','081254200021','Kec. Muara Badak, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:40','2026-12-24 08:16:40'),(28,'Agri Pratama','agri@kutkatha.com','2026-12-24 08:16:40','$2y$12$698yCGO70RUMrS166Gnqq.Lw7jLyo.wUGp/SjxN9F2uoc7wk0IWwG','user','081254200022','Kec. Sangasanga, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:40','2026-12-24 08:16:40'),(29,'Vidia Ayu Syakila','vidia@kutkatha.com','2026-12-24 08:16:41','$2y$12$yfIQg2wUMPjEcJP9tL6BM.EBRZRJdhaAVH3iW/49KMSC4TUokdSu.','user','081254200023','Kec. Loa Kulu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:41','2026-12-24 08:16:41'),(30,'Muhammad Fadhil Athallah','fadhil@kutkatha.com','2026-12-24 08:16:41','$2y$12$PYxhCp/.khFBHd2K4dtS9O2mQTmi8OhKsDUYurnp/iwdgyuIpaJ7W','user','081254200024','Kec. Anggana, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:41','2026-12-24 08:16:41'),(31,'H. Eben Haezer Thonak','eben@kutkatha.com','2026-12-24 08:16:41','$2y$12$7.V83w4baWKyXukfth8nOe0lhSXWKp05EXQH9LBWSvWixtzXipdaO','user','081254200025','Kec. Sebulu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:41','2026-12-24 08:16:41'),(32,'Riris Margaretha Nainggolan','riris@kutkatha.com','2026-12-24 08:16:42','$2y$12$oDjEprGlNFCW/m8mJamPYOg86wI3lSZ7pvt8FxjBXuqNmHZScPUJ6','user','081254200026','Kec. Marangkayu, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:42','2026-12-24 08:16:42'),(33,'Sabit Mugni','sabit@kutkatha.com','2026-12-24 08:16:42','$2y$12$Na1p8gSrydbrB.qEq2srXe.yZovu5nMaMJiERlEa4g.Oe3u8iyg42','user','081254200027','Kec. Tenggarong, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:42','2026-12-24 08:16:42'),(34,'Muhammad Sheva Dithrie Fayyadh','sheva@kutkatha.com','2026-12-24 08:16:42','$2y$12$gG8EOpFEiAWdyg4f01M4GOj9HSlwTF95bCL0NrOXeWTX3qjIMZST.','user','081254200028','Kec. Loa Janan, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:42','2026-12-24 08:16:42'),(35,'Nadine Korintia Situngkir','nadine@kutkatha.com','2026-12-24 08:16:43','$2y$12$K8zne41uaXcjHCp7mbk6neFy.V3OL.G2mxddB.JX3VE6LOJvSp0L6','user','081254200029','Kec. Tenggarong Seberang, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(36,'Nazma Nabilla Taufik','nazma@kutkatha.com','2026-12-24 08:16:43','$2y$12$9lSy43kltRWD/KS23Ofm3.zkSV8y2b3/GU4w8xtUGVMFod6WNXf5.','user','081254200030','Kec. Samboja, Kutai Kartanegara',NULL,NULL,1,NULL,'2026-12-24 08:16:43','2026-12-24 08:16:43'),(37,'Dr. Sari Wijaya, M.Psi','sari.klinis@kutkatha.com','2026-12-24 08:16:45','$2y$12$Edml6riwVspcsET96ZXBiOI5waLlgAJSpqxFq6I6l09YRK1jlicZu','psikolog','08125550004','Kutai Kartanegara, Kalimantan Timur',NULL,NULL,1,NULL,'2026-12-24 08:16:45','2026-12-24 08:16:45'),(38,'Budi Santoso, M.Psi','budi.industri@kutkatha.com','2026-12-24 08:16:45','$2y$12$IF9qLVwnzCAeLRkZdtfwJOWFC8VfKOlNIGtNFTz5swwMekyW0rgja','psikolog','08125550005','Kutai Kartanegara, Kalimantan Timur',NULL,NULL,1,NULL,'2026-12-24 08:16:45','2026-12-24 08:16:45'),(39,'Mumpuni Nur Idzati (Admin)','admin.tyas@kutkatha.com',NULL,'$2y$12$HAGZA41rbVc3hVE9omJxcuRix.0PVTyRnIz.AZTl2s4v27ES8BG/q','admin',NULL,NULL,NULL,NULL,1,NULL,'2026-12-24 08:16:46','2026-12-24 08:16:46'),(40,'Dinas Kesehatan Kutai Kartanegara','pemerintah@kutkatha.com',NULL,'$2y$12$O6cimuSI.Yb34NViaqFStOQjBmlBqQKLjQTzHbkX/D04ctKRZPmhi','pemerintah',NULL,NULL,NULL,NULL,1,NULL,'2026-12-24 08:16:46','2026-12-24 08:16:46'),(41,'Siti Aminah','siti.warga@kutkatha.com',NULL,'$2y$12$IGg7NwJBMoGp1m0DYT.Z.uYSCqfz29OKe7mGOJlJ7ON53855Fa98i','user',NULL,NULL,NULL,NULL,1,NULL,'2026-12-24 08:16:46','2026-12-24 08:16:46'),(42,'dr. Bagus Pratama, M.Psi','calon.psikolog@kutkatha.com',NULL,'$2y$12$oj17CP70EBPBoGszdmVixutoBt3FtjTV.lvWShHVmlr7IzPqsS.0O','psikolog',NULL,NULL,NULL,NULL,1,NULL,'2026-12-24 08:16:47','2026-12-24 08:16:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'kutkatha'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24 22:17:47
