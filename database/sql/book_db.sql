-- B.O.O.K. — volcado de book_db generado desde las migraciones y seeders de Laravel.
-- Fuente de verdad: database/migrations y database/seeders (php artisan migrate --seed).
-- Este archivo es solo de referencia; MariaDB/MySQL, 2026-12-10.

CREATE DATABASE IF NOT EXISTS book_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_db;

/*M!999999\- enable the sandbox mode */ 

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
  PRIMARY KEY (`autorId`),
  UNIQUE KEY `autores_nombrecompleto_unique` (`nombreCompleto`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `autores` WRITE;
/*!40000 ALTER TABLE `autores` DISABLE KEYS */;
INSERT INTO `autores` VALUES
(1,'Ramón Amaya Amador','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(2,'Lucila Gamero de Medina','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(3,'Froylán Turcios','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(4,'Clementina Suárez','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(5,'Lucía Mejía Paz','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(6,'Carlos Turcios Reyes','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(7,'Ana Lagos Ortiz','Salvadoreña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(8,'Diego Fuentes Mora','Guatemalteca',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(9,'Marta Zelaya Cruz','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(10,'Jorge Andino Ríos','Nicaragüense',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(11,'Sofía Bonilla Paz','Costarricense',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(12,'Héctor Medina Lara','Mexicana',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(13,'Elena Castro Vidal','Española',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(14,'Luis Ordóñez Sierra','Hondureña',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL);
/*!40000 ALTER TABLE `autores` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES
(1,'CAT-NOV','Novela','Narrativa de ficción','Pasillo A',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(2,'CAT-TEC','Tecnología','Programación, redes y sistemas','Pasillo B',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(3,'CAT-HIS','Historia','Historia universal y de Honduras','Pasillo C',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(4,'CAT-INF','Infantil y juvenil','Lecturas para niños y jóvenes','Pasillo D',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(5,'CAT-POE','Poesía','Antologías y poemarios','Pasillo A',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(6,'CAT-CIE','Ciencia','Divulgación científica','Pasillo E',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(7,'CAT-DES','Desarrollo personal','Hábitos, finanzas y liderazgo','Pasillo E',2,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(8,'CAT-HON','Literatura hondureña','Autores nacionales','Pasillo F',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL);
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES
(1,'CLI-000001','Carla Rivera Reyes','0601198000001','carla.rivera1@correo.test','9100-1000','Barrio Reyes, Choluteca',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(2,'CLI-000002','Mario Cruz Zelaya','0601198100002','mario.cruz2@correo.test','9113-1037','Barrio Zelaya, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(3,'CLI-000003','Lucía Martínez Castillo','0601198200003','lucia.martinez3@correo.test','9126-1074','Barrio Castillo, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(4,'CLI-000004','José López Ortiz','0601198300004','jose.lopez4@correo.test','9139-1111','Barrio Ortiz, La Ceiba',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(5,'CLI-000005','Andrea Hernández Pineda',NULL,'andrea.hernandez5@correo.test','9152-1148','Barrio Pineda, Comayagua',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(6,'CLI-000006','Luis Mejía Aguilar','0601198500006','luis.mejia6@correo.test','9165-1185','Barrio Aguilar, Danlí',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(7,'CLI-000007','Daniela Flores Matute','0601198600007','daniela.flores7@correo.test','9178-1222','Barrio Matute, San Lorenzo',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(8,'CLI-000008','Óscar Reyes Sánchez','0601198700008','oscar.reyes8@correo.test','9191-1259','Barrio Sánchez, Choluteca',2,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(9,'CLI-000009','Gabriela Zelaya Banegas','0601198800009','gabriela.zelaya9@correo.test','9204-1296','Barrio Banegas, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(10,'CLI-000010','Kevin Castillo Ramos',NULL,'kevin.castillo10@correo.test','9217-1333','Barrio Ramos, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(11,'CLI-000011','Paola Ortiz Ponce','0601199000011','paola.ortiz11@correo.test','9230-1370','Barrio Ponce, La Ceiba',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(12,'CLI-000012','Fernando Pineda Valladares','0601199100012','fernando.pineda12@correo.test','9243-1407','Barrio Valladares, Comayagua',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(13,'CLI-000013','Valeria Aguilar Ordóñez','0601199200013','valeria.aguilar13@correo.test','9256-1444','Barrio Ordóñez, Danlí',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(14,'CLI-000014','Ricardo Matute Carranza','0601199300014','ricardo.matute14@correo.test','9269-1481','Barrio Carranza, San Lorenzo',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(15,'CLI-000015','Sofía Sánchez Molina',NULL,'sofia.sanchez15@correo.test','9282-1518','Barrio Molina, Choluteca',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(16,'CLI-000016','Javier Banegas Funes','0601199500016','javier.banegas16@correo.test','9295-1555','Barrio Funes, Tegucigalpa',2,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(17,'CLI-000017','Mariela Ramos Paz','0601199600017','mariela.ramos17@correo.test','9308-1592','Barrio Paz, San Pedro Sula',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(18,'CLI-000018','Allan Ponce Andino','0601199700018','allan.ponce18@correo.test','9321-1629','Barrio Andino, La Ceiba',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(19,'CLI-000019','Karen Valladares Rivera','0601199800019','karen.valladares19@correo.test','9334-1666','Barrio Rivera, Comayagua',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(20,'CLI-000020','Erick Ordóñez Cruz',NULL,'erick.ordonez20@correo.test','9347-1703','Barrio Cruz, Danlí',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(21,'CLI-000021','Nicole Carranza Martínez','0601200000021','nicole.carranza21@correo.test','9360-1740','Barrio Martínez, San Lorenzo',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(22,'CLI-000022','Roberto Molina López','0601200100022','roberto.molina22@correo.test','9373-1777','Barrio López, Choluteca',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(23,'CLI-000023','Alejandra Funes Hernández','0601200200023','alejandra.funes23@correo.test','9386-1814','Barrio Hernández, Tegucigalpa',1,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(24,'CLI-000024','Josué Paz Mejía','0601200300024','josue.paz24@correo.test','9399-1851','Barrio Mejía, San Pedro Sula',2,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(25,'CLI-000025','Fátima Andino Flores',NULL,'fatima.andino25@correo.test','9412-1888','Barrio Flores, La Ceiba',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL);
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `detallefacturas` WRITE;
/*!40000 ALTER TABLE `detallefacturas` DISABLE KEYS */;
/*!40000 ALTER TABLE `detallefacturas` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `detalleordenesventa` WRITE;
/*!40000 ALTER TABLE `detalleordenesventa` DISABLE KEYS */;
/*!40000 ALTER TABLE `detalleordenesventa` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadosfactura` WRITE;
/*!40000 ALTER TABLE `estadosfactura` DISABLE KEYS */;
INSERT INTO `estadosfactura` VALUES
(1,'EMITIDA','Emitida','Factura generada, pendiente de pago',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'PAGADA','Pagada','Pago registrado (simulado)',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'ANULADA','Anulada','Factura sin efecto; requiere motivo',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadosfactura` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadoslicencia` WRITE;
/*!40000 ALTER TABLE `estadoslicencia` DISABLE KEYS */;
INSERT INTO `estadoslicencia` VALUES
(1,'ACTIVA','Activa','El cliente puede abrir el lector virtual',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'REVOCADA','Revocada','Acceso retirado (por ejemplo, factura anulada)',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadoslicencia` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadosnotificacion` WRITE;
/*!40000 ALTER TABLE `estadosnotificacion` DISABLE KEYS */;
INSERT INTO `estadosnotificacion` VALUES
(1,'PENDIENTE','Pendiente','Aún no se ha enviado correo',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'NOTIFICADO','Notificado','Correo de disponibilidad enviado',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'COMPRADO','Comprado','El cliente ya compró el libro',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadosnotificacion` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadosorden` WRITE;
/*!40000 ALTER TABLE `estadosorden` DISABLE KEYS */;
INSERT INTO `estadosorden` VALUES
(1,'PENDIENTE','Pendiente','Orden en preparación; su detalle se puede editar',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'CONFIRMADA','Confirmada','Existencias reservadas; lista para facturar',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'FACTURADA','Facturada','Tiene una factura vigente',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(4,'ENVIADA','Enviada','Ejemplares físicos despachados',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(5,'ENTREGADA','Entregada','Orden completada',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(6,'CANCELADA','Cancelada','Orden anulada; existencias devueltas',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadosorden` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadosregistro` WRITE;
/*!40000 ALTER TABLE `estadosregistro` DISABLE KEYS */;
INSERT INTO `estadosregistro` VALUES
(1,'ACTIVO','Activo','Registro habilitado para operar',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'INACTIVO','Inactivo','Registro deshabilitado; se conserva por historial',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadosregistro` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `estadosreposicion` WRITE;
/*!40000 ALTER TABLE `estadosreposicion` DISABLE KEYS */;
INSERT INTO `estadosreposicion` VALUES
(1,'BORRADOR','Borrador','Entrada en captura; no afecta existencias',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'CONFIRMADA','Confirmada','Existencias sumadas al inventario',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'ANULADA','Anulada','Entrada sin efecto',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `estadosreposicion` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `facturas` WRITE;
/*!40000 ALTER TABLE `facturas` DISABLE KEYS */;
/*!40000 ALTER TABLE `facturas` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `formatoslibro` WRITE;
/*!40000 ALTER TABLE `formatoslibro` DISABLE KEYS */;
INSERT INTO `formatoslibro` VALUES
(1,'FISICO','Físico','Solo ejemplar impreso',1,0,1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'DIGITAL','Digital','Solo archivo PDF o libro electrónico',0,1,1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'HIBRIDO','Híbrido','Disponible impreso y digital',1,1,1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `formatoslibro` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `libros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `libros` (
  `libroId` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `isbn` varchar(13) NOT NULL COMMENT 'ISBN-10 o ISBN-13 sin guiones',
  `titulo` varchar(200) NOT NULL,
  `categoriaId` bigint(20) unsigned NOT NULL,
  `formatoLibroId` bigint(20) unsigned NOT NULL,
  `precioVenta` decimal(10,2) NOT NULL,
  `existenciasFisicas` int(10) unsigned NOT NULL DEFAULT 0,
  `rutaArchivoDigital` varchar(255) DEFAULT NULL COMMENT 'Ruta en almacenamiento privado',
  `creadoPor` int(11) NOT NULL,
  `eliminadoPor` int(11) DEFAULT NULL,
  `actualizadoPor` int(11) DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `fechaActualizacion` datetime DEFAULT NULL,
  `fechaEliminacion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`libroId`),
  UNIQUE KEY `libros_isbn_unique` (`isbn`),
  KEY `libros_titulo_index` (`titulo`),
  KEY `libros_categoriaid_index` (`categoriaId`),
  KEY `libros_formatolibroid_index` (`formatoLibroId`),
  KEY `libros_existenciasfisicas_index` (`existenciasFisicas`),
  CONSTRAINT `libros_categoriaid_foreign` FOREIGN KEY (`categoriaId`) REFERENCES `categorias` (`categoriaId`) ON UPDATE CASCADE,
  CONSTRAINT `libros_formatolibroid_foreign` FOREIGN KEY (`formatoLibroId`) REFERENCES `formatoslibro` (`formatoLibroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckLibrosIsbn` CHECK (`isbn` regexp '^([0-9]{9}[0-9X]|[0-9]{13})$'),
  CONSTRAINT `ckLibrosPrecioVenta` CHECK (`precioVenta` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `libros` WRITE;
/*!40000 ALTER TABLE `libros` DISABLE KEYS */;
INSERT INTO `libros` VALUES
(1,'9789992600001','Prisión verde',8,1,350.00,12,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(2,'9789992600002','Blanca Olmedo',8,3,320.00,0,'libros/blanca-olmedo.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(3,'9789992600003','El vampiro',8,1,280.00,6,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(4,'9789992600004','Corriente lírica',5,3,250.00,4,'libros/corriente-lirica.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(5,'9789992600005','Laravel paso a paso',2,3,780.00,0,'libros/laravel-paso-a-paso.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(6,'9789992600006','Bases de datos con MySQL',2,2,520.00,0,'libros/bases-de-datos-con-mysql.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(7,'9789992600007','Diseño web accesible',2,2,450.00,0,'libros/diseno-web-accesible.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(8,'9789992600008','Redes para principiantes',2,1,610.00,3,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(9,'9789992600009','Breve historia de Honduras',3,3,410.00,8,'libros/breve-historia-de-honduras.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(10,'9789992600010','Centroamérica en el siglo XIX',3,1,540.00,0,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(11,'9789992600011','Crónicas de la Independencia',3,2,300.00,0,'libros/cronicas-de-la-independencia.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(12,'9789992600012','El jaguar que no rugía',4,1,180.00,20,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(13,'9789992600013','Cuentos del río Choluteca',4,3,200.00,15,'libros/cuentos-del-rio-choluteca.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(14,'9789992600014','La niña y el volcán',4,1,190.00,0,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(15,'9789992600015','Versos de agua y sal',5,1,230.00,7,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(16,'9789992600016','Antología del Golfo de Fonseca',5,2,150.00,0,'libros/antologia-del-golfo-de-fonseca.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(17,'9789992600017','El universo en un grano de arena',6,3,480.00,5,'libros/el-universo-en-un-grano-de-arena.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(18,'9789992600018','Química de la vida diaria',6,1,390.00,9,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(19,'9789992600019','Volcanes de Centroamérica',6,2,350.00,0,'libros/volcanes-de-centroamerica.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(20,'9789992600020','Finanzas para jóvenes',7,3,300.00,10,'libros/finanzas-para-jovenes.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(21,'9789992600021','Hábitos que transforman',7,1,280.00,0,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(22,'9789992600022','La casa de las buganvilias',1,1,420.00,11,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(23,'9789992600023','Lluvia sobre Tegucigalpa',1,3,390.00,2,'libros/lluvia-sobre-tegucigalpa.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(24,'9789992600024','El último tren a La Ceiba',1,1,360.00,0,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(25,'9789992600025','Sombras en el malecón',1,2,260.00,0,'libros/sombras-en-el-malecon.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(26,'9789992600026','Memorias de un cafetal',1,3,410.00,6,'libros/memorias-de-un-cafetal.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(27,'9789992600027','Programación en PHP moderno',2,3,690.00,4,'libros/programacion-en-php-moderno.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(28,'9789992600028','Introducción a la ciberseguridad',2,1,720.00,0,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(29,'9789992600029','Mitos y leyendas hondureñas',8,3,270.00,14,'libros/mitos-y-leyendas-hondurenas.pdf',1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL),
(30,'9789992600030','Cartas desde Amapala',8,1,310.00,5,NULL,1,NULL,NULL,'2026-12-11 00:16:57','2026-12-11 00:16:57',NULL);
/*!40000 ALTER TABLE `libros` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `librosautores` WRITE;
/*!40000 ALTER TABLE `librosautores` DISABLE KEYS */;
INSERT INTO `librosautores` VALUES
(1,1,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(2,2,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(3,3,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(4,4,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(5,5,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(5,6,2,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(6,6,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(7,5,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(8,10,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(9,7,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(10,8,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(11,14,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(12,9,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(13,9,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(13,14,2,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(14,11,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(15,11,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(16,14,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(17,12,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(18,13,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(19,8,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(20,12,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(21,13,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(22,10,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(23,7,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(24,11,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(25,8,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(26,7,2,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(26,14,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(27,6,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(28,5,2,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(28,10,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(29,4,1,'2026-12-11 00:16:57','2026-12-11 00:16:57'),
(30,2,1,'2026-12-11 00:16:57','2026-12-11 00:16:57');
/*!40000 ALTER TABLE `librosautores` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `licenciaslectura` WRITE;
/*!40000 ALTER TABLE `licenciaslectura` DISABLE KEYS */;
/*!40000 ALTER TABLE `licenciaslectura` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `metodospago` WRITE;
/*!40000 ALTER TABLE `metodospago` DISABLE KEYS */;
INSERT INTO `metodospago` VALUES
(1,'EFECTIVO','Efectivo','Pago en caja',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'TARJETA','Tarjeta','Pago con tarjeta (simulado)',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'TRANSFERENCIA','Transferencia','Transferencia bancaria (simulada)',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `metodospago` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
(19,'2026_12_11_001500_create_seguimientos_libro_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `modalidadeslibro` WRITE;
/*!40000 ALTER TABLE `modalidadeslibro` DISABLE KEYS */;
INSERT INTO `modalidadeslibro` VALUES
(1,'FISICA','Compra física','Ejemplar impreso; descuenta existencias',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'DIGITAL','Compra digital','Habilita una licencia de lectura en línea',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `modalidadeslibro` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ordenesventa` WRITE;
/*!40000 ALTER TABLE `ordenesventa` DISABLE KEYS */;
/*!40000 ALTER TABLE `ordenesventa` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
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
  PRIMARY KEY (`proveedorId`),
  UNIQUE KEY `proveedores_codigo_unique` (`codigo`),
  UNIQUE KEY `proveedores_rtn_unique` (`rtn`),
  KEY `proveedores_razonsocial_index` (`razonSocial`),
  KEY `proveedores_estadoregistroid_index` (`estadoRegistroId`),
  CONSTRAINT `proveedores_estadoregistroid_foreign` FOREIGN KEY (`estadoRegistroId`) REFERENCES `estadosregistro` (`estadoRegistroId`) ON UPDATE CASCADE,
  CONSTRAINT `ckProveedoresRtn` CHECK (`rtn` regexp '^[0-9]{14}$')
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `proveedores` WRITE;
/*!40000 ALTER TABLE `proveedores` DISABLE KEYS */;
INSERT INTO `proveedores` VALUES
(1,'PRV-001','Distribuidora Editorial Centroamericana','08019001234567','María Zelaya','2234-5678','ventas@dec.test',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(2,'PRV-002','Librería Mayorista del Sur','06019009876543','José Andino','2780-1122','pedidos@lms.test',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(3,'PRV-003','Ediciones Guaymuras Distribución','08019005550101','Karla Pineda','2236-0001','contacto@edg.test',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(4,'PRV-004','Importadora de Libros del Caribe','01019004440202','Allan Castillo','2443-2200','compras@ilc.test',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(5,'PRV-005','Papelería y Libros Pacífico','06019003330303','Rosa Matute','2782-4500','info@plp.test',2,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL),
(6,'PRV-006','Editorial Universitaria Regional','08019002220404','Hugo Ramos','2232-8080','editorial@eur.test',1,1,NULL,NULL,'2026-12-11 00:16:58','2026-12-11 00:16:58',NULL);
/*!40000 ALTER TABLE `proveedores` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reposicionesinventario` WRITE;
/*!40000 ALTER TABLE `reposicionesinventario` DISABLE KEYS */;
/*!40000 ALTER TABLE `reposicionesinventario` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `secuenciasdocumento` WRITE;
/*!40000 ALTER TABLE `secuenciasdocumento` DISABLE KEYS */;
INSERT INTO `secuenciasdocumento` VALUES
(1,'CLI','Clientes','CLI-',6,26,'2026-12-11 00:16:56','2026-12-11 00:16:58'),
(2,'ORD','Órdenes de venta','ORD-',8,1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(3,'FAC','Facturas','000-001-01-',8,1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(4,'REP','Entradas de inventario','REP-',8,1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(5,'SOL','Solicitudes de seguimiento','SOL-',8,1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `secuenciasdocumento` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `seguimientoslibro` WRITE;
/*!40000 ALTER TABLE `seguimientoslibro` DISABLE KEYS */;
/*!40000 ALTER TABLE `seguimientoslibro` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `tiposseguimiento` WRITE;
/*!40000 ALTER TABLE `tiposseguimiento` DISABLE KEYS */;
INSERT INTO `tiposseguimiento` VALUES
(1,'FAVORITO','Favorito','Libro guardado por interés',1,'2026-12-11 00:16:56','2026-12-11 00:16:56'),
(2,'EN_ESPERA','En espera de existencias','Avisar por correo cuando haya existencias',1,'2026-12-11 00:16:56','2026-12-11 00:16:56');
/*!40000 ALTER TABLE `tiposseguimiento` ENABLE KEYS */;
UNLOCK TABLES;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Administrador B.O.O.K.','admin@book.test',NULL,'$2y$12$.z9NoCrw86IFtpgtv6Ap0eNdlVZJpEE7gfxVLnb7Z1vND8tbHphL.',NULL,'2026-12-11 06:16:57','2026-12-11 06:16:57');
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

