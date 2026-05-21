/*
SQLyog Enterprise v10.42 
MySQL - 5.5.5-10.4.32-MariaDB : Database - db_hutauruk
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
-- CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_hutauruk` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

-- USE `db_hutauruk`;

/*Table structure for table `rekap_kelahiran_kematian` */

DROP TABLE IF EXISTS `rekap_kelahiran_kematian`;

CREATE TABLE `rekap_kelahiran_kematian` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `bulan` int(11) DEFAULT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_rw` int(11) NOT NULL,
  `jumlah_rt` int(11) NOT NULL,
  `jumlah_dasawisma` int(11) NOT NULL,
  `jumlah_ibu_hamil` int(11) NOT NULL,
  `jumlah_ibu_melahirkan` int(11) NOT NULL,
  `jumlah_ibu_nifas` int(11) NOT NULL,
  `jumlah_ibu_meninggal` int(11) NOT NULL,
  `jumlah_bayi_lahir_laki_laki` int(11) NOT NULL,
  `jumlah_bayi_lahir_perempuan` int(11) NOT NULL,
  `jumlah_akte_kelahiran_laki_laki` int(11) NOT NULL,
  `jumlah_akte_kelahiran_perempuan` int(11) NOT NULL,
  `jumlah_bayi_meninggal_laki_laki` int(11) NOT NULL,
  `jumlah_bayi_meninggal_perempuan` int(11) NOT NULL,
  `jumlah_balita_meninggal_laki_laki` int(11) NOT NULL,
  `jumlah_balita_meninggal_perempuan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_kelahiran_kematian_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_kelahiran_kematian_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_kelahiran_kematian` */

insert  into `rekap_kelahiran_kematian`(`id`,`config_year`,`bulan`,`id_dusun`,`jumlah_rw`,`jumlah_rt`,`jumlah_dasawisma`,`jumlah_ibu_hamil`,`jumlah_ibu_melahirkan`,`jumlah_ibu_nifas`,`jumlah_ibu_meninggal`,`jumlah_bayi_lahir_laki_laki`,`jumlah_bayi_lahir_perempuan`,`jumlah_akte_kelahiran_laki_laki`,`jumlah_akte_kelahiran_perempuan`,`jumlah_bayi_meninggal_laki_laki`,`jumlah_bayi_meninggal_perempuan`,`jumlah_balita_meninggal_laki_laki`,`jumlah_balita_meninggal_perempuan`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2024,NULL,1,0,0,23,2,2,0,0,2,0,2,0,0,0,0,0,NULL,'2025-08-18 22:13:45','2025-08-18 22:13:45',1,1,1),(2,2024,NULL,2,0,0,14,3,5,0,0,2,3,2,2,0,0,0,0,NULL,'2025-08-18 22:16:50','2025-08-18 22:16:50',1,1,1);

/*Table structure for table `rekap_kesehatan` */

DROP TABLE IF EXISTS `rekap_kesehatan`;

CREATE TABLE `rekap_kesehatan` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_krt` int(11) NOT NULL,
  `jumlah_kk` int(11) NOT NULL,
  `jumlah_pus` int(11) NOT NULL,
  `jumlah_wus` int(11) NOT NULL,
  `jumlah_balita` int(11) NOT NULL,
  `jumlah_baduta` int(11) NOT NULL,
  `jumlah_lansia` int(11) NOT NULL,
  `jumlah_jamban` int(11) NOT NULL,
  `jumlah_gizi_kurang` int(11) NOT NULL,
  `jumlah_gizi_buruk` int(11) NOT NULL,
  `jumlah_stunting` int(11) NOT NULL,
  `jumlah_disabiltas` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_kesehatan_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_kesehatan_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_kesehatan` */

insert  into `rekap_kesehatan`(`id`,`config_year`,`id_dusun`,`jumlah_krt`,`jumlah_kk`,`jumlah_pus`,`jumlah_wus`,`jumlah_balita`,`jumlah_baduta`,`jumlah_lansia`,`jumlah_jamban`,`jumlah_gizi_kurang`,`jumlah_gizi_buruk`,`jumlah_stunting`,`jumlah_disabiltas`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2025,1,460,468,187,304,77,25,18,444,0,0,0,0,NULL,'2025-08-18 17:42:23','2025-08-18 17:42:23',NULL,NULL,1),(2,2025,2,272,336,108,252,59,16,26,236,0,0,0,0,NULL,'2025-08-18 17:43:34','2025-08-18 17:43:34',NULL,NULL,1),(4,2025,3,242,256,80,192,35,12,39,239,0,0,0,0,NULL,'2025-08-18 18:09:57','2025-08-18 18:09:57',NULL,NULL,1);

/*Table structure for table `rekap_pokja_dua` */

DROP TABLE IF EXISTS `rekap_pokja_dua`;

CREATE TABLE `rekap_pokja_dua` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_kel_belajar_paket_a` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_a_bagian_a` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_a_bagian_b` int(11) NOT NULL,
  `jumlah_kel_belajar_paket_b` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_b_bagian_a` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_b_bagian_b` int(11) NOT NULL,
  `jumlah_kel_belajar_paket_c` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_c_bagian_a` int(11) NOT NULL,
  `jumlah_warga_belajar_paket_c_bagian_b` int(11) NOT NULL,
  `jumlah_taman_bacaan_perpustakaan` int(11) NOT NULL,
  `jumlah_kelompok_pembaca` int(11) NOT NULL,
  `jumlah_rumah_dilan` int(11) NOT NULL,
  `jumlah_kampung_mandiri` int(11) NOT NULL,
  `jumlah_kader_khusus_koperasi` int(11) NOT NULL,
  `jumlah_kader_khusus_keterampilan` int(11) NOT NULL,
  `jumlah_kel_pemula_up2k` int(11) NOT NULL,
  `jumlah_psrt_pemula_up2k` int(11) NOT NULL,
  `jumlah_kel_madya_up2k` int(11) NOT NULL,
  `jumlah_psrt_madya_up2k` int(11) NOT NULL,
  `jumlah_kel_utama_up2k` int(11) NOT NULL,
  `jumlah_psrt_utama_up2k` int(11) NOT NULL,
  `jumlah_kel_mandiri_up2k` int(11) NOT NULL,
  `jumlah_psrt_mandiri_up2k` int(11) NOT NULL,
  `jumlah_usaha_mikro` int(11) NOT NULL,
  `jumlah_toko_pkk` int(11) NOT NULL,
  `jumlah_koperasi_tanpa_badan_hukum` int(11) NOT NULL,
  `jumlah_anggota_koperasi_tanpa_badan_hukum` int(11) NOT NULL,
  `jumlah_koperasi_badan_hukum` int(11) NOT NULL,
  `jumlah_anggota_koperasi_badan_hukum` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_pokja_dua_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_pokja_dua_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_pokja_dua` */

insert  into `rekap_pokja_dua`(`id`,`config_year`,`id_dusun`,`jumlah_kel_belajar_paket_a`,`jumlah_warga_belajar_paket_a_bagian_a`,`jumlah_warga_belajar_paket_a_bagian_b`,`jumlah_kel_belajar_paket_b`,`jumlah_warga_belajar_paket_b_bagian_a`,`jumlah_warga_belajar_paket_b_bagian_b`,`jumlah_kel_belajar_paket_c`,`jumlah_warga_belajar_paket_c_bagian_a`,`jumlah_warga_belajar_paket_c_bagian_b`,`jumlah_taman_bacaan_perpustakaan`,`jumlah_kelompok_pembaca`,`jumlah_rumah_dilan`,`jumlah_kampung_mandiri`,`jumlah_kader_khusus_koperasi`,`jumlah_kader_khusus_keterampilan`,`jumlah_kel_pemula_up2k`,`jumlah_psrt_pemula_up2k`,`jumlah_kel_madya_up2k`,`jumlah_psrt_madya_up2k`,`jumlah_kel_utama_up2k`,`jumlah_psrt_utama_up2k`,`jumlah_kel_mandiri_up2k`,`jumlah_psrt_mandiri_up2k`,`jumlah_usaha_mikro`,`jumlah_toko_pkk`,`jumlah_koperasi_tanpa_badan_hukum`,`jumlah_anggota_koperasi_tanpa_badan_hukum`,`jumlah_koperasi_badan_hukum`,`jumlah_anggota_koperasi_badan_hukum`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2024,1,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,1,5,0,0,0,0,0,0,3,0,0,0,0,0,NULL,'2025-08-18 19:48:05','2025-08-18 19:48:05',1,1,1),(2,2024,2,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,1,0,0,0,0,0,NULL,'2025-08-18 19:49:44','2025-08-18 19:49:44',1,1,1),(3,2024,3,0,0,0,0,0,0,0,0,0,1,0,0,0,0,0,0,0,0,0,0,0,0,0,2,0,0,0,0,0,NULL,'2025-08-18 19:51:12','2025-08-18 19:51:12',1,1,1);

/*Table structure for table `rekap_pokja_empat` */

DROP TABLE IF EXISTS `rekap_pokja_empat`;

CREATE TABLE `rekap_pokja_empat` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_kader_posyandu` int(11) NOT NULL,
  `jumlah_kader_gizi` int(11) NOT NULL,
  `jumlah_kader_kesling` int(11) NOT NULL,
  `jumlah_kader_penyuluhan_narkoba` int(11) NOT NULL,
  `jumlah_kader_phbs` int(11) NOT NULL,
  `jumlah_kader_kb` int(11) NOT NULL,
  `jumlah_posyandu` int(11) NOT NULL,
  `jumlah_posyandu_terintegrasi` int(11) NOT NULL,
  `jumlah_kel_lansia` int(11) NOT NULL,
  `jumlah_anggota_lansia` int(11) NOT NULL,
  `jumlah_memiliki_kartu_lansia` int(11) NOT NULL,
  `jumlah_jamban` int(11) NOT NULL,
  `jumlah_spal` int(11) NOT NULL,
  `jumlah_tps` int(11) NOT NULL,
  `jumlah_mck` int(11) NOT NULL,
  `jumlah_sumber_air_pdam` int(11) NOT NULL,
  `jumlah_sumber_air_sumur` int(11) NOT NULL,
  `jumlah_sumber_air_lain_lain` int(11) NOT NULL,
  `jumlah_pus` int(11) NOT NULL,
  `jumlah_wus` int(11) NOT NULL,
  `jumlah_akseptor_kb_laki_laki` int(11) NOT NULL,
  `jumlah_akseptor_kb_perempuan` int(11) NOT NULL,
  `jumlah_kk_memiliki_tabungan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_pokja_empat_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_pokja_empat_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_pokja_empat` */

insert  into `rekap_pokja_empat`(`id`,`config_year`,`id_dusun`,`jumlah_kader_posyandu`,`jumlah_kader_gizi`,`jumlah_kader_kesling`,`jumlah_kader_penyuluhan_narkoba`,`jumlah_kader_phbs`,`jumlah_kader_kb`,`jumlah_posyandu`,`jumlah_posyandu_terintegrasi`,`jumlah_kel_lansia`,`jumlah_anggota_lansia`,`jumlah_memiliki_kartu_lansia`,`jumlah_jamban`,`jumlah_spal`,`jumlah_tps`,`jumlah_mck`,`jumlah_sumber_air_pdam`,`jumlah_sumber_air_sumur`,`jumlah_sumber_air_lain_lain`,`jumlah_pus`,`jumlah_wus`,`jumlah_akseptor_kb_laki_laki`,`jumlah_akseptor_kb_perempuan`,`jumlah_kk_memiliki_tabungan`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2024,1,10,2,2,2,2,2,1,1,1,24,24,442,444,460,0,460,0,0,187,304,1,113,468,NULL,'2025-08-18 21:18:31','2025-08-18 21:18:31',1,1,1),(2,2024,2,5,1,2,2,2,1,1,1,1,28,28,234,236,272,0,220,25,27,108,252,0,110,336,NULL,'2025-08-18 21:29:23','2025-08-18 21:29:23',1,1,1),(3,2024,3,5,2,2,1,1,1,2,2,2,39,39,238,239,242,0,97,33,112,80,192,0,82,256,NULL,'2025-08-18 21:30:20','2025-08-18 21:30:20',1,1,1);

/*Table structure for table `rekap_pokja_satu` */

DROP TABLE IF EXISTS `rekap_pokja_satu`;

CREATE TABLE `rekap_pokja_satu` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_kader_pkbn` int(11) NOT NULL,
  `jumlah_kader_pkdrt` int(11) NOT NULL,
  `jumlah_kader_pola_asuh` int(11) NOT NULL,
  `jumlah_kel_simulasi_pkbn` int(11) NOT NULL,
  `jumlah_anggota_pkbn` int(11) NOT NULL,
  `jumlah_kel_simulasi_pkdrt` int(11) NOT NULL,
  `jumlah_anggota_pkdrt` int(11) NOT NULL,
  `jumlah_kel_simulasi_pola_asuh` int(11) NOT NULL,
  `jumlah_anggota_pola_asuh` int(11) NOT NULL,
  `jumlah_kel_simulasi_lansia` int(11) NOT NULL,
  `jumlah_anggota_lansia` int(11) NOT NULL,
  `jumlah_kelompok_kerja_bhakti` int(11) NOT NULL,
  `jumlah_kelompok_rukun_kematian` int(11) NOT NULL,
  `jumlah_kelompok_keagamaan` int(11) NOT NULL,
  `jumlah_kelompok_jimpitan` int(11) NOT NULL,
  `jumlah_kelompok_arisan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_pokja_satu_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_pokja_satu_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_pokja_satu` */

insert  into `rekap_pokja_satu`(`id`,`config_year`,`id_dusun`,`jumlah_kader_pkbn`,`jumlah_kader_pkdrt`,`jumlah_kader_pola_asuh`,`jumlah_kel_simulasi_pkbn`,`jumlah_anggota_pkbn`,`jumlah_kel_simulasi_pkdrt`,`jumlah_anggota_pkdrt`,`jumlah_kel_simulasi_pola_asuh`,`jumlah_anggota_pola_asuh`,`jumlah_kel_simulasi_lansia`,`jumlah_anggota_lansia`,`jumlah_kelompok_kerja_bhakti`,`jumlah_kelompok_rukun_kematian`,`jumlah_kelompok_keagamaan`,`jumlah_kelompok_jimpitan`,`jumlah_kelompok_arisan`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2024,1,1,1,1,0,0,0,0,0,0,1,24,1,2,3,0,4,NULL,'2025-08-18 18:56:23','2025-08-18 18:56:23',1,1,1),(2,2024,2,1,1,1,0,0,0,0,0,0,1,28,1,2,6,0,6,NULL,'2025-08-18 18:57:37','2025-08-18 18:57:37',1,1,1),(4,2024,3,1,1,1,0,0,0,0,0,0,2,39,1,2,4,0,6,NULL,'2025-08-18 18:58:57','2025-08-18 18:58:57',1,1,1);

/*Table structure for table `rekap_pokja_tiga` */

DROP TABLE IF EXISTS `rekap_pokja_tiga`;

CREATE TABLE `rekap_pokja_tiga` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_kader_pangan` int(11) NOT NULL,
  `jumlah_kader_sandang` int(11) NOT NULL,
  `jumlah_kader_tata_laksana_rumah_tangga` int(11) NOT NULL,
  `jumlah_makanan_pokok_beras` int(11) NOT NULL,
  `jumlah_makanan_pokok_non_beras` int(11) NOT NULL,
  `jumlah_peternakan` int(11) NOT NULL,
  `jumlah_perikanan` int(11) NOT NULL,
  `jumlah_warung_hidup` int(11) NOT NULL,
  `jumlah_lumbung_hidup` int(11) NOT NULL,
  `jumlah_toga` int(11) NOT NULL,
  `jumlah_tanaman_keras` int(11) NOT NULL,
  `jumlah_irt_pangan` int(11) NOT NULL,
  `jumlah_irt_sandang` int(11) NOT NULL,
  `jumlah_irt_jasa` int(11) NOT NULL,
  `jumlah_rumah_sehat` int(11) NOT NULL,
  `jumlah_rumah_tidak_sehat` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_pokja_tiga_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_pokja_tiga_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_pokja_tiga` */

insert  into `rekap_pokja_tiga`(`id`,`config_year`,`id_dusun`,`jumlah_kader_pangan`,`jumlah_kader_sandang`,`jumlah_kader_tata_laksana_rumah_tangga`,`jumlah_makanan_pokok_beras`,`jumlah_makanan_pokok_non_beras`,`jumlah_peternakan`,`jumlah_perikanan`,`jumlah_warung_hidup`,`jumlah_lumbung_hidup`,`jumlah_toga`,`jumlah_tanaman_keras`,`jumlah_irt_pangan`,`jumlah_irt_sandang`,`jumlah_irt_jasa`,`jumlah_rumah_sehat`,`jumlah_rumah_tidak_sehat`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (1,2024,1,1,1,1,468,0,63,10,160,122,85,320,44,10,15,450,10,NULL,'2025-08-18 20:41:01','2025-08-18 20:41:01',1,1,NULL),(2,2024,2,1,1,1,336,0,15,18,99,105,35,283,25,5,7,267,5,NULL,'2025-08-18 20:43:13','2025-08-18 20:43:13',1,1,NULL),(3,2024,3,1,1,1,256,0,25,32,58,62,65,115,16,5,8,238,4,NULL,'2025-08-18 20:45:26','2025-08-18 20:45:26',1,1,NULL);

/*Table structure for table `rekap_umum_pkk` */

DROP TABLE IF EXISTS `rekap_umum_pkk`;

CREATE TABLE `rekap_umum_pkk` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `config_year` int(11) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `jumlah_pkk_rw` int(11) NOT NULL,
  `jumlah_pkk_rt` int(11) NOT NULL,
  `jumlah_dasawisma` int(11) NOT NULL,
  `jumlah_krt` int(11) NOT NULL,
  `jumlah_kk` int(11) NOT NULL,
  `jumlah_laki_laki` int(11) NOT NULL,
  `jumlah_perempuan` int(11) NOT NULL,
  `jumlah_kader_anggota_laki_laki` int(11) NOT NULL,
  `jumlah_kader_anggota_perempuan` int(11) NOT NULL,
  `jumlah_kader_umum_laki_laki` int(11) NOT NULL,
  `jumlah_kader_umum_perempuan` int(11) NOT NULL,
  `jumlah_kader_khusus_laki_laki` int(11) NOT NULL,
  `jumlah_kader_khusus_perempuan` int(11) NOT NULL,
  `jumlah_tenaga_honorer_laki_laki` int(11) NOT NULL,
  `jumlah_tenaga_honorer_perempuan` int(11) NOT NULL,
  `jumlah_tenaga_bantuan_laki_laki` int(11) NOT NULL,
  `jumlah_tenaga_bantuan_perempuan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `config_year` (`config_year`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `rekap_umum_pkk_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rekap_umum_pkk_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `rekap_umum_pkk` */

insert  into `rekap_umum_pkk`(`id`,`config_year`,`id_dusun`,`jumlah_pkk_rw`,`jumlah_pkk_rt`,`jumlah_dasawisma`,`jumlah_krt`,`jumlah_kk`,`jumlah_laki_laki`,`jumlah_perempuan`,`jumlah_kader_anggota_laki_laki`,`jumlah_kader_anggota_perempuan`,`jumlah_kader_umum_laki_laki`,`jumlah_kader_umum_perempuan`,`jumlah_kader_khusus_laki_laki`,`jumlah_kader_khusus_perempuan`,`jumlah_tenaga_honorer_laki_laki`,`jumlah_tenaga_honorer_perempuan`,`jumlah_tenaga_bantuan_laki_laki`,`jumlah_tenaga_bantuan_perempuan`,`keterangan`,`created_at`,`updated_at`,`created_by`,`updated_by`,`active`) values (4,2024,2,0,0,14,272,336,553,486,0,0,0,0,0,0,0,0,0,0,NULL,'2025-08-18 13:10:44','2025-08-18 13:10:44',1,1,1),(6,2024,1,0,0,23,460,468,710,768,0,24,0,24,0,31,0,0,0,0,NULL,'2025-08-18 13:49:14','2025-08-18 13:49:14',1,1,1),(7,2024,3,0,0,12,242,256,455,498,0,0,0,0,0,0,0,0,0,0,NULL,'2025-08-18 18:07:43','2025-08-18 18:07:43',1,1,1);

/*Table structure for table `tp_pkk_group_dasawisma` */

DROP TABLE IF EXISTS `tp_pkk_group_dasawisma`;

CREATE TABLE `tp_pkk_group_dasawisma` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `id_dusun` int(11) NOT NULL,
  `config_year` int(50) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_penduduk` (`config_year`),
  KEY `id_status_keluarga` (`nama`),
  KEY `id_dusun` (`id_dusun`),
  CONSTRAINT `tp_pkk_group_dasawisma_ibfk_1` FOREIGN KEY (`config_year`) REFERENCES `configs` (`year`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_group_dasawisma_ibfk_2` FOREIGN KEY (`id_dusun`) REFERENCES `ref_dusun` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_group_dasawisma` */

/*Table structure for table `tp_pkk_kader_dasawisma` */

DROP TABLE IF EXISTS `tp_pkk_kader_dasawisma`;

CREATE TABLE `tp_pkk_kader_dasawisma` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_group_dasawisma` bigint(11) NOT NULL,
  `kader` varchar(50) NOT NULL,
  `jenis_kader` enum('UMUM','KHUSUS') DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `active` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_penduduk` (`kader`),
  KEY `id_dusun` (`id_group_dasawisma`),
  CONSTRAINT `tp_pkk_kader_dasawisma_ibfk_1` FOREIGN KEY (`kader`) REFERENCES `tp_pkk_warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tp_pkk_kader_dasawisma_ibfk_2` FOREIGN KEY (`id_group_dasawisma`) REFERENCES `tp_pkk_group_dasawisma` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2858 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_kader_dasawisma` */

/*Table structure for table `tp_pkk_keluarga_old` */

DROP TABLE IF EXISTS `tp_pkk_keluarga_old`;

CREATE TABLE `tp_pkk_keluarga_old` (
  `no_kk` varchar(25) NOT NULL,
  `id_kepala_keluarga` varchar(50) NOT NULL,
  `id_kelompok_dasawisma` bigint(20) NOT NULL,
  `id_group_dasawisma` bigint(20) NOT NULL,
  `config_year` int(11) NOT NULL,
  PRIMARY KEY (`no_kk`),
  KEY `id_kepala_keluarga` (`id_kepala_keluarga`),
  KEY `id_kelompok_dasawisma` (`id_kelompok_dasawisma`),
  KEY `config_year` (`config_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

/*Data for the table `tp_pkk_keluarga_old` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
