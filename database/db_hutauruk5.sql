/*
SQLyog Enterprise v10.42 
MySQL - 5.5.5-10.4.32-MariaDB : Database - db_digital_desa_taput
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
-- CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_digital_desa_taput` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

-- USE `db_digital_desa_taput`;

/*Table structure for table `apbd_categories` */

DROP TABLE IF EXISTS `apbd_categories`;

CREATE TABLE `apbd_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `jenis_chart_id` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jenis_chart_id` (`jenis_chart_id`),
  CONSTRAINT `apbd_categories_ibfk_1` FOREIGN KEY (`jenis_chart_id`) REFERENCES `ref_jenis_chart` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_categories` */

insert  into `apbd_categories`(`id`,`name`,`jenis_chart_id`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Pendapatan',1,NULL,NULL,NULL,NULL,1),(2,'Penerimaan',1,NULL,NULL,NULL,NULL,1),(3,'Surplus/Defisit',1,NULL,NULL,NULL,NULL,1),(4,'Belanja',1,NULL,NULL,NULL,NULL,1),(5,'Pengeluaran',1,NULL,NULL,NULL,NULL,1);

/*Table structure for table `apbd_detail_categories` */

DROP TABLE IF EXISTS `apbd_detail_categories`;

CREATE TABLE `apbd_detail_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `apbd_detail_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `apbd_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_detail_categories` */

insert  into `apbd_detail_categories`(`id`,`name`,`category_id`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Pendapatan Asli Desa',1,NULL,NULL,NULL,NULL,1),(2,'Pendapatan Transfer Desa',1,NULL,NULL,NULL,NULL,1),(3,'Pendapatan Lain-Lain',1,NULL,NULL,NULL,NULL,1),(4,'Penyelenggaraan Pemerintahan Desa',4,NULL,NULL,NULL,NULL,1),(5,'Pelaksanaan Pembangunan Desa',4,NULL,NULL,NULL,NULL,1),(6,'Pembinaan Kemasyarakatan Desa',4,NULL,NULL,NULL,NULL,1),(7,'Pemberdayaan Masyarakat Desa',4,NULL,NULL,NULL,NULL,1),(9,'Penanggulangan Bencana, Keadaan Darurat, dan Keadaan Mendesak Desa',4,NULL,NULL,NULL,NULL,1);

/*Table structure for table `apbd_recapitulations` */

DROP TABLE IF EXISTS `apbd_recapitulations`;

CREATE TABLE `apbd_recapitulations` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) NOT NULL,
  `value` double NOT NULL,
  `config_year` int(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `detail_category_id` (`category_id`),
  CONSTRAINT `apbd_recapitulations_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `apbd_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_recapitulations` */

insert  into `apbd_recapitulations`(`id`,`category_id`,`value`,`config_year`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,1,2000000000,2025,NULL,NULL,NULL,NULL,1),(2,2,1800000000,2025,NULL,NULL,NULL,NULL,1),(3,3,800000000,2025,NULL,NULL,NULL,NULL,1),(4,4,0,2025,NULL,NULL,NULL,NULL,1),(5,5,0,2025,NULL,NULL,NULL,NULL,1);

/*Table structure for table `apbd_transactions` */

DROP TABLE IF EXISTS `apbd_transactions`;

CREATE TABLE `apbd_transactions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(20) NOT NULL,
  `detail_categori_id` bigint(20) NOT NULL,
  `description` varchar(255) NOT NULL,
  `cost_plan` double DEFAULT NULL,
  `cost_realization` double NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `detail_categori_id` (`detail_categori_id`),
  CONSTRAINT `apbd_transactions_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `apbd_transactions_ibfk_2` FOREIGN KEY (`detail_categori_id`) REFERENCES `apbd_detail_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `apbd_transactions` */

insert  into `apbd_transactions`(`id`,`config_year`,`detail_categori_id`,`description`,`cost_plan`,`cost_realization`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (2,2025,1,'Pendapatan Asli Desa',0,0,1,1,'2025-07-04 03:14:11','2025-07-04 03:14:11',NULL),(3,2025,2,'Pendapatan Transfer',0,0,1,1,'2025-07-04 03:14:11','2025-07-04 03:14:11',NULL),(4,2025,3,'Pendapatan Lain-Lain',0,0,1,1,'2025-07-04 03:14:11','2025-07-04 03:14:11',NULL),(5,2025,4,'Penyelenggaraan Pemerintahan Desa',192898636,311127037,1,1,'2025-07-04 07:09:11','2025-07-04 07:09:11',NULL),(6,2025,5,'Pelaksanaan Pembangunan Desa',192898636,192898636,1,1,'2025-07-04 07:09:11','2025-07-04 07:09:11',NULL),(7,2025,6,'Pembinaan Kemasyarakatan Desa',114999945,114999945,1,1,'2025-07-04 07:09:11','2025-07-04 07:09:11',NULL),(8,2025,7,'Pemberdayaan Masyarakat Desa',197500000,197500000,1,1,'2025-07-04 07:09:11','2025-07-04 07:09:11',NULL),(9,2025,9,'Penanggulangan Bencana, Keadaan Darurat, dan Keadaan Mendesak Desa',115100000,115100000,1,1,'2025-07-04 07:09:11','2025-07-04 07:09:11',NULL);

/*Table structure for table `demography_categories` */

DROP TABLE IF EXISTS `demography_categories`;

CREATE TABLE `demography_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `jenis_chart_id` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_categories` */

insert  into `demography_categories`(`id`,`name`,`jenis_chart_id`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Rekapitulasi Berdasarkan Kelompok Umur',0,NULL,NULL,NULL,NULL,1),(2,'Rekapitulasi Berdasarkan Dusun',1,NULL,NULL,NULL,NULL,1),(3,'Rekapitulasi Berdasarkan Pendidikan',1,NULL,NULL,NULL,NULL,1),(4,'Rekapitulasi Berdasarkan Pekerjaan',2,NULL,NULL,NULL,NULL,1),(5,'Rekapitulasi Berdasarkan Wajib Pilih',0,NULL,NULL,NULL,NULL,1),(6,'Rekapitulasi Berdasarkan Perkawinan ',1,NULL,NULL,NULL,NULL,1),(7,'Rekapitulasi Berdasarkan Agama',2,NULL,NULL,NULL,NULL,1),(8,'Rekapitulasi Jumlah Penduduk',5,NULL,NULL,NULL,NULL,1);

/*Table structure for table `demography_detail_categories` */

DROP TABLE IF EXISTS `demography_detail_categories`;

CREATE TABLE `demography_detail_categories` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `demography_detail_categories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `demography_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_detail_categories` */

insert  into `demography_detail_categories`(`id`,`name`,`category_id`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Jumlah Penduduk [KK]',8,NULL,NULL,NULL,NULL,1),(2,'Kepala Keluarga Laki-Laki',8,NULL,NULL,NULL,NULL,1),(3,'Kepala Keluarga Perempuan',8,NULL,NULL,NULL,NULL,1),(4,'Jumlah Jiwa ',8,NULL,NULL,NULL,NULL,1),(5,'Jumlah Laki-Laki [Jiwa]',8,NULL,NULL,NULL,NULL,1),(6,'Jumlah Perempuan [Jiwa]',8,NULL,NULL,NULL,NULL,1),(7,'Dusun I Saroha',2,NULL,NULL,NULL,NULL,1),(10,'Dusun II Satahi',2,NULL,NULL,NULL,NULL,1),(13,'Dusun III Saurdot',2,NULL,NULL,NULL,NULL,1),(19,'Pelajar/Mahasiswa',4,NULL,NULL,NULL,NULL,1),(20,'Mengurus Rumah Tangga',4,NULL,NULL,NULL,NULL,1),(21,'Belum/Tidak Bekerja',4,NULL,NULL,NULL,NULL,1),(22,'Karya Swasta',4,NULL,NULL,NULL,NULL,1),(23,'Nelayan/Perikanan',4,NULL,NULL,NULL,NULL,1),(24,'Petani/Pekebun',4,NULL,NULL,NULL,NULL,1),(25,'Wiraswasta',4,NULL,NULL,NULL,NULL,1);

/*Table structure for table `demography_recapitulation` */

DROP TABLE IF EXISTS `demography_recapitulation`;

CREATE TABLE `demography_recapitulation` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `detail_category_id` bigint(20) NOT NULL,
  `value` double NOT NULL,
  `keterangan_singkat` varchar(255) DEFAULT NULL,
  `config_year` int(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `detail_category_id` (`detail_category_id`),
  CONSTRAINT `demography_recapitulation_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `demography_recapitulation_ibfk_2` FOREIGN KEY (`detail_category_id`) REFERENCES `demography_detail_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `demography_recapitulation` */

insert  into `demography_recapitulation`(`id`,`detail_category_id`,`value`,`keterangan_singkat`,`config_year`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (4,7,100,NULL,2025,NULL,NULL,NULL,NULL,1),(5,10,120,NULL,2025,NULL,NULL,NULL,NULL,1),(6,13,150,NULL,2025,NULL,NULL,NULL,NULL,1),(7,19,18,NULL,2025,NULL,NULL,NULL,NULL,1),(8,20,21,NULL,2025,NULL,NULL,NULL,NULL,1),(9,21,30,NULL,2025,NULL,NULL,NULL,NULL,1),(10,22,40,NULL,2025,NULL,NULL,NULL,NULL,1),(12,23,39,NULL,2025,NULL,NULL,NULL,NULL,1),(14,24,28,NULL,2025,NULL,NULL,NULL,NULL,NULL),(15,25,25,NULL,2025,NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `front_news` */

DROP TABLE IF EXISTS `front_news`;

CREATE TABLE `front_news` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(500) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(500) NOT NULL,
  `news_category_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_news` */

insert  into `front_news`(`id`,`title`,`description`,`image`,`news_category_id`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (3,'Desa Hutauruk Tarutung Fokus Benahi Infrastruktur Pertanian','<p><strong>TAPANULI UTARA - Desa Hutauruk, Kecamatan Tarutung, Tapanuli Utara sedang memfokuskan pengunaan dana desa untuk pembenahan infrastruktur pertanian.&nbsp;</strong></p>\r\n\r\n<p>Kepala Desa Hutauruk mengatakan, dalam beberapa tahun terakhir sejak tahun 2016 lalu, pihaknya sedang membangun infrastruktur menuju lokasi lahan pertanian di kawasan Aek Siarga Manuk di desa tersebut.&nbsp;</p>\r\n\r\n<p>Saat ini, sambungnya, pihaknya sedang membuat dek atau tanggul pembatas lahan pertanian dengan aek (sungai-red) Siarga Manuk.&nbsp;</p>\r\n\r\n<p>&quot;Selama ini, tanggul alami pembatas lahan pertanian dengan sungai sering jebol ketika debit air naik pada saat musim hujan.Ketika jebol, tanaman di lahan seluas puluhan hektare pun terancam gagal panen. Makanya kita membuat dek tanggul aek siarga manuk ini,&quot; kata Sihar.</p>\r\n\r\n<p>Ia menjelaskan, jika tanggul pembatas sungai dan lahan pertanian sudah selesai, proyek itu selanjutnya ditarget menjadi jalan usaha tani dengan panjang sekitar 600 meter lebih. Nantinya, akan dibuat dek di sisi sebelah lahan pertanian dan selanjutnya merabat beton jalan tanah yang diapit dek.</p>\r\n\r\n<p>&quot;Masyarakat pemilik lahan kita harapkan membantu dengan memberikan sedikit lahannya untuk jalan. Karena dengan jalan usaha tani nantinya, akan memudahkan warga menuju lokasi pertanian dan juga mengangkut hasil pertaniannya,&quot; ucapnya.</p>\r\n\r\n<p>Sihar juga mengatakan, jika infrastruktur pertanian di Siarga Manuk sedang dibenahi melalui dana desa, maka pihaknya mengharapkan Pemkab Taput membantu pembuatan saluran irigasi untuk mengairi lahan pertanian di kawasan parbinongan yang ada di desa tersebut.&nbsp;</p>\r\n\r\n<p>&quot;Sebelumnya, pengairan lahan pertanian parbinongan dengan luas sekitar dua puluhan hektare itu bersumber dari sungai Sigeaon. Namun saat ini kondisi dasar sungai sudah lebih rendah dari permukaan lahan pertanian,&quot; terangnya.</p>\r\n\r\n<p>Dijelaskannya, dengan hanya mengharapkan air hujan, membuat lahan parbinongan tidak lagi maksimal dalam memprodukai hasil pertanian.</p>\r\n\r\n<p>&quot;Karena itu, pada saat Musrenbang di Tarurung, kita mengusulkan agar Pemkab membangun jaringan irigasi ke persawahan parbinongan dari sumber air Partobuan. Harapan kita, usulan itu dapat terealisasi tahun depan,&quot; katanya.&nbsp;</p>','1751426385.jpg',1,'2025-05-13 20:45:16','2025-07-02 03:19:45',NULL,NULL,1),(6,'Program Sadar Administrasi Kependudukan Dengan Desa Hutauruk','<p>SIPOHOLON, 24 JUNI 2025</p>\r\n\r\n<p>Dnas Kepedudukan dan pencatatn sipil (Disdukcapil) kabupaten Tapauli Utara kembali melaksanakan program Sadar Administrasi Kepedudukan (Adminduk) di Desa Hutauruk, Kecamatan Sipoholon pada tanggal 24 Juni 2025. kegiata ini dilaksanakan bekerjasama dengan Pemerintah Desa Hutauruk dan PKK setempat.</p>\r\n\r\n<p>Program ini bertujuan untuk meningkatkan kesadaran masyarakat akan pentingnya memiliki dokumen kependudukan yang lengkap dan akurat seperti Kartu Identitas Kependudukan (KIA), Akta Kelahiran, da Kartu Keluarga, serta melakukan perekaman. dalam kegiata ini, Disdukcapil juga menyerahkan dokumen kependudukan secara simbolis kepada masyarakat, termasuk kepada pelajar dan orang tua.</p>\r\n\r\n<p>Perwakilan Disdukcapil juga mengajak seluruh masyarakat untuk terus memperbaharui data kepedudukan agar pelayanan publik dapat berjalan lebih baik dan tepat sasaran. pelayanan ini diberikan secara gratis, sebagai bagian dari upaya pemerintah mewujudkan tertib administrasi kependudukan di seluruh wilayah kabupaten Tapanuli Utara.</p>\r\n\r\n<p>kegiatan ini disambut antusias oleh warga yang hadir. tampak pula kader PKK desa turut serta dalam mendampingi proses pelayanan, meunjukkan kolaborasi yang baik antara pemerintah daerah dan desa dalam mendukung program nasional ini.</p>','1751427756.jpg',2,'2025-07-02 03:29:10','2025-07-02 03:42:36',NULL,NULL,1),(7,'Pemdes Hutauruk Salurkan BLT DANA DESA Tahap I Tahun 2024,Terhadap 45 Warga KPM','<p>Pemerintah Desa Hutauruk,Kec Tarutung,Kab Tapanuli Utara,Provinsi Sumatera Utara realisasikan pemberian program Bantuan Langsung Tunai (BLT) Dana Desa tahun 2024 tahap I terhadap 45 warga (KPM) oleh Kepala desa Indra Hutauruk didampingi beberapa petugas perangkat desa disaksikan Bhabinkamtibmas Bripka Wesly MS Rajagukguk dan Babinsa Sertu R.D Hutagalung.Kamis;14 juni 2024 bertempat Dikantor desa Hutauruk.</p>\r\n\r\n<p>&ldquo;Pada kesempatannya Kepala Desa Hutauruk,Indra Hutauruk menerangkan pemberian program BLT Dana Desa tahun 2024 ini diserahkan untuk 45 KK KPM yang berada dari tiga dusun di wilayah Desa Hutauruk.</p>\r\n\r\n<p>Kini pemberian program BLT ini bertujuan untuk membantu keluarga penerima manfaat (KPM) yang terdampak ekonomi.</p>\r\n\r\n<p>Dan setiap KPM akan menerima bantuan sebesar Rp 300 ribu perbulan,selama 12 bulan.</p>\r\n\r\n<p>&ldquo;Penyaluran BLT ini dilaksanakan sesuai hasil musdes dan setelah melihat kondisi perekonomian dan sosial masyarakat desa yang membutuhkan.</p>\r\n\r\n<p>Kami pemdes sangat berharap bantuan ini dapat digunakan dengan bijak oleh keluarga penerima manfaat untuk kebutuhan sehari-hari.</p>\r\n\r\n<p>Lalu BLT Dana Desa tahun 2024 ini dapat membantu masyarakat desa Hutauruk untuk memenuhi kebutuhan sehari-hari dan meningkatkan taraf hidup mereka.</p>\r\n\r\n<p>Pemerintah Desa Hutauruk juga berkomitmen untuk terus melakukan program-program yang bermanfaat bagi masyarakat setempat.</p>\r\n\r\n<p>&ldquo;Pelaksanaan program pemberian BLT Dana Desa tahun 2024 tahap I desa Hutauruk turut mendapatkan apresiasi dari beberapa masyarakat setempat dengan mengungkapkan rasa terima kasihnya kepada Kepala desa dan perangkat desa hutauruk.</p>\r\n\r\n<p>Masyarakat desa juga mengutarakan bahwa sejak kepemimpinan Kepala desa Indra Hutauruk,pelayanan pemerintah Desa Hutauruk terhadap masyarakat selalu lancar dan baik dengan penuh perhatian.</p>\r\n\r\n<p>&ldquo;Maka untuk itu kami warga desa sangat berterima kasih kepada pemerintah desa yang telah memberikan bantuan ini.</p>\r\n\r\n<p>Bantuan BLT yang kami terima ini akan dimanfaatkan dengan baik,bagi keluarga kami,&rdquo;ungkap warga. (Amir Hutabarat)</p>','1751427052.jpg',1,'2025-07-02 03:30:52','2025-07-02 03:30:52',NULL,NULL,1);

/*Table structure for table `front_news_categories` */

DROP TABLE IF EXISTS `front_news_categories`;

CREATE TABLE `front_news_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_news_categories` */

insert  into `front_news_categories`(`id`,`name`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Berita Desa','2025-05-14 03:47:12','2025-05-14 03:47:14',1,1,1),(2,'Kegiatan PKK','2025-05-14 06:47:41','2025-05-14 06:47:43',1,1,1);

/*Table structure for table `front_organizations` */

DROP TABLE IF EXISTS `front_organizations`;

CREATE TABLE `front_organizations` (
  `id` bigint(20) unsigned zerofill NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_organizations` */

/*Table structure for table `front_pengaduan` */

DROP TABLE IF EXISTS `front_pengaduan`;

CREATE TABLE `front_pengaduan` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `layanan_id` bigint(20) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `front_pengaduan` (`layanan_id`),
  CONSTRAINT `front_pengaduan` FOREIGN KEY (`layanan_id`) REFERENCES `ref_layanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_pengaduan` */

/*Table structure for table `front_potential_categories` */

DROP TABLE IF EXISTS `front_potential_categories`;

CREATE TABLE `front_potential_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_potential_categories` */

insert  into `front_potential_categories`(`id`,`name`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Umum',NULL,NULL,NULL,NULL,NULL),(2,'Sumber Daya Alam',NULL,NULL,NULL,NULL,NULL),(3,'Pertanian & Perkebunan',NULL,NULL,NULL,NULL,NULL),(4,'Peternakan',NULL,NULL,NULL,NULL,NULL),(5,'Perikanan',NULL,NULL,NULL,NULL,NULL),(6,'Kehutanan',NULL,NULL,NULL,NULL,NULL),(7,'Bahan Galian',NULL,NULL,NULL,NULL,NULL),(8,'Sumber Daya Air',NULL,NULL,NULL,NULL,NULL),(9,'Pariwisata',NULL,NULL,NULL,NULL,NULL),(10,'Sarana dan Prasarana',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `front_potentials` */

DROP TABLE IF EXISTS `front_potentials`;

CREATE TABLE `front_potentials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `potential_category_id` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `front_potentials` */

insert  into `front_potentials`(`id`,`title`,`description`,`image`,`potential_category_id`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (3,'Potensi Padi & Palawija','<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Desa Hutauruk memiliki potensi pertanian yang besar, khususnya dalam budidaya padi dan palawija. Lahan yang luas dan sistem irigasi yang memadai menjadikan pertanian sebagai sumber penghidupan utama warga. Selain itu, desa ini juga mulai mengembangkan budidaya tanaman hortikultura seperti cabai dan tomat untuk kebutuhan pasar lokal dan regional.</span></span></p>\r\n\r\n<blockquote>\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\"><strong>Budidaya padi dan palawija merupakan potensi unggulan sektor pertanian di Desa Hutauruk.</strong><br />\r\nSebagian besar masyarakat menggantungkan hidupnya pada kegiatan pertanian, terutama di lahan persawahan dan tegalan. Luas lahan sawah mencapai &plusmn;150 hektare, dengan sistem irigasi setengah teknis yang memungkinkan petani melakukan panen padi 2 hingga 3 kali dalam setahun, tergantung musim dan kondisi air.</span></span></p>\r\n</blockquote>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Selain padi, petani juga membudidayakan <strong>tanaman palawija</strong> seperti <strong>jagung, kacang tanah, kedelai, dan ubi kayu</strong>. Palawija umumnya ditanam pada lahan kering atau sebagai tanaman sela saat musim kemarau, ketika ketersediaan air terbatas. Sistem tanam tumpang sari juga diterapkan untuk meningkatkan efisiensi lahan dan pendapatan petani.</span></span></p>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Dukungan alam berupa tanah yang subur, iklim tropis yang stabil, serta semangat gotong royong masyarakat dalam kelompok tani menjadikan budidaya padi dan palawija sebagai tulang punggung ekonomi desa. Produk hasil panen tidak hanya dikonsumsi sendiri tetapi juga dijual ke pasar tradisional maupun pasar grosir di kota kabupaten terdekat.</span></span></p>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Untuk mendukung pengembangan, pemerintah desa bekerja sama dengan penyuluh pertanian lapangan (PPL) serta dinas terkait dalam program pelatihan budidaya organik, penggunaan pupuk berimbang, dan pengendalian hama terpadu.</span></span></p>','1751626626.png',3,NULL,NULL,'2025-07-04 10:57:06','2025-07-04 10:57:06',NULL),(4,'Air Panas Sipoholon','<blockquote>\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\"><strong>Air Panas Sipoholon</strong> merupakan salah satu potensi wisata unggulan yang terletak di Kecamatan Sipoholon, Kabupaten Tapanuli Utara, Provinsi Sumatera Utara. Terkenal karena keindahan geologisnya, lokasi ini menawarkan kombinasi unik antara panorama alam pegunungan, kolam air panas alami, dan bebatuan kapur berwarna-warni yang eksotis.</span></span></p>\r\n</blockquote>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Sumber air panas berasal dari aktivitas vulkanik di bawah tanah yang menghasilkan air bersuhu tinggi yang mengandung belerang. Airnya dipercaya memiliki manfaat kesehatan, khususnya untuk menyembuhkan penyakit kulit dan relaksasi tubuh. Karena alasan ini, Air Panas Sipoholon tidak hanya menjadi destinasi wisata, tetapi juga tempat terapi alami yang diminati wisatawan lokal dan mancanegara.</span></span></p>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Keunikan lain dari objek wisata ini adalah keberadaan <strong>formasi batu kapur berwarna putih, kuning, dan oranye</strong> yang membentuk tebing-tebing indah di sekitar kolam air panas. Warna-warna tersebut muncul akibat endapan mineral dari air panas yang mengalir selama ratusan tahun. Pemandangan ini menciptakan suasana yang sangat fotogenik dan menarik bagi pengunjung yang gemar fotografi alam.</span></span></p>\r\n\r\n<p><span style=\"font-size:16px\"><span style=\"font-family:Arial,Helvetica,sans-serif\">Letaknya yang strategis di tepi Jalan Raya Trans-Sumatera membuat lokasi ini mudah diakses oleh wisatawan yang melakukan perjalanan darat antara Medan, Balige, dan Tarutung. Fasilitas umum seperti kamar ganti, warung makan, tempat parkir, hingga penginapan sederhana sudah mulai tersedia, meskipun masih perlu pengembangan lebih lanjut untuk menunjang kenyamanan dan kelestarian lingkungan wisata.</span></span></p>','1751626650.png',9,NULL,NULL,'2025-07-04 10:57:30','2025-07-04 10:57:30',NULL);

/*Table structure for table `front_sliders` */

DROP TABLE IF EXISTS `front_sliders`;

CREATE TABLE `front_sliders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_sliders` */

insert  into `front_sliders`(`id`,`title`,`sub_title`,`image`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (2,'Selamat Datang Di Desa Hutauruk','Desa Percontohan PKK Tingkat Provinsi Sumatera Utara Tahun 2025 Kategori Tertib Administrasi PKK','slider/V8GJnMft54vjyY2sgErQR7J8mPVbXHVrooAyXsxa.jpg','2025-07-07 17:21:24','2025-07-07 17:21:24',1,1,1),(3,'Selamat Datang Di Desa Hutauruk','Desa Percontohan PKK Tingkat Provinsi Sumatera Utara Tahun 2025 Kategori Tertib Administrasi PKK','slider/ZrkFU8nfCETBZe0lWFhfFMo3SkQ67nqcUDEyg9Be.jpg','2025-07-07 17:29:52','2025-07-07 17:29:52',1,1,1);

/*Table structure for table `front_structural_officials` */

DROP TABLE IF EXISTS `front_structural_officials`;

CREATE TABLE `front_structural_officials` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `positions` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sequence` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `front_structural_officials` */

insert  into `front_structural_officials`(`id`,`full_name`,`positions`,`image`,`sequence`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,'Prisko Hutauruk','Kepala Desa','https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQXSjkWNYkyTK94NswJwN5f4kUJ7eQMn2GJ7w&s',1,'2025-05-25 15:47:00',NULL,1,1,1),(2,'Elsa Y. S. Simamora','Sekretaris Desa','1748188059.jpg',2,'2025-05-25 15:47:39',NULL,1,1,1),(4,'Heni S. Situmeang','Kaur Keuangan','1748190124.jpg',3,'2025-05-25 16:22:04',NULL,1,1,1),(5,'Cinta M. Siahaan','Kaur Umum & Perencanaan','1748190147.jpg',4,'2025-05-25 16:22:27',NULL,1,1,1),(6,'Mei F. Nainggolan','Kasi Kesejahteraan & Pelayanan','1748190178.jpg',5,'2025-05-25 16:22:58',NULL,1,1,1),(7,'Sihol P. Nababan','Kasi Pemerintahan','1748190178.jpg',6,'2025-07-02 09:58:38','2025-07-02 09:58:44',1,1,1);

/*Table structure for table `ref_layanan` */

DROP TABLE IF EXISTS `ref_layanan`;

CREATE TABLE `ref_layanan` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ref_layanan` */

insert  into `ref_layanan`(`id`,`name`,`created_by`,`updated_by`,`created_at`,`updated_at`,`active`) values (1,'Umum',NULL,NULL,NULL,NULL,1),(2,'Sosial',NULL,NULL,NULL,NULL,1),(3,'Keamanan',NULL,NULL,NULL,NULL,1),(4,'Kesehatan',NULL,NULL,NULL,NULL,1),(5,'Kebersihan',NULL,NULL,NULL,NULL,1),(6,'Permintaan',NULL,NULL,NULL,NULL,1);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
