-- B.O.O.K. — volcado de book_db generado desde las migraciones y seeders de Laravel.
-- Fuente de verdad: database/migrations y database/seeders (php artisan migrate --seed).
-- Este archivo es solo de referencia; MariaDB/MySQL, 2026-12-11.

CREATE DATABASE IF NOT EXISTS book_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_db;
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: book_db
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
-- Table structure for table `autores`
--

DROP TABLE IF EXISTS `autores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `autores` (
  `autorId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombreCompleto` varchar(150) NOT NULL,
  `nacionalidad` varchar(60) DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  `biografia` text DEFAULT NULL,
  `anioNacimiento` smallint(5) unsigned DEFAULT NULL,
  `rutaFoto` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`autorId`),
  UNIQUE KEY `autores_nombrecompleto_unique` (`nombreCompleto`),
  KEY `autores_activo_index` (`activo`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `autores`
--

LOCK TABLES `autores` WRITE;
/*!40000 ALTER TABLE `autores` DISABLE KEYS */;
INSERT INTO `autores` VALUES
(1,'Ramón Amaya Amador','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(2,'Lucila Gamero de Medina','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(3,'Froylán Turcios','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(4,'Clementina Suárez','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(5,'Lucía Mejía Paz','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(6,'Carlos Turcios Reyes','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(7,'Ana Lagos Ortiz','Salvadoreña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(8,'Diego Fuentes Mora','Guatemalteca',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(9,'Marta Zelaya Cruz','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(10,'Jorge Andino Ríos','Nicaragüense',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(11,'Sofía Bonilla Paz','Costarricense',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(12,'Héctor Medina Lara','Mexicana',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(13,'Elena Castro Vidal','Española',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1),
(14,'Luis Ordóñez Sierra','Hondureña',1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,1);
/*!40000 ALTER TABLE `autores` ENABLE KEYS */;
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
  `expiration` bigint(20) NOT NULL,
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
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `categoriaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `seccionTienda` varchar(60) DEFAULT NULL,
  `estadoRegistroId` bigint(20) unsigned NOT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`categoriaId`),
  UNIQUE KEY `categorias_codigo_unique` (`codigo`),
  UNIQUE KEY `categorias_nombre_unique` (`nombre`),
  KEY `categorias_estadoregistroid_index` (`estadoRegistroId`),
  CONSTRAINT `categorias_estadoregistroid_foreign` FOREIGN KEY (`estadoRegistroId`) REFERENCES `estadosregistro` (`estadoRegistroId`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES
(1,'CAT-NOV','Novela','Narrativa de ficción','Pasillo A',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(2,'CAT-TEC','Tecnología','Programación, redes y sistemas','Pasillo B',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(3,'CAT-HIS','Historia','Historia universal y de Honduras','Pasillo C',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(4,'CAT-INF','Infantil y juvenil','Lecturas para niños y jóvenes','Pasillo D',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(5,'CAT-POE','Poesía','Antologías y poemarios','Pasillo A',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(6,'CAT-CIE','Ciencia','Divulgación científica','Pasillo E',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(7,'CAT-DES','Desarrollo personal','Hábitos, finanzas y liderazgo','Pasillo E',2,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(8,'CAT-HON','Literatura hondureña','Autores nacionales','Pasillo F',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL);
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `clienteId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `nombreCompleto` varchar(150) NOT NULL,
  `rtnIdentidad` varchar(20) DEFAULT NULL COMMENT 'RTN (14) o DNI (13 dígitos)',
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccionEnvio` varchar(255) DEFAULT NULL,
  `estadoRegistroId` bigint(20) unsigned NOT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`clienteId`),
  UNIQUE KEY `clientes_codigo_unique` (`codigo`),
  UNIQUE KEY `clientes_correo_unique` (`correo`),
  UNIQUE KEY `clientes_rtnidentidad_unique` (`rtnIdentidad`),
  KEY `clientes_nombrecompleto_index` (`nombreCompleto`),
  KEY `clientes_estadoregistroid_index` (`estadoRegistroId`),
  CONSTRAINT `clientes_estadoregistroid_foreign` FOREIGN KEY (`estadoRegistroId`) REFERENCES `estadosregistro` (`estadoRegistroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckClientesRtnIdentidad` CHECK (`rtnIdentidad` is null or `rtnIdentidad` regexp '^[0-9]{13,14}$')
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES
(1,'CLI-000001','Carla Rivera Reyes','0601198000001','carla.rivera1@correo.test','9100-1000','Barrio Reyes, Choluteca',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(2,'CLI-000002','Mario Cruz Zelaya','0601198100002','mario.cruz2@correo.test','9113-1037','Barrio Zelaya, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(3,'CLI-000003','Lucía Martínez Castillo','0601198200003','lucia.martinez3@correo.test','9126-1074','Barrio Castillo, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(4,'CLI-000004','José López Ortiz','0601198300004','jose.lopez4@correo.test','9139-1111','Barrio Ortiz, La Ceiba',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(5,'CLI-000005','Andrea Hernández Pineda',NULL,'andrea.hernandez5@correo.test','9152-1148','Barrio Pineda, Comayagua',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(6,'CLI-000006','Luis Mejía Aguilar','0601198500006','luis.mejia6@correo.test','9165-1185','Barrio Aguilar, Danlí',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(7,'CLI-000007','Daniela Flores Matute','0601198600007','daniela.flores7@correo.test','9178-1222','Barrio Matute, San Lorenzo',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(8,'CLI-000008','Óscar Reyes Sánchez','0601198700008','oscar.reyes8@correo.test','9191-1259','Barrio Sánchez, Choluteca',2,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(9,'CLI-000009','Gabriela Zelaya Banegas','0601198800009','gabriela.zelaya9@correo.test','9204-1296','Barrio Banegas, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(10,'CLI-000010','Kevin Castillo Ramos',NULL,'kevin.castillo10@correo.test','9217-1333','Barrio Ramos, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(11,'CLI-000011','Paola Ortiz Ponce','0601199000011','paola.ortiz11@correo.test','9230-1370','Barrio Ponce, La Ceiba',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(12,'CLI-000012','Fernando Pineda Valladares','0601199100012','fernando.pineda12@correo.test','9243-1407','Barrio Valladares, Comayagua',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(13,'CLI-000013','Valeria Aguilar Ordóñez','0601199200013','valeria.aguilar13@correo.test','9256-1444','Barrio Ordóñez, Danlí',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(14,'CLI-000014','Ricardo Matute Carranza','0601199300014','ricardo.matute14@correo.test','9269-1481','Barrio Carranza, San Lorenzo',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(15,'CLI-000015','Sofía Sánchez Molina',NULL,'sofia.sanchez15@correo.test','9282-1518','Barrio Molina, Choluteca',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(16,'CLI-000016','Javier Banegas Funes','0601199500016','javier.banegas16@correo.test','9295-1555','Barrio Funes, Tegucigalpa',2,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(17,'CLI-000017','Mariela Ramos Paz','0601199600017','mariela.ramos17@correo.test','9308-1592','Barrio Paz, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(18,'CLI-000018','Allan Ponce Andino','0601199700018','allan.ponce18@correo.test','9321-1629','Barrio Andino, La Ceiba',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(19,'CLI-000019','Karen Valladares Rivera','0601199800019','karen.valladares19@correo.test','9334-1666','Barrio Rivera, Comayagua',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(20,'CLI-000020','Erick Ordóñez Cruz',NULL,'erick.ordonez20@correo.test','9347-1703','Barrio Cruz, Danlí',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(21,'CLI-000021','Nicole Carranza Martínez','0601200000021','nicole.carranza21@correo.test','9360-1740','Barrio Martínez, San Lorenzo',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(22,'CLI-000022','Roberto Molina López','0601200100022','roberto.molina22@correo.test','9373-1777','Barrio López, Choluteca',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(23,'CLI-000023','Alejandra Funes Hernández','0601200200023','alejandra.funes23@correo.test','9386-1814','Barrio Hernández, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(24,'CLI-000024','Josué Paz Mejía','0601200300024','josue.paz24@correo.test','9399-1851','Barrio Mejía, San Pedro Sula',2,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(25,'CLI-000025','Fátima Andino Flores',NULL,'fatima.andino25@correo.test','9412-1888','Barrio Flores, La Ceiba',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(26,'CLI-000026','Cliente de Prueba',NULL,'cliente@book.test',NULL,NULL,1,1,NULL,NULL,'2026-12-11 17:45:41','2026-12-11 17:45:41',NULL);
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detallefacturas`
--

DROP TABLE IF EXISTS `detallefacturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detallefacturas` (
  `detalleFacturaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `facturaId` bigint(20) unsigned NOT NULL,
  `libroId` bigint(20) unsigned NOT NULL,
  `modalidadLibroId` bigint(20) unsigned NOT NULL,
  `isbn` varchar(13) NOT NULL,
  `tituloLibro` varchar(200) NOT NULL,
  `cantidad` int(10) unsigned NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `subtotalLinea` decimal(10,2) GENERATED ALWAYS AS (`cantidad` * `precioUnitario`) STORED,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`detalleFacturaId`),
  UNIQUE KEY `uqDetalleFacturasLinea` (`facturaId`,`libroId`,`modalidadLibroId`),
  KEY `detallefacturas_libroid_index` (`libroId`),
  KEY `detallefacturas_modalidadlibroid_index` (`modalidadLibroId`),
  CONSTRAINT `detallefacturas_facturaid_foreign` FOREIGN KEY (`facturaId`) REFERENCES `facturas` (`facturaId`) ON UPDATE CASCADE,
  CONSTRAINT `detallefacturas_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON UPDATE CASCADE,
  CONSTRAINT `detallefacturas_modalidadlibroid_foreign` FOREIGN KEY (`modalidadLibroId`) REFERENCES `modalidadeslibro` (`modalidadLibroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckDetalleFacturasCantidad` CHECK (`cantidad` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detallefacturas`
--

LOCK TABLES `detallefacturas` WRITE;
/*!40000 ALTER TABLE `detallefacturas` DISABLE KEYS */;
INSERT INTO `detallefacturas` VALUES
(1,1,8,1,'9789992600008','Redes para principiantes',2,610.00,1220.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(2,1,19,2,'9789992600019','Volcanes de Centroamérica',1,350.00,350.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(3,2,7,2,'9789992600007','Diseño web accesible',1,450.00,450.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(4,2,15,1,'9789992600015','Versos de agua y sal',1,230.00,230.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(5,2,26,1,'9789992600026','Memorias de un cafetal',2,410.00,820.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(6,3,13,1,'9789992600013','Cuentos del río Choluteca',1,200.00,200.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(7,4,1,1,'9789992600001','Prisión verde',1,350.00,350.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(8,4,20,1,'9789992600020','Finanzas para jóvenes',2,300.00,600.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(9,5,25,2,'9789992600025','Sombras en el malecón',1,260.00,260.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(10,6,4,1,'9789992600004','Corriente lírica',2,250.00,500.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(11,6,23,1,'9789992600023','Lluvia sobre Tegucigalpa',1,390.00,390.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(12,7,11,2,'9789992600011','Crónicas de la Independencia',1,300.00,300.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(13,7,22,1,'9789992600022','La casa de las buganvilias',2,420.00,840.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(14,7,30,1,'9789992600030','Cartas desde Amapala',2,310.00,620.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(15,8,5,2,'9789992600005','Laravel paso a paso',1,780.00,780.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(16,8,16,2,'9789992600016','Antología del Golfo de Fonseca',1,150.00,150.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(17,9,7,2,'9789992600007','Diseño web accesible',1,450.00,450.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(18,9,15,1,'9789992600015','Versos de agua y sal',1,230.00,230.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(19,9,26,1,'9789992600026','Memorias de un cafetal',2,410.00,820.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(20,10,13,1,'9789992600013','Cuentos del río Choluteca',1,200.00,200.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(21,11,2,2,'9789992600002','Blanca Olmedo',1,320.00,320.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(22,11,13,2,'9789992600013','Cuentos del río Choluteca',1,200.00,200.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(23,12,6,2,'9789992600006','Bases de datos con MySQL',1,520.00,520.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(24,12,19,2,'9789992600019','Volcanes de Centroamérica',1,350.00,350.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(25,13,11,2,'9789992600011','Crónicas de la Independencia',1,300.00,300.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(26,13,25,2,'9789992600025','Sombras en el malecón',1,260.00,260.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(27,14,17,2,'9789992600017','El universo en un grano de arena',1,480.00,480.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(28,14,29,2,'9789992600029','Mitos y leyendas hondureñas',1,270.00,270.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(29,15,5,2,'9789992600005','Laravel paso a paso',1,780.00,780.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(30,15,23,2,'9789992600023','Lluvia sobre Tegucigalpa',1,390.00,390.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(31,16,9,2,'9789992600009','Breve historia de Honduras',1,410.00,410.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(32,16,27,2,'9789992600027','Programación en PHP moderno',1,690.00,690.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(33,17,4,2,'9789992600004','Corriente lírica',1,250.00,250.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(34,17,16,2,'9789992600016','Antología del Golfo de Fonseca',1,150.00,150.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(35,18,7,2,'9789992600007','Diseño web accesible',1,450.00,450.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(36,18,20,2,'9789992600020','Finanzas para jóvenes',1,300.00,300.00,'2026-12-11 17:45:34','2026-12-11 17:45:34');
/*!40000 ALTER TABLE `detallefacturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalleordenesventa`
--

DROP TABLE IF EXISTS `detalleordenesventa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalleordenesventa` (
  `detalleOrdenVentaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ordenVentaId` bigint(20) unsigned NOT NULL,
  `libroId` bigint(20) unsigned NOT NULL,
  `modalidadLibroId` bigint(20) unsigned NOT NULL,
  `cantidad` int(10) unsigned NOT NULL,
  `precioUnitario` decimal(10,2) NOT NULL,
  `subtotalLinea` decimal(10,2) GENERATED ALWAYS AS (`cantidad` * `precioUnitario`) STORED,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`detalleOrdenVentaId`),
  UNIQUE KEY `uqDetalleOrdenesVentaLinea` (`ordenVentaId`,`libroId`,`modalidadLibroId`),
  KEY `detalleordenesventa_libroid_index` (`libroId`),
  KEY `detalleordenesventa_modalidadlibroid_index` (`modalidadLibroId`),
  CONSTRAINT `detalleordenesventa_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON UPDATE CASCADE,
  CONSTRAINT `detalleordenesventa_modalidadlibroid_foreign` FOREIGN KEY (`modalidadLibroId`) REFERENCES `modalidadeslibro` (`modalidadLibroId`) ON UPDATE CASCADE,
  CONSTRAINT `detalleordenesventa_ordenventaid_foreign` FOREIGN KEY (`ordenVentaId`) REFERENCES `ordenesventa` (`ordenVentaId`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ckDetalleOrdenesVentaCantidad` CHECK (`cantidad` > 0),
  CONSTRAINT `ckDetalleOrdenesVentaPrecio` CHECK (`precioUnitario` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalleordenesventa`
--

LOCK TABLES `detalleordenesventa` WRITE;
/*!40000 ALTER TABLE `detalleordenesventa` DISABLE KEYS */;
INSERT INTO `detalleordenesventa` VALUES
(1,1,1,1,1,350.00,350.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(2,2,8,1,2,610.00,1220.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(3,2,19,2,1,350.00,350.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(4,3,15,1,1,230.00,230.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(5,3,26,1,2,410.00,820.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(6,3,7,2,1,450.00,450.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(7,4,22,1,2,420.00,840.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(8,5,29,1,1,270.00,270.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(9,5,10,1,2,540.00,1080.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(10,6,6,2,1,520.00,520.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(11,6,17,1,1,480.00,480.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(12,6,28,1,2,720.00,1440.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(13,7,13,1,1,200.00,200.00,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(14,8,20,1,2,300.00,600.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(15,8,1,1,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(16,9,27,1,1,690.00,690.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(17,9,8,1,2,610.00,1220.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(18,9,19,2,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(19,10,4,1,2,250.00,500.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(20,11,11,2,1,300.00,300.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(21,11,22,1,2,420.00,840.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(22,12,18,1,2,390.00,780.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(23,12,29,1,1,270.00,270.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(24,12,10,1,2,540.00,1080.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(25,13,25,2,1,260.00,260.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(26,14,2,2,1,320.00,320.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(27,14,13,1,1,200.00,200.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(28,15,9,1,1,410.00,410.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(29,15,20,1,2,300.00,600.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(30,15,1,1,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(31,16,16,2,1,150.00,150.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(32,17,23,1,1,390.00,390.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(33,17,4,1,2,250.00,500.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(34,18,30,1,2,310.00,620.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(35,18,11,2,1,300.00,300.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(36,18,22,1,2,420.00,840.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(37,19,7,2,1,450.00,450.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(38,20,14,1,2,190.00,380.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(39,20,25,2,1,260.00,260.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(40,21,21,1,1,280.00,280.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(41,21,2,2,1,320.00,320.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(42,21,13,1,1,200.00,200.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(43,22,28,1,2,720.00,1440.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(44,23,5,2,1,780.00,780.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(45,23,16,2,1,150.00,150.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(46,24,12,1,2,180.00,360.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(47,24,23,1,1,390.00,390.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(48,24,4,1,2,250.00,500.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(49,25,19,2,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(50,26,26,1,2,410.00,820.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(51,26,7,2,1,450.00,450.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(52,27,3,1,1,280.00,280.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(53,27,14,1,2,190.00,380.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(54,27,25,2,1,260.00,260.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(55,28,10,1,2,540.00,1080.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(56,29,17,1,1,480.00,480.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(57,29,28,1,2,720.00,1440.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(58,30,24,1,2,360.00,720.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(59,30,5,2,1,780.00,780.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(60,30,16,2,1,150.00,150.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(61,31,1,1,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(62,32,8,1,2,610.00,1220.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(63,32,19,2,1,350.00,350.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(64,33,15,1,1,230.00,230.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(65,33,26,1,2,410.00,820.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(66,33,7,2,1,450.00,450.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(67,34,22,1,2,420.00,840.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(68,35,29,1,1,270.00,270.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(69,35,10,1,2,540.00,1080.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(70,36,6,2,1,520.00,520.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(71,36,17,1,1,480.00,480.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(72,36,28,1,2,720.00,1440.00,'2026-12-11 17:45:32','2026-12-11 17:45:32'),
(73,37,13,1,1,200.00,200.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(74,38,20,1,2,300.00,600.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(75,38,1,1,1,350.00,350.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(76,39,27,1,1,690.00,690.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(77,39,8,1,2,610.00,1220.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(78,39,19,2,1,350.00,350.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(79,40,4,1,2,250.00,500.00,'2026-12-11 17:45:33','2026-12-11 17:45:33'),
(80,41,2,2,1,320.00,320.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(81,41,13,2,1,200.00,200.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(82,42,6,2,1,520.00,520.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(83,42,19,2,1,350.00,350.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(84,43,11,2,1,300.00,300.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(85,43,25,2,1,260.00,260.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(86,44,17,2,1,480.00,480.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(87,44,29,2,1,270.00,270.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(88,45,23,2,1,390.00,390.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(89,45,5,2,1,780.00,780.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(90,46,27,2,1,690.00,690.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(91,46,9,2,1,410.00,410.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(92,47,4,2,1,250.00,250.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(93,47,16,2,1,150.00,150.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(94,48,7,2,1,450.00,450.00,'2026-12-11 17:45:34','2026-12-11 17:45:34'),
(95,48,20,2,1,300.00,300.00,'2026-12-11 17:45:34','2026-12-11 17:45:34');
/*!40000 ALTER TABLE `detalleordenesventa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadosfactura`
--

DROP TABLE IF EXISTS `estadosfactura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadosfactura` (
  `estadoFacturaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoFacturaId`),
  UNIQUE KEY `estadosfactura_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadosfactura`
--

LOCK TABLES `estadosfactura` WRITE;
/*!40000 ALTER TABLE `estadosfactura` DISABLE KEYS */;
INSERT INTO `estadosfactura` VALUES
(1,'EMITIDA','Emitida','Factura generada, pendiente de pago',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'PAGADA','Pagada','Pago registrado (simulado)',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'ANULADA','Anulada','Factura sin efecto; requiere motivo',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadosfactura` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadoslicencia`
--

DROP TABLE IF EXISTS `estadoslicencia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadoslicencia` (
  `estadoLicenciaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoLicenciaId`),
  UNIQUE KEY `estadoslicencia_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadoslicencia`
--

LOCK TABLES `estadoslicencia` WRITE;
/*!40000 ALTER TABLE `estadoslicencia` DISABLE KEYS */;
INSERT INTO `estadoslicencia` VALUES
(1,'ACTIVA','Activa','El cliente puede abrir el lector virtual',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'REVOCADA','Revocada','Acceso retirado (por ejemplo, factura anulada)',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadoslicencia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadosnotificacion`
--

DROP TABLE IF EXISTS `estadosnotificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadosnotificacion` (
  `estadoNotificacionId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoNotificacionId`),
  UNIQUE KEY `estadosnotificacion_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadosnotificacion`
--

LOCK TABLES `estadosnotificacion` WRITE;
/*!40000 ALTER TABLE `estadosnotificacion` DISABLE KEYS */;
INSERT INTO `estadosnotificacion` VALUES
(1,'PENDIENTE','Pendiente','Aún no se ha enviado correo',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'NOTIFICADO','Notificado','Correo de disponibilidad enviado',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'COMPRADO','Comprado','El cliente ya compró el libro',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadosnotificacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadosorden`
--

DROP TABLE IF EXISTS `estadosorden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadosorden` (
  `estadoOrdenId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoOrdenId`),
  UNIQUE KEY `estadosorden_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadosorden`
--

LOCK TABLES `estadosorden` WRITE;
/*!40000 ALTER TABLE `estadosorden` DISABLE KEYS */;
INSERT INTO `estadosorden` VALUES
(1,'PENDIENTE','Pendiente','Orden en preparación; su detalle se puede editar',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'CONFIRMADA','Confirmada','Existencias reservadas; lista para facturar',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'FACTURADA','Facturada','Tiene una factura vigente',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(4,'ENVIADA','Enviada','Ejemplares físicos despachados',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(5,'ENTREGADA','Entregada','Orden completada',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(6,'CANCELADA','Cancelada','Orden anulada; existencias devueltas',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadosorden` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadosregistro`
--

DROP TABLE IF EXISTS `estadosregistro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadosregistro` (
  `estadoRegistroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoRegistroId`),
  UNIQUE KEY `estadosregistro_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadosregistro`
--

LOCK TABLES `estadosregistro` WRITE;
/*!40000 ALTER TABLE `estadosregistro` DISABLE KEYS */;
INSERT INTO `estadosregistro` VALUES
(1,'ACTIVO','Activo','Registro habilitado para operar',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'INACTIVO','Inactivo','Registro deshabilitado; se conserva por historial',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadosregistro` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadosreposicion`
--

DROP TABLE IF EXISTS `estadosreposicion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadosreposicion` (
  `estadoReposicionId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`estadoReposicionId`),
  UNIQUE KEY `estadosreposicion_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadosreposicion`
--

LOCK TABLES `estadosreposicion` WRITE;
/*!40000 ALTER TABLE `estadosreposicion` DISABLE KEYS */;
INSERT INTO `estadosreposicion` VALUES
(1,'BORRADOR','Borrador','Entrada en captura; no afecta existencias',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'CONFIRMADA','Confirmada','Existencias sumadas al inventario',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'ANULADA','Anulada','Entrada sin efecto',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `estadosreposicion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facturas`
--

DROP TABLE IF EXISTS `facturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturas` (
  `facturaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numeroFactura` varchar(25) NOT NULL COMMENT 'Formato 000-001-01-00000001',
  `ordenVentaId` bigint(20) unsigned NOT NULL,
  `nombreCliente` varchar(150) NOT NULL,
  `rtnIdentidadCliente` varchar(20) DEFAULT NULL,
  `fechaEmision` datetime NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tasaImpuesto` decimal(5,2) NOT NULL DEFAULT 15.00 COMMENT 'ISV vigente al emitir (%)',
  `impuesto` decimal(10,2) GENERATED ALWAYS AS (round((`subtotal` - `descuento`) * `tasaImpuesto` / 100,2)) STORED,
  `total` decimal(10,2) GENERATED ALWAYS AS (`subtotal` - `descuento` + round((`subtotal` - `descuento`) * `tasaImpuesto` / 100,2)) STORED,
  `metodoPagoId` bigint(20) unsigned NOT NULL,
  `estadoFacturaId` bigint(20) unsigned NOT NULL,
  `fechaPago` datetime DEFAULT NULL,
  `fechaAnulacion` datetime DEFAULT NULL,
  `motivoAnulacion` varchar(255) DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`facturaId`),
  UNIQUE KEY `facturas_numerofactura_unique` (`numeroFactura`),
  KEY `facturas_estadofacturaid_fechaemision_index` (`estadoFacturaId`,`fechaEmision`),
  KEY `facturas_ordenventaid_index` (`ordenVentaId`),
  KEY `facturas_nombrecliente_index` (`nombreCliente`),
  KEY `facturas_rtnidentidadcliente_index` (`rtnIdentidadCliente`),
  KEY `facturas_fechaemision_index` (`fechaEmision`),
  KEY `facturas_metodopagoid_index` (`metodoPagoId`),
  CONSTRAINT `facturas_estadofacturaid_foreign` FOREIGN KEY (`estadoFacturaId`) REFERENCES `estadosfactura` (`estadoFacturaId`) ON UPDATE CASCADE,
  CONSTRAINT `facturas_metodopagoid_foreign` FOREIGN KEY (`metodoPagoId`) REFERENCES `metodospago` (`metodoPagoId`) ON UPDATE CASCADE,
  CONSTRAINT `facturas_ordenventaid_foreign` FOREIGN KEY (`ordenVentaId`) REFERENCES `ordenesventa` (`ordenVentaId`) ON UPDATE CASCADE,
  CONSTRAINT `ckFacturasMontos` CHECK (`subtotal` >= 0 and `descuento` >= 0 and `descuento` <= `subtotal`),
  CONSTRAINT `ckFacturasTasaImpuesto` CHECK (`tasaImpuesto` between 0 and 100)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturas`
--

LOCK TABLES `facturas` WRITE;
/*!40000 ALTER TABLE `facturas` DISABLE KEYS */;
INSERT INTO `facturas` VALUES
(1,'000-001-01-00000001',2,'José López Ortiz','0601198300004','2026-09-15 10:13:00',1570.00,50.00,15.00,228.00,1748.00,1,2,'2026-09-15 13:13:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(2,'000-001-01-00000002',3,'Daniela Flores Matute','0601198600007','2026-09-17 11:26:00',1500.00,0.00,15.00,225.00,1725.00,2,2,'2026-09-17 14:26:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(3,'000-001-01-00000003',7,'Nicole Carranza Martínez','0601200000021','2026-09-25 15:18:00',200.00,0.00,15.00,30.00,230.00,3,3,NULL,'2026-12-11 17:45:33','Datos del cliente incorrectos; se emitirá una nueva factura.',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(4,'000-001-01-00000004',8,'Fátima Andino Flores',NULL,'2026-09-27 16:31:00',950.00,0.00,15.00,142.50,1092.50,1,2,'2026-09-27 19:31:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(5,'000-001-01-00000005',13,'Mariela Ramos Paz','0601199600017','2026-10-07 13:36:00',260.00,50.00,15.00,31.50,241.50,2,1,NULL,NULL,NULL,1,NULL,NULL,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(6,'000-001-01-00000006',17,'Andrea Hernández Pineda',NULL,'2026-10-15 09:28:00',890.00,0.00,15.00,133.50,1023.50,3,2,'2026-10-15 12:28:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(7,'000-001-01-00000007',18,'Gabriela Zelaya Banegas','0601198800009','2026-10-17 10:41:00',1760.00,0.00,15.00,264.00,2024.00,1,2,'2026-10-17 13:41:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(8,'000-001-01-00000008',23,'Carla Rivera Reyes','0601198000001','2026-10-27 15:46:00',930.00,0.00,15.00,139.50,1069.50,2,2,'2026-10-27 18:46:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(9,'000-001-01-00000009',33,'Kevin Castillo Ramos',NULL,'2026-11-16 09:56:00',1500.00,50.00,15.00,217.50,1667.50,3,2,'2026-11-16 12:56:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(10,'000-001-01-00000010',37,'Alejandra Funes Hernández','0601200200023','2026-11-24 13:48:00',200.00,0.00,15.00,30.00,230.00,1,1,NULL,NULL,NULL,1,NULL,NULL,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(11,'000-001-01-00000011',41,'Mario Cruz Zelaya','0601198100002','2026-11-01 10:00:00',520.00,0.00,15.00,78.00,598.00,2,2,'2026-11-01 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(12,'000-001-01-00000012',42,'José López Ortiz','0601198300004','2026-11-05 10:00:00',870.00,0.00,15.00,130.50,1000.50,2,2,'2026-11-05 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(13,'000-001-01-00000013',43,'Luis Mejía Aguilar','0601198500006','2026-11-09 10:00:00',560.00,0.00,15.00,84.00,644.00,2,2,'2026-11-09 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(14,'000-001-01-00000014',44,'Gabriela Zelaya Banegas','0601198800009','2026-11-13 10:00:00',750.00,0.00,15.00,112.50,862.50,2,2,'2026-11-13 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(15,'000-001-01-00000015',45,'Paola Ortiz Ponce','0601199000011','2026-11-17 10:00:00',1170.00,0.00,15.00,175.50,1345.50,2,2,'2026-11-17 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(16,'000-001-01-00000016',46,'Valeria Aguilar Ordóñez','0601199200013','2026-11-21 10:00:00',1100.00,0.00,15.00,165.00,1265.00,2,2,'2026-11-21 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(17,'000-001-01-00000017',47,'Sofía Sánchez Molina',NULL,'2026-11-25 10:00:00',400.00,0.00,15.00,60.00,460.00,2,2,'2026-11-25 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(18,'000-001-01-00000018',48,'Allan Ponce Andino','0601199700018','2026-11-29 10:00:00',750.00,0.00,15.00,112.50,862.50,2,2,'2026-11-29 10:20:00',NULL,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL);
/*!40000 ALTER TABLE `facturas` ENABLE KEYS */;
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
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `formatoslibro`
--

DROP TABLE IF EXISTS `formatoslibro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `formatoslibro` (
  `formatoLibroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `permiteFisico` tinyint(1) NOT NULL DEFAULT 0,
  `permiteDigital` tinyint(1) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`formatoLibroId`),
  UNIQUE KEY `formatoslibro_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `formatoslibro`
--

LOCK TABLES `formatoslibro` WRITE;
/*!40000 ALTER TABLE `formatoslibro` DISABLE KEYS */;
INSERT INTO `formatoslibro` VALUES
(1,'FISICO','Físico','Solo ejemplar impreso',1,0,1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'DIGITAL','Digital','Solo archivo PDF o libro electrónico',0,1,1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'HIBRIDO','Híbrido','Disponible impreso y digital',1,1,1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `formatoslibro` ENABLE KEYS */;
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
  `attempts` smallint(5) unsigned NOT NULL,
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
-- Table structure for table `libros`
--

DROP TABLE IF EXISTS `libros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `libros` (
  `libroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `isbn` varchar(13) NOT NULL COMMENT 'ISBN-10 o ISBN-13 sin guiones',
  `titulo` varchar(200) NOT NULL,
  `editorial` varchar(120) DEFAULT NULL,
  `anioPublicacion` smallint(5) unsigned DEFAULT NULL,
  `paginas` smallint(5) unsigned DEFAULT NULL,
  `sinopsis` text DEFAULT NULL,
  `categoriaId` bigint(20) unsigned NOT NULL,
  `formatoLibroId` bigint(20) unsigned NOT NULL,
  `precioVenta` decimal(10,2) NOT NULL,
  `existenciasFisicas` int(10) unsigned NOT NULL DEFAULT 0,
  `rutaArchivoDigital` varchar(255) DEFAULT NULL COMMENT 'Ruta en almacenamiento privado',
  `rutaPortada` varchar(255) DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  `saga` varchar(120) DEFAULT NULL,
  `numeroTomo` smallint(5) unsigned DEFAULT NULL,
  `clasificacionEdad` tinyint(3) unsigned DEFAULT NULL,
  `etiquetas` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`libroId`),
  UNIQUE KEY `libros_isbn_unique` (`isbn`),
  KEY `libros_titulo_index` (`titulo`),
  KEY `libros_categoriaid_index` (`categoriaId`),
  KEY `libros_formatolibroid_index` (`formatoLibroId`),
  KEY `libros_existenciasfisicas_index` (`existenciasFisicas`),
  KEY `libros_editorial_index` (`editorial`),
  KEY `libros_aniopublicacion_index` (`anioPublicacion`),
  KEY `libros_saga_index` (`saga`),
  CONSTRAINT `libros_categoriaid_foreign` FOREIGN KEY (`categoriaId`) REFERENCES `categorias` (`categoriaId`) ON UPDATE CASCADE,
  CONSTRAINT `libros_formatolibroid_foreign` FOREIGN KEY (`formatoLibroId`) REFERENCES `formatoslibro` (`formatoLibroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckLibrosIsbn` CHECK (`isbn` regexp '^([0-9]{9}[0-9X]|[0-9]{13})$'),
  CONSTRAINT `ckLibrosPrecioVenta` CHECK (`precioVenta` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `libros`
--

LOCK TABLES `libros` WRITE;
/*!40000 ALTER TABLE `libros` DISABLE KEYS */;
INSERT INTO `libros` VALUES
(1,'9789992600001','Prisión verde','Ediciones Universitarias',1990,120,NULL,8,1,350.00,14,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(2,'9789992600002','Blanca Olmedo','Editorial Guaymuras',1997,157,NULL,8,3,320.00,0,'libros/blanca-olmedo.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:34',NULL,NULL,NULL,NULL,NULL),
(3,'9789992600003','El vampiro','Casasola Editores',2004,194,NULL,8,1,280.00,6,NULL,NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(4,'9789992600004','Corriente lírica','Ediciones Baktun',2011,231,NULL,5,3,250.00,2,'libros/corriente-lirica.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:32',NULL,NULL,NULL,NULL,NULL),
(5,'9789992600005','Laravel paso a paso','Ediciones Universitarias',2018,268,NULL,2,3,780.00,0,'libros/laravel-paso-a-paso.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,'Desarrollo web con PHP',2,NULL,NULL),
(6,'9789992600006','Bases de datos con MySQL',NULL,NULL,NULL,NULL,2,2,520.00,0,'libros/bases-de-datos-con-mysql.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,'Desarrollo web con PHP',3,NULL,NULL),
(7,'9789992600007','Diseño web accesible',NULL,NULL,NULL,NULL,2,2,450.00,0,'libros/diseno-web-accesible.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(8,'9789992600008','Redes para principiantes','Ediciones Baktun',2004,379,NULL,2,1,610.00,13,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:34',NULL,NULL,NULL,NULL,NULL),
(9,'9789992600009','Breve historia de Honduras','Ediciones Universitarias',2011,416,NULL,3,3,410.00,15,'libros/breve-historia-de-honduras.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(10,'9789992600010','Centroamérica en el siglo XIX','Editorial Guaymuras',2018,453,NULL,3,1,540.00,0,NULL,NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(11,'9789992600011','Crónicas de la Independencia',NULL,NULL,NULL,NULL,3,2,300.00,0,'libros/cronicas-de-la-independencia.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(12,'9789992600012','El jaguar que no rugía','Ediciones Baktun',1997,167,NULL,4,1,180.00,37,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:34',NULL,'Aventuras del trópico',2,NULL,NULL),
(13,'9789992600013','Cuentos del río Choluteca','Ediciones Universitarias',2004,204,NULL,4,3,200.00,14,'libros/cuentos-del-rio-choluteca.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,'Aventuras del trópico',1,NULL,NULL),
(14,'9789992600014','La niña y el volcán','Editorial Guaymuras',2011,241,NULL,4,1,190.00,5,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,'Aventuras del trópico',3,NULL,NULL),
(15,'9789992600015','Versos de agua y sal','Casasola Editores',2018,278,NULL,5,1,230.00,5,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:32',NULL,NULL,NULL,NULL,NULL),
(16,'9789992600016','Antología del Golfo de Fonseca',NULL,NULL,NULL,NULL,5,2,150.00,0,'libros/antologia-del-golfo-de-fonseca.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(17,'9789992600017','El universo en un grano de arena','Ediciones Universitarias',1997,352,NULL,6,3,480.00,15,'libros/el-universo-en-un-grano-de-arena.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(18,'9789992600018','Química de la vida diaria','Editorial Guaymuras',2004,389,NULL,6,1,390.00,9,NULL,NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(19,'9789992600019','Volcanes de Centroamérica',NULL,NULL,NULL,NULL,6,2,350.00,0,'libros/volcanes-de-centroamerica.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(20,'9789992600020','Finanzas para jóvenes','Ediciones Baktun',2018,463,NULL,7,3,300.00,6,'libros/finanzas-para-jovenes.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(21,'9789992600021','Hábitos que transforman','Ediciones Universitarias',1990,140,NULL,7,1,280.00,8,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(22,'9789992600022','La casa de las buganvilias','Editorial Guaymuras',1997,177,NULL,1,1,420.00,9,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:32',NULL,NULL,NULL,NULL,NULL),
(23,'9789992600023','Lluvia sobre Tegucigalpa','Casasola Editores',2004,214,NULL,1,3,390.00,14,'libros/lluvia-sobre-tegucigalpa.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,NULL,NULL,NULL,NULL),
(24,'9789992600024','El último tren a La Ceiba','Ediciones Baktun',2011,251,NULL,1,1,360.00,6,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:34',NULL,NULL,NULL,NULL,NULL),
(25,'9789992600025','Sombras en el malecón',NULL,NULL,NULL,NULL,1,2,260.00,0,'libros/sombras-en-el-malecon.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(26,'9789992600026','Memorias de un cafetal','Editorial Guaymuras',1990,325,NULL,1,3,410.00,2,'libros/memorias-de-un-cafetal.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:32',NULL,NULL,NULL,NULL,NULL),
(27,'9789992600027','Programación en PHP moderno','Casasola Editores',1997,362,NULL,2,3,690.00,15,'libros/programacion-en-php-moderno.pdf',NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL,'Desarrollo web con PHP',1,NULL,NULL),
(28,'9789992600028','Introducción a la ciberseguridad','Ediciones Baktun',2004,399,NULL,2,1,720.00,6,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:36',NULL,NULL,NULL,NULL,NULL),
(29,'9789992600029','Mitos y leyendas hondureñas','Ediciones Universitarias',2011,436,NULL,8,3,270.00,14,'libros/mitos-y-leyendas-hondurenas.pdf',NULL,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL,NULL),
(30,'9789992600030','Cartas desde Amapala','Editorial Guaymuras',2018,473,NULL,8,1,310.00,12,NULL,NULL,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:34',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `libros` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `librosautores`
--

DROP TABLE IF EXISTS `librosautores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `librosautores` (
  `libroId` bigint(20) unsigned NOT NULL,
  `autorId` bigint(20) unsigned NOT NULL,
  `ordenAutoria` tinyint(3) unsigned NOT NULL DEFAULT 1 COMMENT '1 = autor principal',
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`libroId`,`autorId`),
  KEY `librosautores_autorid_index` (`autorId`),
  CONSTRAINT `librosautores_autorid_foreign` FOREIGN KEY (`autorId`) REFERENCES `autores` (`autorId`) ON UPDATE CASCADE,
  CONSTRAINT `librosautores_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `librosautores`
--

LOCK TABLES `librosautores` WRITE;
/*!40000 ALTER TABLE `librosautores` DISABLE KEYS */;
INSERT INTO `librosautores` VALUES
(1,1,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(2,2,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(3,3,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(4,4,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(5,5,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(5,6,2,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(6,6,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(7,5,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(8,10,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(9,7,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(10,8,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(11,14,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(12,9,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(13,9,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(13,14,2,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(14,11,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(15,11,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(16,14,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(17,12,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(18,13,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(19,8,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(20,12,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(21,13,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(22,10,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(23,7,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(24,11,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(25,8,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(26,7,2,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(26,14,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(27,6,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(28,5,2,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(28,10,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(29,4,1,'2026-12-11 17:45:31','2026-12-11 17:45:31'),
(30,2,1,'2026-12-11 17:45:31','2026-12-11 17:45:31');
/*!40000 ALTER TABLE `librosautores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `licenciaslectura`
--

DROP TABLE IF EXISTS `licenciaslectura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `licenciaslectura` (
  `licenciaLecturaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigoLicencia` varchar(30) NOT NULL,
  `clienteId` bigint(20) unsigned NOT NULL,
  `libroId` bigint(20) unsigned NOT NULL,
  `facturaId` bigint(20) unsigned NOT NULL,
  `fechaActivacion` datetime NOT NULL,
  `fechaUltimoAcceso` datetime DEFAULT NULL,
  `paginaActual` int(10) unsigned NOT NULL DEFAULT 0,
  `porcentajeAvance` decimal(5,2) NOT NULL DEFAULT 0.00,
  `estadoLicenciaId` bigint(20) unsigned NOT NULL,
  `fechaRevocacion` datetime DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`licenciaLecturaId`),
  UNIQUE KEY `uqLicenciasClienteLibro` (`clienteId`,`libroId`),
  UNIQUE KEY `licenciaslectura_codigolicencia_unique` (`codigoLicencia`),
  KEY `licenciaslectura_libroid_index` (`libroId`),
  KEY `licenciaslectura_facturaid_index` (`facturaId`),
  KEY `licenciaslectura_porcentajeavance_index` (`porcentajeAvance`),
  KEY `licenciaslectura_estadolicenciaid_index` (`estadoLicenciaId`),
  CONSTRAINT `licenciaslectura_clienteid_foreign` FOREIGN KEY (`clienteId`) REFERENCES `clientes` (`clienteId`) ON UPDATE CASCADE,
  CONSTRAINT `licenciaslectura_estadolicenciaid_foreign` FOREIGN KEY (`estadoLicenciaId`) REFERENCES `estadoslicencia` (`estadoLicenciaId`) ON UPDATE CASCADE,
  CONSTRAINT `licenciaslectura_facturaid_foreign` FOREIGN KEY (`facturaId`) REFERENCES `facturas` (`facturaId`) ON UPDATE CASCADE,
  CONSTRAINT `licenciaslectura_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckLicenciasPorcentajeAvance` CHECK (`porcentajeAvance` between 0 and 100)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `licenciaslectura`
--

LOCK TABLES `licenciaslectura` WRITE;
/*!40000 ALTER TABLE `licenciaslectura` DISABLE KEYS */;
INSERT INTO `licenciaslectura` VALUES
(1,'LIC-00000001',4,19,1,'2026-09-15 13:13:00',NULL,0,0.00,1,NULL,1,NULL,NULL,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(2,'LIC-00000002',7,7,2,'2026-09-17 14:26:00','2026-09-19 14:26:00',30,12.50,1,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:35',NULL),
(3,'LIC-00000003',9,11,7,'2026-10-17 13:41:00','2026-10-20 13:41:00',89,37.00,1,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:35',NULL),
(4,'LIC-00000004',1,5,8,'2026-10-27 18:46:00','2026-10-31 18:46:00',154,64.25,2,'2026-12-11 17:45:35',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:35',NULL),
(5,'LIC-00000005',1,16,8,'2026-10-27 18:46:00','2026-11-01 18:46:00',240,100.00,1,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:35',NULL),
(6,'LIC-00000006',10,7,9,'2026-11-16 12:56:00','2026-11-17 12:56:00',19,8.00,1,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:35',NULL),
(7,'LIC-00000007',2,2,11,'2026-11-01 10:20:00',NULL,0,0.00,1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(8,'LIC-00000008',2,13,11,'2026-11-01 10:20:00','2026-11-04 10:20:00',220,91.50,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(9,'LIC-00000009',4,6,12,'2026-11-05 10:20:00','2026-11-09 10:20:00',108,45.00,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(10,'LIC-00000010',6,11,13,'2026-11-09 10:20:00',NULL,0,0.00,1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(11,'LIC-00000011',6,25,13,'2026-11-09 10:20:00','2026-11-10 10:20:00',30,12.50,2,'2026-12-11 17:45:35',1,1,1,'2026-12-11 17:45:34','2026-12-11 17:45:35','2026-12-11 23:45:35'),
(12,'LIC-00000012',9,17,14,'2026-11-13 10:20:00','2026-11-15 10:20:00',89,37.00,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(13,'LIC-00000013',9,29,14,'2026-11-13 10:20:00','2026-11-16 10:20:00',154,64.25,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(14,'LIC-00000014',11,5,15,'2026-11-17 10:20:00','2026-11-21 10:20:00',240,100.00,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(15,'LIC-00000015',11,23,15,'2026-11-17 10:20:00','2026-11-22 10:20:00',19,8.00,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(16,'LIC-00000016',13,9,16,'2026-11-21 10:20:00',NULL,0,0.00,1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(17,'LIC-00000017',13,27,16,'2026-11-21 10:20:00','2026-11-23 10:20:00',220,91.50,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(18,'LIC-00000018',15,4,17,'2026-11-25 10:20:00','2026-11-28 10:20:00',108,45.00,1,NULL,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:35',NULL),
(19,'LIC-00000019',15,16,17,'2026-11-25 10:20:00',NULL,0,0.00,1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(20,'LIC-00000020',18,7,18,'2026-11-29 10:20:00','2026-12-04 10:20:00',30,12.50,1,NULL,1,NULL,1,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(21,'LIC-00000021',18,20,18,'2026-11-29 10:20:00','2026-11-30 10:20:00',89,37.00,1,NULL,1,NULL,1,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL);
/*!40000 ALTER TABLE `licenciaslectura` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodospago`
--

DROP TABLE IF EXISTS `metodospago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodospago` (
  `metodoPagoId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`metodoPagoId`),
  UNIQUE KEY `metodospago_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodospago`
--

LOCK TABLES `metodospago` WRITE;
/*!40000 ALTER TABLE `metodospago` DISABLE KEYS */;
INSERT INTO `metodospago` VALUES
(1,'EFECTIVO','Efectivo','Pago en caja',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'TARJETA','Tarjeta','Pago con tarjeta (simulado)',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(3,'TRANSFERENCIA','Transferencia','Transferencia bancaria (simulada)',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `metodospago` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
(4,'2026_12_10_235934_create_personal_access_tokens_table',1),
(5,'2026_12_11_000100_create_catalogos_valores_tables',1),
(6,'2026_12_11_000200_create_secuencias_documento_table',1),
(7,'2026_12_11_000300_create_categorias_table',1),
(8,'2026_12_11_000400_create_autores_table',1),
(9,'2026_12_11_000500_create_libros_table',1),
(10,'2026_12_11_000600_create_libros_autores_table',1),
(11,'2026_12_11_000700_create_clientes_table',1),
(12,'2026_12_11_000800_create_proveedores_table',1),
(13,'2026_12_11_000900_create_ordenes_venta_table',1),
(14,'2026_12_11_001000_create_detalle_ordenes_venta_table',1),
(15,'2026_12_11_001100_create_facturas_table',1),
(16,'2026_12_11_001200_create_detalle_facturas_table',1),
(17,'2026_12_11_001300_create_reposiciones_inventario_table',1),
(18,'2026_12_11_001400_create_licencias_lectura_table',1),
(19,'2026_12_11_001500_create_seguimientos_libro_table',1),
(20,'2026_12_11_001600_add_rol_foto_cliente_to_users_table',1),
(21,'2026_12_11_002000_add_sinopsis_to_libros_table',1),
(22,'2026_12_11_002100_add_ruta_portada_to_libros_table',1),
(23,'2026_12_11_002200_add_datos_editoriales_to_libros_table',1),
(24,'2026_12_11_002300_create_pagos_simulados_table',1),
(25,'2026_12_11_002400_add_datos_a_autores_y_proveedores',1),
(26,'2026_12_11_002500_add_saga_to_libros_table',1),
(27,'2026_12_11_002600_add_clasificacion_y_etiquetas_to_libros_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modalidadeslibro`
--

DROP TABLE IF EXISTS `modalidadeslibro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modalidadeslibro` (
  `modalidadLibroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`modalidadLibroId`),
  UNIQUE KEY `modalidadeslibro_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modalidadeslibro`
--

LOCK TABLES `modalidadeslibro` WRITE;
/*!40000 ALTER TABLE `modalidadeslibro` DISABLE KEYS */;
INSERT INTO `modalidadeslibro` VALUES
(1,'FISICA','Compra física','Ejemplar impreso; descuenta existencias',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'DIGITAL','Compra digital','Habilita una licencia de lectura en línea',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `modalidadeslibro` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ordenesventa`
--

DROP TABLE IF EXISTS `ordenesventa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ordenesventa` (
  `ordenVentaId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numeroOrden` varchar(20) NOT NULL,
  `clienteId` bigint(20) unsigned NOT NULL,
  `fechaOrden` datetime NOT NULL,
  `direccionEnvio` varchar(255) DEFAULT NULL,
  `montoTotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estadoOrdenId` bigint(20) unsigned NOT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ordenVentaId`),
  UNIQUE KEY `ordenesventa_numeroorden_unique` (`numeroOrden`),
  KEY `ordenesventa_estadoordenid_fechaorden_index` (`estadoOrdenId`,`fechaOrden`),
  KEY `ordenesventa_clienteid_index` (`clienteId`),
  KEY `ordenesventa_fechaorden_index` (`fechaOrden`),
  CONSTRAINT `ordenesventa_clienteid_foreign` FOREIGN KEY (`clienteId`) REFERENCES `clientes` (`clienteId`) ON UPDATE CASCADE,
  CONSTRAINT `ordenesventa_estadoordenid_foreign` FOREIGN KEY (`estadoOrdenId`) REFERENCES `estadosorden` (`estadoOrdenId`) ON UPDATE CASCADE,
  CONSTRAINT `ckOrdenesVentaMontoTotal` CHECK (`montoTotal` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ordenesventa`
--

LOCK TABLES `ordenesventa` WRITE;
/*!40000 ALTER TABLE `ordenesventa` DISABLE KEYS */;
INSERT INTO `ordenesventa` VALUES
(1,'ORD-00000001',1,'2026-09-12 09:00:00','Barrio Reyes, Choluteca',350.00,6,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(2,'ORD-00000002',4,'2026-09-14 10:13:00','Barrio Ortiz, La Ceiba',1570.00,5,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL),
(3,'ORD-00000003',7,'2026-09-16 11:26:00','Barrio Matute, San Lorenzo',1500.00,4,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL),
(4,'ORD-00000004',11,'2026-09-18 12:39:00','Barrio Ponce, La Ceiba',840.00,1,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(5,'ORD-00000005',14,'2026-09-20 13:52:00','Barrio Carranza, San Lorenzo',1350.00,1,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(6,'ORD-00000006',18,'2026-09-22 14:05:00','Barrio Andino, La Ceiba',2440.00,6,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL),
(7,'ORD-00000007',21,'2026-09-24 15:18:00','Barrio Martínez, San Lorenzo',200.00,6,1,NULL,1,'2026-12-11 17:45:31','2026-12-11 17:45:33',NULL),
(8,'ORD-00000008',25,'2026-09-26 16:31:00','Barrio Flores, La Ceiba',950.00,5,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(9,'ORD-00000009',3,'2026-09-28 09:44:00','Barrio Castillo, San Pedro Sula',2260.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(10,'ORD-00000010',6,'2026-09-30 10:57:00','Barrio Aguilar, Danlí',500.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(11,'ORD-00000011',10,'2026-10-02 11:10:00','Barrio Ramos, San Pedro Sula',1140.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(12,'ORD-00000012',13,'2026-10-04 12:23:00','Barrio Ordóñez, Danlí',2130.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(13,'ORD-00000013',17,'2026-10-06 13:36:00','Barrio Paz, San Pedro Sula',260.00,3,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(14,'ORD-00000014',20,'2026-10-08 14:49:00','Barrio Cruz, Danlí',520.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(15,'ORD-00000015',23,'2026-10-10 15:02:00','Barrio Hernández, Tegucigalpa',1360.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(16,'ORD-00000016',2,'2026-10-12 16:15:00','Barrio Zelaya, Tegucigalpa',150.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(17,'ORD-00000017',5,'2026-10-14 09:28:00','Barrio Pineda, Comayagua',890.00,3,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(18,'ORD-00000018',9,'2026-10-16 10:41:00','Barrio Banegas, Tegucigalpa',1760.00,5,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(19,'ORD-00000019',12,'2026-10-18 11:54:00','Barrio Valladares, Comayagua',450.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(20,'ORD-00000020',15,'2026-10-20 12:07:00','Barrio Molina, Choluteca',640.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(21,'ORD-00000021',19,'2026-10-22 13:20:00','Barrio Rivera, Comayagua',800.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(22,'ORD-00000022',22,'2026-10-24 14:33:00','Barrio López, Choluteca',1440.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(23,'ORD-00000023',1,'2026-10-26 15:46:00','Barrio Reyes, Choluteca',930.00,4,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(24,'ORD-00000024',4,'2026-10-28 16:59:00','Barrio Ortiz, La Ceiba',1250.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(25,'ORD-00000025',7,'2026-10-30 09:12:00','Barrio Matute, San Lorenzo',350.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(26,'ORD-00000026',11,'2026-11-01 10:25:00','Barrio Ponce, La Ceiba',1270.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(27,'ORD-00000027',14,'2026-11-03 11:38:00','Barrio Carranza, San Lorenzo',920.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(28,'ORD-00000028',18,'2026-11-05 12:51:00','Barrio Andino, La Ceiba',1080.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(29,'ORD-00000029',21,'2026-11-07 13:04:00','Barrio Martínez, San Lorenzo',1920.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(30,'ORD-00000030',25,'2026-11-09 14:17:00','Barrio Flores, La Ceiba',1650.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(31,'ORD-00000031',3,'2026-11-11 15:30:00','Barrio Castillo, San Pedro Sula',350.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(32,'ORD-00000032',6,'2026-11-13 16:43:00','Barrio Aguilar, Danlí',1570.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(33,'ORD-00000033',10,'2026-11-15 09:56:00','Barrio Ramos, San Pedro Sula',1500.00,3,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(34,'ORD-00000034',13,'2026-11-17 10:09:00','Barrio Ordóñez, Danlí',840.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(35,'ORD-00000035',17,'2026-11-19 11:22:00','Barrio Paz, San Pedro Sula',1350.00,1,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:32',NULL),
(36,'ORD-00000036',20,'2026-11-21 12:35:00','Barrio Cruz, Danlí',2440.00,6,1,NULL,1,'2026-12-11 17:45:32','2026-12-11 17:45:33',NULL),
(37,'ORD-00000037',23,'2026-11-23 13:48:00','Barrio Hernández, Tegucigalpa',200.00,3,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(38,'ORD-00000038',2,'2026-11-25 14:01:00','Barrio Zelaya, Tegucigalpa',950.00,2,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(39,'ORD-00000039',5,'2026-11-27 15:14:00','Barrio Pineda, Comayagua',2260.00,1,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(40,'ORD-00000040',9,'2026-11-29 16:27:00','Barrio Banegas, Tegucigalpa',500.00,1,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(41,'ORD-00000041',2,'2026-11-01 10:00:00','Barrio Zelaya, Tegucigalpa',520.00,5,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(42,'ORD-00000042',4,'2026-11-05 10:00:00','Barrio Ortiz, La Ceiba',870.00,3,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(43,'ORD-00000043',6,'2026-11-09 10:00:00','Barrio Aguilar, Danlí',560.00,5,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(44,'ORD-00000044',9,'2026-11-13 10:00:00','Barrio Banegas, Tegucigalpa',750.00,3,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(45,'ORD-00000045',11,'2026-11-17 10:00:00','Barrio Ponce, La Ceiba',1170.00,5,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(46,'ORD-00000046',13,'2026-11-21 10:00:00','Barrio Ordóñez, Danlí',1100.00,3,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(47,'ORD-00000047',15,'2026-11-25 10:00:00','Barrio Molina, Choluteca',400.00,5,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(48,'ORD-00000048',18,'2026-11-29 10:00:00','Barrio Andino, La Ceiba',750.00,3,1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL);
/*!40000 ALTER TABLE `ordenesventa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagossimulados`
--

DROP TABLE IF EXISTS `pagossimulados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagossimulados` (
  `pagoSimuladoId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ordenVentaId` bigint(20) unsigned NOT NULL,
  `facturaId` bigint(20) unsigned DEFAULT NULL,
  `marca` varchar(20) NOT NULL,
  `ultimosCuatro` char(4) NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `resultado` varchar(12) NOT NULL,
  `motivo` varchar(120) DEFAULT NULL,
  `referencia` varchar(24) NOT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`pagoSimuladoId`),
  UNIQUE KEY `pagossimulados_referencia_unique` (`referencia`),
  KEY `pagossimulados_facturaid_foreign` (`facturaId`),
  KEY `pagossimulados_ordenventaid_index` (`ordenVentaId`),
  KEY `pagossimulados_resultado_index` (`resultado`),
  CONSTRAINT `pagossimulados_facturaid_foreign` FOREIGN KEY (`facturaId`) REFERENCES `facturas` (`facturaId`) ON UPDATE CASCADE,
  CONSTRAINT `pagossimulados_ordenventaid_foreign` FOREIGN KEY (`ordenVentaId`) REFERENCES `ordenesventa` (`ordenVentaId`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagossimulados`
--

LOCK TABLES `pagossimulados` WRITE;
/*!40000 ALTER TABLE `pagossimulados` DISABLE KEYS */;
/*!40000 ALTER TABLE `pagossimulados` ENABLE KEYS */;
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
-- Table structure for table `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `proveedores` (
  `proveedorId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `razonSocial` varchar(150) NOT NULL,
  `rtn` varchar(14) NOT NULL,
  `nombreContacto` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `estadoRegistroId` bigint(20) unsigned NOT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(80) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  PRIMARY KEY (`proveedorId`),
  UNIQUE KEY `proveedores_codigo_unique` (`codigo`),
  UNIQUE KEY `proveedores_rtn_unique` (`rtn`),
  KEY `proveedores_razonsocial_index` (`razonSocial`),
  KEY `proveedores_estadoregistroid_index` (`estadoRegistroId`),
  CONSTRAINT `proveedores_estadoregistroid_foreign` FOREIGN KEY (`estadoRegistroId`) REFERENCES `estadosregistro` (`estadoRegistroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckProveedoresRtn` CHECK (`rtn` regexp '^[0-9]{14}$')
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proveedores`
--

LOCK TABLES `proveedores` WRITE;
/*!40000 ALTER TABLE `proveedores` DISABLE KEYS */;
INSERT INTO `proveedores` VALUES
(1,'PRV-001','Distribuidora Editorial Centroamericana','08019001234567','María Zelaya','2234-5678','ventas@dec.test',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL),
(2,'PRV-002','Librería Mayorista del Sur','06019009876543','José Andino','2780-1122','pedidos@lms.test',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL),
(3,'PRV-003','Ediciones Guaymuras Distribución','08019005550101','Karla Pineda','2236-0001','contacto@edg.test',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL),
(4,'PRV-004','Importadora de Libros del Caribe','01019004440202','Allan Castillo','2443-2200','compras@ilc.test',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL),
(5,'PRV-005','Papelería y Libros Pacífico','06019003330303','Rosa Matute','2782-4500','info@plp.test',2,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL),
(6,'PRV-006','Editorial Universitaria Regional','08019002220404','Hugo Ramos','2232-8080','editorial@eur.test',1,1,NULL,NULL,'2026-12-11 17:45:31','2026-12-11 17:45:31',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `proveedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reposicionesinventario`
--

DROP TABLE IF EXISTS `reposicionesinventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reposicionesinventario` (
  `reposicionInventarioId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `numeroEntrada` varchar(20) NOT NULL,
  `proveedorId` bigint(20) unsigned NOT NULL,
  `libroId` bigint(20) unsigned NOT NULL,
  `cantidadRecibida` int(10) unsigned NOT NULL,
  `costoUnitario` decimal(10,2) NOT NULL,
  `costoTotal` decimal(10,2) GENERATED ALWAYS AS (`cantidadRecibida` * `costoUnitario`) STORED,
  `numeroDocumentoProveedor` varchar(40) NOT NULL COMMENT 'Factura o remisión del proveedor',
  `fechaRecepcion` datetime NOT NULL,
  `estadoReposicionId` bigint(20) unsigned NOT NULL,
  `fechaConfirmacion` datetime DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`reposicionInventarioId`),
  UNIQUE KEY `uqReposicionesDocumentoLibro` (`proveedorId`,`numeroDocumentoProveedor`,`libroId`),
  UNIQUE KEY `reposicionesinventario_numeroentrada_unique` (`numeroEntrada`),
  KEY `reposicionesinventario_estadoreposicionid_fecharecepcion_index` (`estadoReposicionId`,`fechaRecepcion`),
  KEY `reposicionesinventario_libroid_index` (`libroId`),
  KEY `reposicionesinventario_fecharecepcion_index` (`fechaRecepcion`),
  CONSTRAINT `reposicionesinventario_estadoreposicionid_foreign` FOREIGN KEY (`estadoReposicionId`) REFERENCES `estadosreposicion` (`estadoReposicionId`) ON UPDATE CASCADE,
  CONSTRAINT `reposicionesinventario_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON UPDATE CASCADE,
  CONSTRAINT `reposicionesinventario_proveedorid_foreign` FOREIGN KEY (`proveedorId`) REFERENCES `proveedores` (`proveedorId`) ON UPDATE CASCADE,
  CONSTRAINT `ckReposicionesCantidad` CHECK (`cantidadRecibida` > 0),
  CONSTRAINT `ckReposicionesCosto` CHECK (`costoUnitario` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reposicionesinventario`
--

LOCK TABLES `reposicionesinventario` WRITE;
/*!40000 ALTER TABLE `reposicionesinventario` DISABLE KEYS */;
INSERT INTO `reposicionesinventario` VALUES
(1,'REP-00000001',1,1,4,210.00,840.00,'FP-001200','2026-09-17 00:00:00',2,'2026-09-17 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(2,'REP-00000002',2,9,7,246.00,1722.00,'FP-001207','2026-09-22 00:00:00',2,'2026-09-22 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(3,'REP-00000003',3,17,10,288.00,2880.00,'FP-001214','2026-09-27 00:00:00',2,'2026-09-27 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(4,'REP-00000004',4,23,13,234.00,3042.00,'FP-001221','2026-10-02 00:00:00',2,'2026-10-02 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(5,'REP-00000005',6,29,16,162.00,2592.00,'FP-001228','2026-10-07 00:00:00',3,NULL,1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(6,'REP-00000006',1,4,19,150.00,2850.00,'FP-001235','2026-10-12 00:00:00',1,NULL,1,NULL,NULL,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(7,'REP-00000007',2,14,5,114.00,570.00,'FP-001242','2026-10-17 00:00:00',2,'2026-10-17 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(8,'REP-00000008',3,21,8,168.00,1344.00,'FP-001249','2026-10-22 00:00:00',2,'2026-10-22 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(9,'REP-00000009',4,27,11,414.00,4554.00,'FP-001256','2026-10-27 00:00:00',2,'2026-10-27 15:00:00',1,NULL,1,'2026-12-11 17:45:33','2026-12-11 17:45:33',NULL),
(10,'REP-00000010',6,2,14,192.00,2688.00,'FP-001263','2026-11-01 00:00:00',3,'2026-11-01 15:00:00',1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(11,'REP-00000011',1,12,17,108.00,1836.00,'FP-001270','2026-11-06 00:00:00',2,'2026-11-06 15:00:00',1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(12,'REP-00000012',2,18,20,234.00,4680.00,'FP-001277','2026-11-11 00:00:00',1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(13,'REP-00000013',3,24,6,216.00,1296.00,'FP-001284','2026-11-16 00:00:00',2,'2026-11-16 15:00:00',1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(14,'REP-00000014',4,30,9,186.00,1674.00,'FP-001291','2026-11-21 00:00:00',2,'2026-11-21 15:00:00',1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(15,'REP-00000015',6,8,12,366.00,4392.00,'FP-001298','2026-11-26 00:00:00',2,'2026-11-26 15:00:00',1,NULL,1,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(16,'REP-00000016',1,10,10,324.00,3240.00,'FP-009999','2026-12-11 00:00:00',1,NULL,1,NULL,NULL,'2026-12-11 17:45:34','2026-12-11 17:45:34',NULL),
(17,'REP-00000017',1,28,6,432.00,2592.00,'FP-010050','2026-12-09 00:00:00',2,'2026-12-11 17:45:36',1,NULL,1,'2026-12-11 17:45:36','2026-12-11 17:45:36',NULL);
/*!40000 ALTER TABLE `reposicionesinventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `secuenciasdocumento`
--

DROP TABLE IF EXISTS `secuenciasdocumento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `secuenciasdocumento` (
  `secuenciaDocumentoId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `prefijo` varchar(20) NOT NULL,
  `longitudNumero` tinyint(3) unsigned NOT NULL DEFAULT 8,
  `siguienteNumero` bigint(20) unsigned NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`secuenciaDocumentoId`),
  UNIQUE KEY `secuenciasdocumento_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secuenciasdocumento`
--

LOCK TABLES `secuenciasdocumento` WRITE;
/*!40000 ALTER TABLE `secuenciasdocumento` DISABLE KEYS */;
INSERT INTO `secuenciasdocumento` VALUES
(1,'CLI','Clientes','CLI-',6,27,'2026-12-11 17:45:30','2026-12-11 17:45:41'),
(2,'ORD','Órdenes de venta','ORD-',8,49,'2026-12-11 17:45:30','2026-12-11 17:45:34'),
(3,'FAC','Facturas','000-001-01-',8,19,'2026-12-11 17:45:30','2026-12-11 17:45:34'),
(4,'REP','Entradas de inventario','REP-',8,18,'2026-12-11 17:45:30','2026-12-11 17:45:36'),
(5,'SOL','Solicitudes de seguimiento','SOL-',8,35,'2026-12-11 17:45:30','2026-12-11 17:45:35'),
(6,'LIC','Licencias de lectura','LIC-',8,22,'2026-12-11 17:45:30','2026-12-11 17:45:35');
/*!40000 ALTER TABLE `secuenciasdocumento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seguimientoslibro`
--

DROP TABLE IF EXISTS `seguimientoslibro`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `seguimientoslibro` (
  `seguimientoLibroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigoSolicitud` varchar(20) NOT NULL,
  `clienteId` bigint(20) unsigned NOT NULL,
  `libroId` bigint(20) unsigned NOT NULL,
  `tipoSeguimientoId` bigint(20) unsigned NOT NULL,
  `estadoNotificacionId` bigint(20) unsigned NOT NULL,
  `fechaRegistro` datetime NOT NULL,
  `fechaEnvioCorreo` datetime DEFAULT NULL,
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`seguimientoLibroId`),
  UNIQUE KEY `uqSeguimientosClienteLibroTipo` (`clienteId`,`libroId`,`tipoSeguimientoId`),
  UNIQUE KEY `seguimientoslibro_codigosolicitud_unique` (`codigoSolicitud`),
  KEY `idxSeguimientosPorNotificar` (`libroId`,`tipoSeguimientoId`,`estadoNotificacionId`),
  KEY `seguimientoslibro_tiposeguimientoid_index` (`tipoSeguimientoId`),
  KEY `seguimientoslibro_estadonotificacionid_index` (`estadoNotificacionId`),
  KEY `seguimientoslibro_fecharegistro_index` (`fechaRegistro`),
  CONSTRAINT `seguimientoslibro_clienteid_foreign` FOREIGN KEY (`clienteId`) REFERENCES `clientes` (`clienteId`) ON UPDATE CASCADE,
  CONSTRAINT `seguimientoslibro_estadonotificacionid_foreign` FOREIGN KEY (`estadoNotificacionId`) REFERENCES `estadosnotificacion` (`estadoNotificacionId`) ON UPDATE CASCADE,
  CONSTRAINT `seguimientoslibro_libroid_foreign` FOREIGN KEY (`libroId`) REFERENCES `libros` (`libroId`) ON UPDATE CASCADE,
  CONSTRAINT `seguimientoslibro_tiposeguimientoid_foreign` FOREIGN KEY (`tipoSeguimientoId`) REFERENCES `tiposseguimiento` (`tipoSeguimientoId`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seguimientoslibro`
--

LOCK TABLES `seguimientoslibro` WRITE;
/*!40000 ALTER TABLE `seguimientoslibro` DISABLE KEYS */;
INSERT INTO `seguimientoslibro` VALUES
(1,'SOL-00000001',1,3,1,1,'2026-10-12 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(2,'SOL-00000002',4,8,1,1,'2026-10-14 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(3,'SOL-00000003',7,13,1,1,'2026-10-16 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(4,'SOL-00000004',11,18,1,1,'2026-10-18 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(5,'SOL-00000005',14,23,1,1,'2026-10-20 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(6,'SOL-00000006',18,28,1,1,'2026-10-22 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(7,'SOL-00000007',21,3,1,1,'2026-10-24 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(8,'SOL-00000008',25,8,1,1,'2026-10-26 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(9,'SOL-00000009',3,13,1,1,'2026-10-28 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(10,'SOL-00000010',6,18,1,1,'2026-10-30 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(11,'SOL-00000011',10,23,1,1,'2026-11-01 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(12,'SOL-00000012',13,28,1,1,'2026-11-03 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(13,'SOL-00000013',17,3,1,1,'2026-11-05 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(14,'SOL-00000014',20,8,1,1,'2026-11-07 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(15,'SOL-00000015',23,13,1,1,'2026-11-09 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(16,'SOL-00000016',2,18,1,1,'2026-11-11 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(17,'SOL-00000017',5,23,1,1,'2026-11-13 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(18,'SOL-00000018',9,28,1,1,'2026-11-15 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(19,'SOL-00000019',12,3,1,1,'2026-11-17 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(20,'SOL-00000020',15,8,1,1,'2026-11-19 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(21,'SOL-00000021',19,13,1,1,'2026-11-21 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(22,'SOL-00000022',22,18,1,1,'2026-11-23 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(23,'SOL-00000023',4,19,1,3,'2026-10-22 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(24,'SOL-00000024',7,7,1,3,'2026-10-22 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(25,'SOL-00000025',3,2,2,1,'2026-11-21 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(26,'SOL-00000026',7,2,2,1,'2026-11-24 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(27,'SOL-00000027',11,5,2,1,'2026-11-21 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(28,'SOL-00000028',19,10,2,1,'2026-11-21 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(29,'SOL-00000029',23,10,2,1,'2026-11-24 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(30,'SOL-00000030',3,10,2,1,'2026-11-27 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(31,'SOL-00000031',7,10,2,1,'2026-11-30 11:15:00',NULL,1,NULL,NULL,'2026-12-11 17:45:35','2026-12-11 17:45:35',NULL),
(32,'SOL-00000032',2,28,2,2,'2026-11-21 11:15:00','2026-12-09 16:30:00',1,NULL,1,'2026-12-11 17:45:35','2026-12-11 17:45:36',NULL),
(33,'SOL-00000033',6,28,2,2,'2026-11-24 11:15:00','2026-12-09 16:30:00',1,NULL,1,'2026-12-11 17:45:35','2026-12-11 17:45:36',NULL),
(34,'SOL-00000034',11,28,2,2,'2026-11-27 11:15:00','2026-12-09 16:30:00',1,NULL,1,'2026-12-11 17:45:35','2026-12-11 17:45:36',NULL);
/*!40000 ALTER TABLE `seguimientoslibro` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tiposseguimiento`
--

DROP TABLE IF EXISTS `tiposseguimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tiposseguimiento` (
  `tipoSeguimientoId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  PRIMARY KEY (`tipoSeguimientoId`),
  UNIQUE KEY `tiposseguimiento_codigo_unique` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiposseguimiento`
--

LOCK TABLES `tiposseguimiento` WRITE;
/*!40000 ALTER TABLE `tiposseguimiento` DISABLE KEYS */;
INSERT INTO `tiposseguimiento` VALUES
(1,'FAVORITO','Favorito','Libro guardado por interés',1,'2026-12-11 17:45:30','2026-12-11 17:45:30'),
(2,'EN_ESPERA','En espera de existencias','Avisar por correo cuando haya existencias',1,'2026-12-11 17:45:30','2026-12-11 17:45:30');
/*!40000 ALTER TABLE `tiposseguimiento` ENABLE KEYS */;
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
  `rol` varchar(10) NOT NULL DEFAULT 'CLIENTE',
  `foto` varchar(255) DEFAULT NULL,
  `clienteId` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_clienteid_unique` (`clienteId`),
  KEY `users_rol_index` (`rol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrador B.O.O.K.','admin@book.test','2026-12-11 23:45:30','$2y$12$gQ4LeUtMMfiWCw2Y0L1TN.xVxuGPprtVwBJuSDML.RgQZAIZYGqc.',NULL,'2026-12-11 23:45:30','2026-12-11 23:45:30','ADMIN',NULL,NULL),
(2,'Cliente de Prueba','cliente@book.test','2026-12-11 23:45:41','$2y$12$G4Tt1K67DEv7V67ZB9BRQ.hb8whOl2/sZu3lr6CQh2y.M8vzU06QS',NULL,'2026-12-11 23:45:41','2026-12-11 23:45:41','CLIENTE',NULL,26);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'book_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
