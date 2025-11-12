/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - dbkrs
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dbkrs` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `dbkrs`;

/*Table structure for table `nilai` */

DROP TABLE IF EXISTS `nilai`;

CREATE TABLE `nilai` (
  `kode_kul` varchar(7) DEFAULT NULL,
  `nim` char(12) DEFAULT NULL,
  `nilai` char(1) DEFAULT NULL,
  KEY `fk_kodekul_nilai` (`kode_kul`),
  KEY `fk_nim_nilai` (`nim`),
  CONSTRAINT `fk_kodekul_nilai` FOREIGN KEY (`kode_kul`) REFERENCES `tbkuliah` (`kode_kul`) ON DELETE CASCADE,
  CONSTRAINT `fk_nim_nilai` FOREIGN KEY (`nim`) REFERENCES `tbmhs` (`nim`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `nilai` */

/*Table structure for table `tbdosen` */

DROP TABLE IF EXISTS `tbdosen`;

CREATE TABLE `tbdosen` (
  `nip` varchar(20) NOT NULL,
  `nama` varchar(30) DEFAULT NULL,
  `kelamin` varchar(10) DEFAULT NULL,
  `agama` varchar(15) DEFAULT NULL,
  `alamat` varchar(70) DEFAULT NULL,
  PRIMARY KEY (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbdosen` */

/*Table structure for table `tbjadwal` */

DROP TABLE IF EXISTS `tbjadwal`;

CREATE TABLE `tbjadwal` (
  `kode_kul` varchar(7) DEFAULT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `hari` varchar(8) DEFAULT NULL,
  `waktu` date DEFAULT NULL,
  `tempat` varchar(15) DEFAULT NULL,
  KEY `fk_kul_jadwal` (`kode_kul`),
  KEY `fk_nip_jadwal` (`nip`),
  CONSTRAINT `fk_kul_jadwal` FOREIGN KEY (`kode_kul`) REFERENCES `tbkuliah` (`kode_kul`) ON DELETE CASCADE,
  CONSTRAINT `fk_nip_jadwal` FOREIGN KEY (`nip`) REFERENCES `tbdosen` (`nip`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbjadwal` */

/*Table structure for table `tbkuliah` */

DROP TABLE IF EXISTS `tbkuliah`;

CREATE TABLE `tbkuliah` (
  `kode_kul` varchar(7) NOT NULL,
  `nama_kul` varchar(30) DEFAULT NULL,
  `sks` tinyint(4) DEFAULT NULL,
  `semester` tinyint(4) DEFAULT NULL,
  PRIMARY KEY (`kode_kul`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbkuliah` */

insert  into `tbkuliah`(`kode_kul`,`nama_kul`,`sks`,`semester`) values 
('PIX0311','Pemrograman Internet',3,3),
('PIX0312','Teknologi Basis Data',3,1);

/*Table structure for table `tbmhs` */

DROP TABLE IF EXISTS `tbmhs`;

CREATE TABLE `tbmhs` (
  `nim` char(12) NOT NULL,
  `nama` varchar(25) DEFAULT NULL,
  `kelamin` varchar(10) DEFAULT NULL,
  `agama` varchar(15) DEFAULT NULL,
  `alamat` varchar(70) DEFAULT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

/*Data for the table `tbmhs` */

insert  into `tbmhs`(`nim`,`nama`,`kelamin`,`agama`,`alamat`) values 
('25004505039','Andik Firmansyah','Laki-laki','Islam','Pulau Bungin 52 Denpasar');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
