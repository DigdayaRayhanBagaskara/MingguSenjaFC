-- Adminer 4.7.8 MySQL dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `data_lapangan`;
CREATE TABLE `data_lapangan` (
  `id_lapangan` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lapangan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_token` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_lapangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `data_lapangan` (`id_lapangan`, `nama_lapangan`, `jenis_token`, `created_at`, `updated_at`) VALUES
(1,	'Lapangan Tiga Naga',	'Gold',	'2021-06-14 16:46:09',	'2021-06-14 16:46:09'),
(2,	'Lapangan PTPN V',	'Silver',	'2021-06-14 16:46:15',	'2021-06-14 16:46:15');

DROP TABLE IF EXISTS `data_posisi`;
CREATE TABLE `data_posisi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `data_team`;
CREATE TABLE `data_team` (
  `id_team` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_team` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_team`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `data_team` (`id_team`, `nama_team`, `created_at`, `updated_at`) VALUES
(1,	'Team A',	'2021-06-14 16:45:40',	'2021-06-14 16:45:40'),
(2,	'Team B',	'2021-06-14 16:45:46',	'2021-06-14 16:45:46'),
(3,	'Team C',	'2021-06-14 16:45:50',	'2021-06-14 16:45:50'),
(4,	'Team D',	'2021-06-14 16:45:55',	'2021-06-14 16:45:55');

DROP TABLE IF EXISTS `data_waktu`;
CREATE TABLE `data_waktu` (
  `id_durasi` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `durasi_pertandingan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_durasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `data_waktu` (`id_durasi`, `durasi_pertandingan`, `created_at`, `updated_at`) VALUES
(1,	'30',	'2021-06-14 16:46:22',	'2021-06-14 16:46:22'),
(2,	'40',	'2021-06-14 16:46:26',	'2021-06-14 16:46:26');

DROP TABLE IF EXISTS `data_wasit`;
CREATE TABLE `data_wasit` (
  `id_wasit` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_wasit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_wasit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `data_wasit` (`id_wasit`, `nama_wasit`, `created_at`, `updated_at`) VALUES
(1,	'Eddy',	'2021-06-14 16:46:32',	'2021-06-14 16:46:32'),
(2,	'Farid',	'2021-06-14 16:46:37',	'2021-06-14 16:46:37');

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `jadwal_funfootball`;
CREATE TABLE `jadwal_funfootball` (
  `id_pertandingan` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `nama_lapangan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_team_posisi` int(11) NOT NULL,
  `nama_team_1` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_team_2` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `durasi_pertandingan` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_wasit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_babak1` time NOT NULL,
  `status_babak1` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_babak2` time NOT NULL,
  `status_babak2` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pertandingan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pertandingan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `jadwal_funfootball` (`id_pertandingan`, `tanggal`, `waktu`, `nama_lapangan`, `id_team_posisi`, `nama_team_1`, `nama_team_2`, `durasi_pertandingan`, `nama_wasit`, `waktu_babak1`, `status_babak1`, `waktu_babak2`, `status_babak2`, `status_pertandingan`, `created_at`, `updated_at`) VALUES
(1,	'2022-01-01',	'16:00:00',	'Lapangan Tiga Naga',	1911828964,	'Team A',	'Team B',	'30',	'Farid',	'16:00:00',	'belum',	'17:00:00',	'belum',	'belum',	'2021-06-14 16:47:06',	'2021-06-14 16:55:31'),
(2,	'2021-06-15',	'16:00:00',	'Lapangan PTPN V',	1304765450,	'Team A',	'Team B',	'30',	'Farid',	'16:00:00',	'sedang',	'17:00:00',	'belum',	'sedang',	'2021-06-14 16:52:54',	'2021-06-14 16:56:26');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1,	'2014_10_12_000000_create_users_table',	1),
(2,	'2014_10_12_100000_create_password_resets_table',	1),
(3,	'2019_08_19_000000_create_failed_jobs_table',	1),
(4,	'2021_06_01_171953_create_data_lapangan_table',	1),
(5,	'2021_06_01_172006_create_data_waktu_table',	1),
(6,	'2021_06_01_172014_create_data_wasit_table',	1),
(7,	'2021_06_01_172104_create_data_team_table',	1),
(8,	'2021_06_01_172115_create_data_posisi_table',	1),
(9,	'2021_06_01_172125_create_posisi_table',	1),
(10,	'2021_06_01_173732_create_team_posisi_table',	1),
(11,	'2021_06_01_173744_create_jadwal_funfootball_table',	1),
(12,	'2021_06_01_173752_create_scorer_table',	1),
(13,	'2021_06_01_180507_create_partisipasi_member_table',	1);

DROP TABLE IF EXISTS `partisipasi_member`;
CREATE TABLE `partisipasi_member` (
  `id_partisipasi` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_partisipasi` date NOT NULL,
  `hari_partisipasi` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu_partisipasi` time NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembayaran` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal_pembayaran` int(11) NOT NULL,
  `bukti_pembayaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gold` int(11) NOT NULL,
  `silver` int(11) NOT NULL,
  `jumlah_token` int(11) NOT NULL,
  `status_pembayaran` enum('diproses','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diproses',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_partisipasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `partisipasi_member` (`id_partisipasi`, `tanggal_partisipasi`, `hari_partisipasi`, `waktu_partisipasi`, `username`, `metode_pembayaran`, `nominal_pembayaran`, `bukti_pembayaran`, `gold`, `silver`, `jumlah_token`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(1,	'2021-06-14',	'Mon',	'10:22:07',	'fajri',	'pembayaran_online',	140000,	'assets/bukti_pembayaran/mHdmaWEqyCc0KsoPG9AAGaQqAqD01dRk2lY5JHWI.jpg',	1,	0,	1,	'diterima',	'2021-06-14 16:52:07',	'2021-06-14 16:54:43'),
(2,	'2021-06-14',	'Mon',	'22:25:49',	'fajri',	'pembayaran_online',	40000,	'assets/bukti_pembayaran/HfCY9KMqD6ZRKDqdNBms4dwUHxUKFedj1J4Bwq5y.jpg',	0,	1,	1,	'diterima',	'2021-06-14 16:55:49',	'2021-06-14 16:56:10');

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `posisi`;
CREATE TABLE `posisi` (
  `id_posisi` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_posisi` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_posisi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posisi` (`id_posisi`, `nama_posisi`, `keterangan`, `created_at`, `updated_at`) VALUES
(1,	'GK',	'Penjaga Gawang',	'2021-06-14 15:29:07',	'2021-06-14 15:29:07'),
(2,	'BT Kiri',	'Bek Tengah Kiri',	'2021-06-14 15:29:16',	'2021-06-14 15:29:16'),
(3,	'BT Kanan',	'Bek Tengah Kanan',	'2021-06-14 15:29:34',	'2021-06-14 15:29:34'),
(4,	'BS Kiri',	'Bek Sayap Kiri',	'2021-06-14 15:29:52',	'2021-06-14 15:29:52'),
(5,	'BS Kanan',	'Bek Sayap Kanan',	'2021-06-14 15:30:14',	'2021-06-14 15:30:14'),
(6,	'GL Tengah ',	'Gelandang Tengah',	'2021-06-14 15:30:46',	'2021-06-14 15:30:46'),
(7,	'GL Kiri',	'Gelandang Kiri',	'2021-06-14 15:31:00',	'2021-06-14 15:31:00'),
(8,	'GL Kanan',	'Gelandang Kanan',	'2021-06-14 15:31:15',	'2021-06-14 15:31:15'),
(9,	'P Tengah',	'Penyerang Tengah',	'2021-06-14 15:31:28',	'2021-06-14 15:31:28'),
(10,	'P Kiri',	'Penyerang Kiri',	'2021-06-14 15:31:44',	'2021-06-14 15:31:44'),
(11,	'P Kanan',	'Penyerang Kanan',	'2021-06-14 15:32:16',	'2021-06-14 15:32:16');

DROP TABLE IF EXISTS `scorer`;
CREATE TABLE `scorer` (
  `id_scorer` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pertandingan` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_team` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menit` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_scorer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `scorer` (`id_scorer`, `id_pertandingan`, `username`, `nama_team`, `menit`, `created_at`, `updated_at`) VALUES
(1,	2,	'fajri',	'Team A',	'11',	'2021-06-14 16:56:32',	'2021-06-14 16:56:32');

DROP TABLE IF EXISTS `team_posisi`;
CREATE TABLE `team_posisi` (
  `id_team_posisi` int(11) NOT NULL,
  `team1_p001` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p002` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p003` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p004` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p005` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p006` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p007` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p008` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p009` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p010` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team1_p011` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p001` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p002` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p003` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p004` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p005` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p006` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p007` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p008` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p009` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p010` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team2_p011` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `team_posisi` (`id_team_posisi`, `team1_p001`, `team1_p002`, `team1_p003`, `team1_p004`, `team1_p005`, `team1_p006`, `team1_p007`, `team1_p008`, `team1_p009`, `team1_p010`, `team1_p011`, `team2_p001`, `team2_p002`, `team2_p003`, `team2_p004`, `team2_p005`, `team2_p006`, `team2_p007`, `team2_p008`, `team2_p009`, `team2_p010`, `team2_p011`, `created_at`, `updated_at`) VALUES
(1911828964,	'fajri',	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2021-06-14 16:47:06',	'2021-06-14 16:55:04'),
(1304765450,	'fajri',	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	NULL,	'2021-06-14 16:52:54',	'2021-06-14 16:56:19');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id_users` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `score` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_whatsapp` varchar(13) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` enum('member','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `aktivasi` enum('Y','N') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'N',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gold` int(11) NOT NULL DEFAULT '0',
  `silver` int(11) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_users`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id_users`, `score`, `name`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_whatsapp`, `instagram`, `email`, `username`, `email_verified_at`, `password`, `level`, `aktivasi`, `foto`, `gold`, `silver`, `remember_token`, `created_at`, `updated_at`) VALUES
(1,	'0',	'Admin MSFC',	'Pekanbaru',	'2021-06-14',	'Jl. Hr. Soebrantas',	'0812344231243',	'Official_MSFC',	'official_mscf@gmail.com',	'admin',	NULL,	'$2y$10$TSlmoX0wXfseUrPadXb/ZuYfOBaQazoZSIiUeEarhcikpyiqb73Q2',	'admin',	'Y',	'assets/data_profile/RclyYAbnsMAbY1v3iTQIcCS6tXcphZhtPkGPA0hu.jpg',	0,	0,	NULL,	'2021-06-14 16:44:51',	'2021-06-14 16:44:51'),
(2,	'0',	'Mohammad Fajri\'s',	'Paninggahan',	'1997-02-27',	'Jl. Perawang',	'08123424311',	'fajryoye',	'fajri@gmail.com',	'fajri',	NULL,	'$2y$10$ZvVq/q3xfMmGW8DXlVbo2.FUyn.jb60BYmiQs/LrdTBQR17oVFMQu',	'member',	'Y',	'assets/data_profile/hZ7G8T44ptqrZL1rnXsXN76K2kUAyGS810ctqKP7.jpg',	0,	0,	NULL,	'2021-06-14 16:51:31',	'2021-06-14 16:56:19');

-- 2021-06-14 15:32:35
