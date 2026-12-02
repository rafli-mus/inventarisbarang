-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: inventaris_baru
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
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `barang` (
  `Id_Barang` int(15) NOT NULL AUTO_INCREMENT,
  `KIB` varchar(2) NOT NULL DEFAULT 'B',
  `Kode_Barang_108` varchar(30) NOT NULL DEFAULT '',
  `Nama_Barang_108` varchar(150) NOT NULL DEFAULT '',
  `Id_Kategori` int(15) NOT NULL,
  `Nama_Barang` varchar(45) NOT NULL,
  `Merek` varchar(45) NOT NULL,
  `Gambar_Barang` varchar(500) NOT NULL DEFAULT '',
  `Jumlah_Aset` int(11) unsigned NOT NULL DEFAULT 0,
  `Nilai_Per_Aset` bigint(20) unsigned NOT NULL DEFAULT 0,
  `PPN` bigint(20) unsigned NOT NULL DEFAULT 0,
  `Id_Ruangan` int(15) NOT NULL,
  `Id_Kondisi` int(15) NOT NULL,
  `Asal_Perolehan` varchar(35) NOT NULL,
  `Tahun_Perolehan` varchar(5) NOT NULL,
  `No_Dokumen` varchar(100) NOT NULL DEFAULT '',
  `Tgl_Dokumen` varchar(10) NOT NULL DEFAULT '',
  `Nama_Penyedia` varchar(150) NOT NULL DEFAULT '',
  `Asal_Anggaran` varchar(50) NOT NULL DEFAULT '',
  `Tgl_Perolehan` varchar(10) NOT NULL DEFAULT '',
  `Deskripsi_Barang` varchar(255) NOT NULL DEFAULT '',
  `Tipe` varchar(100) NOT NULL DEFAULT '',
  `Ukuran` varchar(50) NOT NULL DEFAULT '',
  `Bahan` varchar(50) NOT NULL DEFAULT '',
  `Warna` varchar(50) NOT NULL DEFAULT '',
  `No_Rangka` varchar(50) NOT NULL DEFAULT '',
  `No_Mesin` varchar(50) NOT NULL DEFAULT '',
  `No_Polisi` varchar(20) NOT NULL DEFAULT '',
  `No_BPKB` varchar(50) NOT NULL DEFAULT '',
  `Keterangan` text DEFAULT NULL,
  `Simas` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`Id_Barang`),
  KEY `idx_barang_kategori` (`Id_Kategori`),
  KEY `idx_barang_ruangan` (`Id_Ruangan`),
  KEY `idx_barang_kondisi` (`Id_Kondisi`),
  KEY `idx_barang_tgl_perolehan` (`Tgl_Perolehan`),
  CONSTRAINT `fk_barang_kategori` FOREIGN KEY (`Id_Kategori`) REFERENCES `kategori` (`Id_Kategori`) ON DELETE NO ACTION ON UPDATE CASCADE,
  CONSTRAINT `fk_barang_kondisi` FOREIGN KEY (`Id_Kondisi`) REFERENCES `kondisi` (`Id_Kondisi`) ON DELETE NO ACTION ON UPDATE CASCADE,
  CONSTRAINT `fk_barang_ruang` FOREIGN KEY (`Id_Ruangan`) REFERENCES `ruang` (`Id_Ruangan`) ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES (3,'B','1.3.2.10.01.02.000','Personal Komputer',1,'LAPTOP ','ASUS VIVO BOOK','uploads/files/qvf6oclxu9wzeam.webp',1,21734234,0,2,1,'-','2026','12145255/INV/P06AB0B615B1EDD','2026-09-30','CV DELAPAN BELAS','BOSP','2026-09-29','LAPTOP RAM 166GB, STORAGE SSD 1 TB, Intel CORe ULTRA 7','LAPTOP ASUS','14,0 inci','Aluminium metal','Silver','-','-','-','-','-','-'),(4,'B','-','-',1,'CCTV','-','uploads/files/_omndx8vc4ls095.jfif',1,1399000,0,3,1,'-','2026','BLI-Siplah-5100080066','2026-02-09','ERA BARU DIGITAL','BOS','2026-02-09','-','-','-','-','-','-','-','-','-','-','-'),(5,'B','-','-',1,'Tablet Komputer','-','uploads/files/gdaky0qmpcn_521.jfif',1,8000000,0,4,1,'-','2026','BLI-Siplah-5100080066','2026-02-09','ERA BARU DIGITAMA','BOS','2026-02-09','-','-','-','-','-','-','-','-','-','-','-'),(7,'B','-','AC- Split 2 k ',1,'AC','-','uploads/files/6dikc_s3tob1av4.jfif',2,10950000,0,5,1,'-','2026','9774266/INV/P069B229BA34COB','2026-03-17','DANA JAYA CIPTA PERSADA','BOS','2026-03-14','-','-','-','-','-','-','-','-','-','-','-'),(8,'B','','Sound System Speaker JBL EON 208',1,'Sound System','-','uploads/files/bzf0_agucpr293i.webp',2,4500000,0,4,1,'-','2026','9774388/INV/P069B22A67424EG','2026-03-17','DANA JAYA CIPTA PERSADA','BOS','2026-03-14','-','-','','','-','-','-','-','-','-','-'),(9,'B','','Personal Komputer Intel-Core 17-13700',1,'Personal Komputer','-','uploads/files/ybhcp3jl7s4uktw.jfif',2,18000000,0,12,1,'-','2026','9760686/INV/P069/124SE47838','2026-03-17','DANA JAYA CIPTA PERSADA','BOS','2026-03-14','-','-','-','-','-','-','-','-','-','-','-'),(10,'B','-','Sound System Speaker Pasif',1,'Sound System','-','uploads/files/gv9o06frei41bl_.jfif',24,600000,0,3,1,'-','2026','10556499/INV/P06AOE8E5899678','2026-05-30','WIJAYA MANDIRI','BOS','2026-05-26','-','-','-','-','-','-','-','-','-','-','-'),(11,'B','-','MODEM WIFI',14,'MODEM WIFI','-','uploads/files/puo1403nicxfyd_.jfif',36,1800000,0,4,1,'-','2026','Modem Wifi','2026-05-29','WIJAYA MANDIRI','BOS','2026-06-26','-','-','-','-','-','-','-','-','-','-','-'),(12,'B','','ADVAN Deskbook A10',1,'Deskbook','-','uploads/files/azm6ty3xijg5sl7.jfif',4,11200000,0,4,1,'-','2026','-','2026-05-29','TARUNA','BPOPP','2026-05-25','-','-','-','-','-','-','-','-','-','-','-'),(13,'B','-','-',1,'Asus','-','uploads/files/w9ai18qgr2btydm.jfif',2,16000000,0,12,1,'-','2026','-','2026-06-29','TARUNA','BPOPP','2026-05-25','-','-','-','-','-','-','-','-','-','-','-'),(14,'B','-','Asus Expertbook BG1408CVA15',1,'Laptop','-','uploads/files/y4cds61v_wtnkf9.jfif',2,16500000,0,12,1,'-','2026','INV/290526082326/BU655','2026-05-29','TARUNA','BPOPP','2026-05-25','-','-','-','-','-','-','-','-','-','-','-'),(15,'B','','AC Polytron 2 PK',1,'AC','-','uploads/files/8os2kvlfia0419p.jfif',6,7450000,0,4,1,'-','2026','INV/290626130931/VDLSD','2026-06-29','ASP TRI JAYA','BPOPP','2026-02-26','-','-','-','-','-','-','-','-','-','-','-'),(16,'B','-','Printer HP Smart Tank 523',1,'Printer','-','uploads/files/l75hxdna0g318kc.jfif',5,2162162,0,13,1,'-','2026','INV-202607-15-530509','2026-07-15','TARUNA','BPOPP','2026-07-15','-','-','-','-','-','-','-','-','-','-','-'),(17,'B','-','Printer Epsav Workforce pro WF-C5390',1,'Printer','-','uploads/files/3tj718qyxngv4dz.jfif',1,6477477,0,4,1,'-','2026','INV-202607-15-530509','2026-07-15','TARUNA','BPOPP','2026-07-15','-','-','-','-','-','-','-','-','-','-','-'),(18,'B','-','Kursi Siswa Futura',2,'Kursi','-','uploads/files/zn1oka89y4bglj5.jfif',15,747747,0,5,1,'-','2026','inv-20260821-548808','2026-09-04','CV TARUNA','BPOPP','2026-08-21','-','-','-','-','-','-','-','-','-','-','-'),(19,'B','','Dispenser Polytron',14,'Dispenser','-','uploads/files/wujy93fsno8vdmt.webp',5,2387747,0,4,1,'-','2026','INV-20260821-548808','2026-09-04','CV TARUNA','BPOPP','2026-08-21','-','-','-','-','-','-','-','-','-','-','-'),(20,'B','-','Proyektor Epson EB-E 600',1,'Proyektor','-','uploads/files/bu3n4_8qecmit6a.webp',1,6977477,0,4,1,'-','2026','INV/20260827-562921','2026-08-27','CV TARUNA','BPOPP','2026-08-27','-','-','-','-','-','-','-','-','-','-','-'),(21,'B','-','Laptop Ram 166B, Stroge SSD I TB',1,'Laptop','-','uploads/files/b96_0h1k5twduqn.webp',1,21734234,0,13,1,'-','2026','12145255/INV/5P06AB0B615BIEDD','2026-09-30','CV DELAPAN BELAS','BOSP','2026-09-29','Laptop Ram 166B, Stroge SSD I TB','-','-','-','-','-','-','-','-','-','-'),(22,'B','','Monitor 30 Inchi',1,'Monitor','-','uploads/files/7a86mnx2kwpczv9.jfif',4,4171171,0,4,1,'-','2026','12145702/INV/P06ABOB7A5A14D5','2026-09-30','CV. ANANDA KARYA SAKTI','BOSP','2026-09-29','-','-','-','-','-','-','-','-','-','-','-'),(23,'B','-','Switch Hub 24 Port',6,'Switch Hub ','-','uploads/files/4u7ywmnejxgbfcv.jfif',4,2387387,0,4,1,'-','2026','12145861/INV/P06AB0B83E84463','2026-09-30','CV. WIJAYA MANDIRI','BOSP','2026-09-29','-','-','-','-','-','-','-','-','-','-','-'),(24,'B','-','Proyektor BENQ',1,'Proyektor','-','uploads/files/asc3mntzh5u6y4k.webp',5,6900000,0,4,1,'-','2026','12670510/INVPO64CV46D4','2026-10-26','KRISA WIBOWO INDO','BOSP','2026-10-22','-','-','-','-','-','-','-','-','-','-','-'),(25,'B','','Layar Proyektor Inforce',15,'Layar Proyektor','-','uploads/files/_g8ihcluxveqwof.webp',4,2180000,0,4,1,'-','2026','12670510/INVPO64CV46D4EC623','2026-10-26','KRISA WIBAWA INDO','BOSP','2026-10-22','-','-','-','-','-','-','-','-','-',NULL,'-'),(26,'B','-','Tandu Emergency Lipat 2 GA',7,'Tandu','-','uploads/files/et5g30r1k6ciw29.jfif',2,2500000,0,11,1,'-','2026','12706200/INV/PO6AD18B9EE37D4','2026-10-27','CV DELAPAN BELAS','BOSP','2026-10-24','-','-','-','-','-','-','-','-','-','-','-'),(27,'B','','Router Mikro tik 400 d Core Footer CCR 2216-1612X5-2XQ',6,'Router Mikro','-','uploads/files/x3n9tcqf1758zbk.webp',1,57770000,0,4,1,'-','2026','12706751/INV/PO6AD18BEDE632','2026-10-27','WIJAYA MANDIN','BOSP','2026-10-24','-','-','-','-','-','-','-','-','-','-','-'),(28,'B','','Buku Umum dan Buku TKA',10,'BUKU','-','uploads/files/ucgi6048tjv1rdq.jfif',255,109000000,0,9,1,'-','2026','9401687/INV/PO6995876290595','2026-02-24','CV. Aflah Jaya','BBM (BOS)','2026-02-23','-','-','-','-','-','-','-','-','-','-','-'),(29,'B','-','Buku Mtk dan Pengetahuan Alam - Buku dengan Kategori MTK dan Pengetahuan Alam',10,'BUKU','-','uploads/files/2cgnmhjltqorkpz.jfif',450,71800000,0,9,1,'-','2026','9401795/INV/P069958B746B774','2026-02-24','CV. Aflah Jaya','BBM (BOS)','2026-02-23','','-','-','-','-','-','-','-','-','-','-'),(30,'B','-','Buku MTK dan Pengetahuan Alam - Buku MTK dan Pengetahuan Alam',10,'BUKU','-','uploads/files/_lnyspkz1mqo6v5.jfif',255,58000000,0,9,1,'-','2026','9401795/INV/PO69958B746B774','2026-02-24','CV. Aflah Jaya','BBM (BOS)','2026-02-23','-','-','-','-','-','-','-','-','-','-','-'),(31,'B','-','Buku MTK dan Pengetahuan Alam - Buku MTK dan Pengetahuan Alam',10,'BUKU','-','uploads/files/n_9k42a61fevjgc.jfif',255,96600000,0,9,1,'-','2026','9401795/INV/PO69958B774','2026-02-24','CV. Aflah Jaya','BBM (BOS)','2026-02-23','-','-','-','-','-','-','-','-','-','-','-'),(32,'B','-','DRUM AKUSTIK',17,'DRUM','-','uploads/files/_ef95sn8jhvkur4.jfif',1,8500000,0,9,1,'-','2026','9999633/INV/PO69D74373269C2','2026-04-23','WIJAYA MANDIRI','BBM (BOS)','2026-02-23','-','-','-','-','-','-','-','-','-','-','-'),(33,'B','-','Keyboard / Orgen',17,'ORGEN','-','uploads/files/0qaonrvhyws6p52.jfif',1,9500000,0,1,1,'-','2026','9999709/INV/PO69D744603999C','2026-04-23','WIJAYA MANDIRI','BBM (BOS)','2026-04-22','-','-','-','-','-','-','-','-','-','-','-'),(34,'B','-','Buku Ilmu Sosial / Buku Ilmu Sosial',10,'BUKU','-','uploads/files/j58sx621hn97gtr.jfif',180,113000000,0,9,1,'-','2026','9994196/INV/PO69D71A2985D4B','2026-04-16','CV. Bisma Indonesia ','BBM (BOS)','2026-04-14','-','-','-','-','-','-','-','-','-','-','-'),(35,'B','-','Buku MTK dan Pengetahuan Alam - Buku MTK dan Pengetahuan Alam',10,'BUKU','-','uploads/files/0nvgbwsqo79eu83.jfif',255,88000000,0,9,1,'-','2026','9994380/INV/PO69D71B494A97E','2026-04-16','CV. Bisma Indonesia ','BBM (BOS)','2026-04-14','-','-','-','-','-','-','-','-','-','-','-'),(36,'B','-','Buku Geografi, Biografi, dan Sejarah dengan Kategori Geografi Biografi dan Sejarah',10,'BUKU','-','uploads/files/0g753p6syevbh48.jfif',180,115000000,0,9,1,'-','2026','9994587/INV/PO69D71C8306FBA','2026-04-16','CV. Bisma Indonesia ','BBM (BOS)','2026-04-14','-','-','-','-','-','-','-','-','-','-','-'),(37,'B','-','Buku MTK dan Pengetahuan Alam',10,'BUKU','-','uploads/files/kxi1ctlmf5zeo89.jfif',255,99000000,0,9,1,'-','2026','11564885/INV/PO6A8F9506A3BC6','2026-08-28','Berlian Agung Dewata','BBM (BOS)','2026-08-28','','-','-','-','-','-','-','-','-','-','-'),(38,'B','-','Buku Ilmu Sosial - Buku dengan Kategori Sosial',10,'BUKU','-','uploads/files/_24mhkanjdwbyi7.jfif',180,136000000,0,9,1,'-','2026','11564885/INV/PO6A8F9506A33C6','2026-08-28','Berlian Agung Dewata','BBM (BOS)','2026-08-28','-','-','-','-','-','-','-','-','-','-','-'),(39,'B','-','Buku Umum ',10,'BUKU','-','uploads/files/s5hur1bt79cgo2j.jfif',150,198000000,0,9,1,'-','2026','2608260415441030126','2026-08-28','CV. AZKA PRESTASI (PT)','BBM (BOS)','2026-08-28','-','-','-','-','-','-','-','-','-','-','-'),(40,'B','-','Buku Ilmu Bahasa - Buku Ilmu Bahasa Pra 002',5,'BUKU ','-','uploads/files/hr5jnlof8u3ygqi.jfif',440,114000000,0,9,1,'-','2026','2608260415441030126','2026-08-28','CV. AZKA PRESTASI (PT)','BBM (BOS)','2026-08-28','-','-','-','-','-','-','-','-','-','-','-');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `Id_Kategori` int(15) NOT NULL AUTO_INCREMENT,
  `Kategori` varchar(45) NOT NULL,
  PRIMARY KEY (`Id_Kategori`),
  UNIQUE KEY `uq_kategori_nama` (`Kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Barang Elektronik'),(16,'Kendaraan dan Transportasi'),(3,'Perabot Sekolah'),(17,'Peralatan dan Seni Budaya'),(13,'Peralatan Instalansi Air'),(12,'Peralatan Instalansi Listrik'),(4,'Peralatan Kantor'),(9,'Peralatan Keamanan'),(8,'Peralatan Kebersihan'),(6,'Peralatan Laboratorium'),(7,'Peralatan Olahraga'),(5,'Peralatan Pembelajaran'),(11,'Peralatan Teknologi Informasi'),(15,'Perlengkapan Kegiataan Sekolah'),(10,'Perlengkapan Perpustakaan'),(14,'Perlengkapan Tata Usaha'),(2,'Sarana dan Prasarana');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kondisi`
--

DROP TABLE IF EXISTS `kondisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kondisi` (
  `Id_Kondisi` int(15) NOT NULL AUTO_INCREMENT,
  `Kondisi` varchar(45) NOT NULL,
  PRIMARY KEY (`Id_Kondisi`),
  UNIQUE KEY `uq_kondisi_nama` (`Kondisi`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kondisi`
--

LOCK TABLES `kondisi` WRITE;
/*!40000 ALTER TABLE `kondisi` DISABLE KEYS */;
INSERT INTO `kondisi` VALUES (1,'Baik'),(6,'Dalam Perbaikan'),(8,'Hilang'),(3,'Rusak Berat'),(2,'Rusak Ringan'),(4,'Rusak Sedang'),(5,'Tidak Berfungsi'),(7,'Tidak Layak Pakai');
/*!40000 ALTER TABLE `kondisi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permissions` (
  `permission_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `action_name` varchar(255) NOT NULL,
  PRIMARY KEY (`permission_id`),
  UNIQUE KEY `uq_role_permissions` (`role_id`,`page_name`,`action_name`),
  KEY `idx_role_permissions_role_id` (`role_id`),
  KEY `idx_role_permissions_page_action` (`page_name`,`action_name`),
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (3,1,'barang','add'),(6,1,'barang','delete'),(4,1,'barang','edit'),(5,1,'barang','editfield'),(7,1,'barang','import_data'),(1,1,'barang','list'),(2,1,'barang','view'),(10,1,'kategori','add'),(13,1,'kategori','delete'),(11,1,'kategori','edit'),(12,1,'kategori','editfield'),(14,1,'kategori','import_data'),(8,1,'kategori','list'),(9,1,'kategori','view'),(17,1,'kondisi','add'),(20,1,'kondisi','delete'),(18,1,'kondisi','edit'),(19,1,'kondisi','editfield'),(21,1,'kondisi','import_data'),(15,1,'kondisi','list'),(16,1,'kondisi','view'),(41,1,'role_permissions','add'),(44,1,'role_permissions','delete'),(42,1,'role_permissions','edit'),(43,1,'role_permissions','editfield'),(39,1,'role_permissions','list'),(40,1,'role_permissions','view'),(47,1,'roles','add'),(50,1,'roles','delete'),(48,1,'roles','edit'),(49,1,'roles','editfield'),(45,1,'roles','list'),(46,1,'roles','view'),(24,1,'ruang','add'),(27,1,'ruang','delete'),(25,1,'ruang','edit'),(26,1,'ruang','editfield'),(28,1,'ruang','import_data'),(22,1,'ruang','list'),(23,1,'ruang','view'),(37,1,'user','accountedit'),(38,1,'user','accountview'),(31,1,'user','add'),(34,1,'user','delete'),(32,1,'user','edit'),(33,1,'user','editfield'),(35,1,'user','import_data'),(29,1,'user','list'),(36,1,'user','userregister'),(30,1,'user','view'),(53,2,'barang','add'),(56,2,'barang','delete'),(54,2,'barang','edit'),(55,2,'barang','editfield'),(57,2,'barang','import_data'),(51,2,'barang','list'),(52,2,'barang','view'),(60,2,'kategori','add'),(63,2,'kategori','delete'),(61,2,'kategori','edit'),(62,2,'kategori','editfield'),(64,2,'kategori','import_data'),(58,2,'kategori','list'),(59,2,'kategori','view'),(67,2,'kondisi','add'),(70,2,'kondisi','delete'),(68,2,'kondisi','edit'),(69,2,'kondisi','editfield'),(71,2,'kondisi','import_data'),(65,2,'kondisi','list'),(66,2,'kondisi','view'),(74,2,'ruang','add'),(77,2,'ruang','delete'),(75,2,'ruang','edit'),(76,2,'ruang','editfield'),(78,2,'ruang','import_data'),(72,2,'ruang','list'),(73,2,'ruang','view'),(80,2,'user','accountedit'),(81,2,'user','accountview'),(79,2,'user','userregister');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) NOT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `uq_roles_role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrator'),(2,'User');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ruang`
--

DROP TABLE IF EXISTS `ruang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ruang` (
  `Id_Ruangan` int(15) NOT NULL AUTO_INCREMENT,
  `Ruangan` varchar(35) NOT NULL,
  PRIMARY KEY (`Id_Ruangan`),
  UNIQUE KEY `uq_ruang_nama` (`Ruangan`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ruang`
--

LOCK TABLES `ruang` WRITE;
/*!40000 ALTER TABLE `ruang` DISABLE KEYS */;
INSERT INTO `ruang` VALUES (19,'Aula'),(14,'Halaman '),(8,'Laboratorium Bahasa'),(7,'Laboratorium IPA'),(18,'Lapangan Basket'),(16,'Lapangan Futsal'),(17,'Lapangan Tenis'),(15,'Masjid'),(9,'Perpustakaan'),(13,'Ruang Guru'),(6,'Ruang Kelas'),(10,'Ruang Kepala Sekolah'),(12,'Ruang Kurikulum'),(5,'Ruang Lab Komputer'),(1,'Ruang Manager Umum'),(2,'Ruang Marketing'),(3,'Ruang Tamu'),(4,'Ruang TU'),(11,'UKS');
/*!40000 ALTER TABLE `ruang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(15) NOT NULL AUTO_INCREMENT,
  `username` varchar(45) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(45) NOT NULL,
  `email` varchar(100) NOT NULL,
  `photo` varchar(500) NOT NULL DEFAULT '',
  `login_session_key` varchar(255) DEFAULT NULL,
  `email_status` varchar(255) DEFAULT NULL,
  `password_expire_date` datetime DEFAULT NULL,
  `password_reset_key` varchar(255) DEFAULT NULL,
  `user_role_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_username` (`username`),
  UNIQUE KEY `uq_user_email` (`email`),
  KEY `idx_user_role_id` (`user_role_id`),
  CONSTRAINT `fk_user_role` FOREIGN KEY (`user_role_id`) REFERENCES `roles` (`role_id`) ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','$2y$12$roowI0C.Rww04/GOxyupsOCWBa1QOF9yOc7slacsu8mhBFc.fMhGe','Administrator','admin@inventarisbarang.local','',NULL,NULL,NULL,NULL,1),(2,'user','$2y$12$vq/hNYK1l9qUYwghG29lQ.Gagm1CCs1ZHZGJBeur/vBvBLzA257zS','Pengguna','ambulusman@gmail.com','uploads/files/o832wqjd14xrmzy.png',NULL,NULL,NULL,NULL,2);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'inventaris_baru'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-14 11:44:43
