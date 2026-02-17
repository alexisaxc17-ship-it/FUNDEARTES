-- MariaDB dump 10.19  Distrib 10.5.23-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: sistema1_fundeartesDB
-- ------------------------------------------------------
-- Server version	10.5.23-MariaDB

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
-- Table structure for table `adquisicion`
--

DROP TABLE IF EXISTS `adquisicion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `adquisicion` (
  `idAdquisicio` varchar(255) NOT NULL,
  `fechaAdquisicion` date DEFAULT NULL,
  `formaAdquisicion` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `idUsuario` varchar(255) DEFAULT NULL,
  `idDonante` varchar(255) DEFAULT NULL,
  `concepto` varchar(220) NOT NULL,
  PRIMARY KEY (`idAdquisicio`) USING BTREE,
  KEY `fk_adquisicion_usuario_1` (`idUsuario`),
  KEY `fk_adquisicion_donantes_1` (`idDonante`),
  CONSTRAINT `fk_adquisicion_donantes_1` FOREIGN KEY (`idDonante`) REFERENCES `donantes` (`idDonante`),
  CONSTRAINT `fk_adquisicion_usuario_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuario` (`idUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `adquisicion`
--

LOCK TABLES `adquisicion` WRITE;
/*!40000 ALTER TABLE `adquisicion` DISABLE KEYS */;
INSERT INTO `adquisicion` VALUES ('20563','2024-01-01','DONACION',NULL,'GC058','ES907','3 instrumetos'),('20577','2024-01-17','DONACION',NULL,'WP917','ES907','donacion a la institucion por 5ª aniversario');
/*!40000 ALTER TABLE `adquisicion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `asignatura`
--

DROP TABLE IF EXISTS `asignatura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asignatura` (
  `idAsignatura` varchar(255) NOT NULL,
  `nombreAsignatura` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idAsignatura`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asignatura`
--

LOCK TABLES `asignatura` WRITE;
/*!40000 ALTER TABLE `asignatura` DISABLE KEYS */;
INSERT INTO `asignatura` VALUES ('BA524','BARITONO','ACTIVO','GC058'),('CL866','CLARINETE','ACTIVO','GC058'),('CO448','CONTRABAJO','ACTIVO','GC058'),('F637','FLAUTA ','ACTIVO','GC058'),('GU556','GUITARRA','ACTIVO','GC058'),('PI440','PIANO','ACTIVO','GC058'),('SA465','SAXOFóN','ACTIVO','GC058'),('ST979','SAXOFON TENOR','ACTIVO','GC058'),('TR092','TROMPETA','ACTIVO','GC058'),('TR783','TROMBóN','ACTIVO','GC058'),('TU473','TUBA','ACTIVO','GC058'),('VI070','VIOLONCELLO','ACTIVO','GC058'),('VI103','VIOLíN','ACTIVO','GC058'),('VI341','VIOLA','ACTIVO','GC058');
/*!40000 ALTER TABLE `asignatura` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_asignatura` AFTER INSERT ON `asignatura` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Asignatura', NULL, concat(NEW.idAsignatura ,', ',NEW.nombreAsignatura)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_signatura` AFTER UPDATE ON `asignatura` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
            INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
            VALUES (NEW.bitacora, 'Edición de estado', 'Asignatura', NULL,NULL,CONCAT(OLD.idAsignatura, ', ', OLD.estado), CONCAT(NEW.idAsignatura, ', ',NEW.estado));
 
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
        
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
        VALUES (NEW.bitacora, 'Edición', 'Asignatura', CONCAT(OLD.idAsignatura, ', ', OLD.nombreAsignatura), CONCAT(NEW.idAsignatura, ', ', NEW.nombreAsignatura),   NULL,NULL);
        
     END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `aula`
--

DROP TABLE IF EXISTS `aula`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `aula` (
  `idAula` varchar(255) NOT NULL,
  `nombreAula` varchar(255) DEFAULT NULL,
  `Capacidad` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idAula`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aula`
--

LOCK TABLES `aula` WRITE;
/*!40000 ALTER TABLE `aula` DISABLE KEYS */;
INSERT INTO `aula` VALUES ('CYC515','CONTRABAJO Y CHELLO','1','ACTIVO','GC058'),('PYG126','PIANO Y GUITARRA','2','ACTIVO','GC058'),('SYT665','SAXOFóN Y TROMPETA','2','ACTIVO','GC058'),('TYS309','TEORíA Y SOLFEO','1','ACTIVO','GC058'),('VYV541','VIOLA Y VIOLíN','2','ACTIVO','GC058');
/*!40000 ALTER TABLE `aula` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_aula` AFTER INSERT ON `aula` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Aula', NULL, concat(NEW.idAula,', ',NEW.nombreAula,', ',NEW.Capacidad)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_aula` AFTER UPDATE ON `aula` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
    IF NEW.estado != OLD.estado THEN
            INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
            VALUES (NEW.bitacora, 'Edición de estado', 'Aula', NULL,NULL, concat(old.idAula,', ',old.estado), concat(NEW.idAula,', ',NEW.estado));
    
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
        
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
        VALUES (NEW.bitacora, 'Edición', 'Aula', concat(OLD.idAula,', ',OLD.nombreAula,', ',OLD.Capacidad), concat(NEW.idAula,', ',NEW.nombreAula,', ',NEW.Capacidad), NULL,NULL);
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `bitacora`
--

DROP TABLE IF EXISTS `bitacora`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bitacora` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` char(50) DEFAULT NULL,
  `accion` varchar(255) DEFAULT NULL,
  `tabla_afectada` varchar(255) DEFAULT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `valor_anterior_estado` text DEFAULT NULL,
  `valor_nuevo_estado` text DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=173 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bitacora`
--

LOCK TABLES `bitacora` WRITE;
/*!40000 ALTER TABLE `bitacora` DISABLE KEYS */;
INSERT INTO `bitacora` VALUES (33,'GC058','Edición de estado','Empleado',NULL,NULL,'GC971, ACTIVO','GC971, INACTIVO','2024-01-16 05:57:39'),(34,'GC058','Edición de estado','Empleado',NULL,NULL,'MM451, ACTIVO','MM451, INACTIVO','2024-01-16 05:57:47'),(35,'GC058','Edición estado','Usuario',NULL,NULL,'EC152, ACTIVO','EC152, INACTIVO','2024-01-16 05:58:18'),(36,'GC058','Edición estado','Usuario',NULL,NULL,'JR007, ACTIVO','JR007, INACTIVO','2024-01-16 05:58:26'),(37,'GC058','Edición estado','Usuario',NULL,NULL,'KG457, ACTIVO','KG457, INACTIVO','2024-01-16 05:58:32'),(38,'GC058','Edición de estado','Empleado',NULL,NULL,'CC630, ACTIVO','CC630, INACTIVO','2024-01-16 05:58:58'),(39,'GC058','Edición de estado','Empleado',NULL,NULL,'GC837, ACTIVO','GC837, INACTIVO','2024-01-16 05:59:06'),(40,'GC058','Edición de estado','Empleado',NULL,NULL,'MH823, ACTIVO','MH823, INACTIVO','2024-01-16 05:59:09'),(41,'GC058','Edición de estado','Empleado',NULL,NULL,'RD082, ACTIVO','RD082, INACTIVO','2024-01-16 05:59:13'),(42,'GC058','Edición de estado','Especialidad',NULL,NULL,'PR071, ACTIVO','PR071, INACTIVO','2024-01-16 05:59:36'),(43,'GC058','Edición de estado','Especialidad',NULL,NULL,'PR899, ACTIVO','PR899, INACTIVO','2024-01-16 05:59:39'),(44,'GC058','Edición de estado','Cargo',NULL,NULL,'DO563, ACTIVO','DO563, INACTIVO','2024-01-16 05:59:52'),(45,'GC058','Edición de estado','Cargo',NULL,NULL,'PO409, ACTIVO','PO409, INACTIVO','2024-01-16 05:59:55'),(46,'GC058','Edición de estado','Rol',NULL,NULL,'PR129, ACTIVO','PR129, INACTIVO','2024-01-16 06:00:26'),(47,'GC058','Edición','Empleado','CC865, GUSTAVO ALEJANDRO, CUELLAR CORNEJO, cc17077@ues.edu.sv, 1998-08-14, /assets/fotos/empleados/emp_CC865_f4ca45d2247aea550cec2bc4ec278dbe.jpg, bario el calvario 2º av. sur san esteban Catarina, San Vicente, bario el calvario 2º av. sur san esteban Catarina, San Vicente, 33205451-0','GC058, GUSTAVO ALEJANDRO, CUELLAR CORNEJO, cc17077@ues.edu.sv, 1998-08-14, /assets/fotos/empleados/emp_CC865_c8191424677957c9c13f702f59ca39aa.jpg, bario el calvario 2º av. sur san esteban Catarina, San Vicente, bario el calvario 2º av. sur san esteban Catarina, San Vicente, 33205451-0',NULL,NULL,'2024-01-16 06:13:31'),(48,'GC058','Inserción de empleado','Telefonos',NULL,'103, CC865, (503)+ 4444-2312',NULL,NULL,'2024-01-16 06:13:46'),(49,'GC058','Inserción','Empleado',NULL,'CC568, ELVIN BESALIEL, CORTEZ CUBIAS, CC20011@ues.edu.sv, 2001-03-27, /assets/fotos/empleados/emp_CC568_4408471acd8af93d9284876cfda55def.jpg, Ilobasco, Cabañas, Ilobasco, Cabañas, 15564613-2',NULL,NULL,'2024-01-16 06:15:18'),(50,'GC058','Inserción de empleado','Telefonos',NULL,'104, CC568, (503)+ 4484-6846',NULL,NULL,'2024-01-16 06:15:28'),(51,'GC058','Edición','Empleado','CC568, ELVIN BESALIEL, CORTEZ CUBIAS, CC20011@ues.edu.sv, 2001-03-27, /assets/fotos/empleados/emp_CC568_4408471acd8af93d9284876cfda55def.jpg, Ilobasco, Cabañas, Ilobasco, Cabañas, 15564613-2','GC058, ELVIN BESALIEL, CORTEZ CUBIAS, CC20011@ues.edu.sv, 2001-03-27, /assets/fotos/empleados/emp_CC568_4408471acd8af93d9284876cfda55def.jpg, Ilobasco, Cabañas, Ilobasco, Cabañas, 15564613-2',NULL,NULL,'2024-01-16 06:15:39'),(52,'GC058','Inserción','Empleado',NULL,'SC090, WALTER ALEXIS, SANCHEZ CERRITOS, SC20044@ues.edu.sv, 2001-01-10, /assets/fotos/empleados/emp_SC090_06966d7d260e639fdb71801bbfccdc3d.jpg, San Estaban Catarina, San Vicente, San Estaban Catarina, San Vicente, 85645665-5',NULL,NULL,'2024-01-16 06:18:47'),(53,'GC058','Inserción','Usuario',NULL,'EC039, CC568, S782, ELVIN CORTEZ, CC20011@ues.edu.sv',NULL,NULL,'2024-01-16 06:19:32'),(54,'GC058','Inserción','Usuario',NULL,'WS629, SC090, SDPI960, WALTER SANCHEZ, SC20044@ues.edu.sv',NULL,NULL,'2024-01-16 06:19:51'),(55,'GC058','Inserción','Asignatura',NULL,'SA465, SAXOFóN',NULL,NULL,'2024-01-16 06:25:31'),(56,'GC058','Inserción','Asignatura',NULL,'CL866, CLARINETE',NULL,NULL,'2024-01-16 06:25:36'),(57,'GC058','Inserción','Asignatura',NULL,'F637, FLAUTA ',NULL,NULL,'2024-01-16 06:25:40'),(58,'GC058','Inserción','Asignatura',NULL,'TR092, TROMPETA',NULL,NULL,'2024-01-16 06:25:46'),(59,'GC058','Inserción','Asignatura',NULL,'TU473, TUBA',NULL,NULL,'2024-01-16 06:25:49'),(60,'GC058','Inserción','Asignatura',NULL,'BA524, BARíTONO',NULL,NULL,'2024-01-16 06:25:53'),(61,'GC058','Inserción','Asignatura',NULL,'TR783, TROMBóN',NULL,NULL,'2024-01-16 06:26:08'),(62,'GC058','Edición','Asignatura','BA524, BARíTONO','BA524, BARITONO',NULL,NULL,'2024-01-16 06:26:18'),(63,'GC058','Inserción','Asignatura',NULL,'VI103, VIOLíN',NULL,NULL,'2024-01-16 06:26:32'),(64,'GC058','Inserción','Asignatura',NULL,'VI070, VIOLONCELLO',NULL,NULL,'2024-01-16 06:26:38'),(65,'GC058','Inserción','Asignatura',NULL,'CO448, CONTRABAJO',NULL,NULL,'2024-01-16 06:26:41'),(66,'GC058','Inserción','Asignatura',NULL,'GU556, GUITARRA',NULL,NULL,'2024-01-16 06:26:45'),(67,'GC058','Inserción','Asignatura',NULL,'PI440, PIANO',NULL,NULL,'2024-01-16 06:26:49'),(68,'GC058','Inserción','Asignatura',NULL,'VI341, VIOLA',NULL,NULL,'2024-01-16 06:27:06'),(69,'GC058','Inserción','Empleado',NULL,'GC768, KEVIN ALEXANDER, GARCIA CRUZ, gc20062@ues.edu.sv, 2000-01-16, /assets/fotos/empleados/emp_GC768_bda961d3ba6471ac86c3230d3a90b4d0.jpg, Zacatecoluca, calle 54, Zacatecoluca, calle 54, 23232322-3',NULL,NULL,'2024-01-16 06:29:46'),(70,'GC058','Inserción de mayor ','Estudiante',NULL,'GC252, KEVIN ALEXANDER GARCIA CRUZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/est_GC252_1547e623197ada45324b050a5dd3d0b0.jpg',NULL,NULL,'2024-01-16 06:32:26'),(71,'GC058','Edición mayor estudiante','Estudiante','GC252, KEVIN ALEXANDER GARCIA CRUZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/est_GC252_1547e623197ada45324b050a5dd3d0b0.jpg','GC252, KEVIN ALEXANDER GARCIA CRUZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/est_GC252_1547e623197ada45324b050a5dd3d0b0.jpg',NULL,NULL,'2024-01-16 06:32:37'),(72,'GC058','Inserción','Aula',NULL,'CYC515, CONTRABAJO Y CHELLO, 1',NULL,NULL,'2024-01-16 06:32:50'),(73,'GC058','Inserción','Aula',NULL,'VYV541, VIOLA Y VIOLíN, 2',NULL,NULL,'2024-01-16 06:33:18'),(74,'GC058','Inserción','Aula',NULL,'SYT665, SAXOFóN Y TROMPETA, 2',NULL,NULL,'2024-01-16 06:33:28'),(75,'GC058','Inserción','Aula',NULL,'TYS309, TEORíA Y SOLFEO, 1',NULL,NULL,'2024-01-16 06:33:37'),(76,'GC058','Inserción','Aula',NULL,'PYG126, PIANO Y GUITARRA, 2',NULL,NULL,'2024-01-16 06:33:42'),(77,'GC058','Inserción','Cargo',NULL,'DO401, DOCENTE',NULL,NULL,'2024-01-16 06:36:34'),(78,'GC058','Edición','Empleado','GC768, KEVIN ALEXANDER, GARCIA CRUZ, gc20062@ues.edu.sv, 2000-01-16, /assets/fotos/empleados/emp_GC768_bda961d3ba6471ac86c3230d3a90b4d0.jpg, Zacatecoluca, calle 54, Zacatecoluca, calle 54, 23232322-3','GC058, KEVIN ALEXANDER, GARCIA CRUZ, gc20062@ues.edu.sv, 2000-01-16, /assets/fotos/empleados/emp_GC768_bda961d3ba6471ac86c3230d3a90b4d0.jpg, Zacatecoluca, calle 54, Zacatecoluca, calle 54, 23232322-3',NULL,NULL,'2024-01-16 06:37:35'),(79,'GC058','Edición mayor estudiante','Estudiante','GC252, KEVIN ALEXANDER GARCIA CRUZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/est_GC252_1547e623197ada45324b050a5dd3d0b0.jpg','GC252, FLAVIO ALEJANDRO MOLINA HERNáNDEZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/estGC252_5dfff7fdd81844273fbd36e424ed4aea.jpg',NULL,NULL,'2024-01-16 06:38:56'),(80,'GC058','Inserción','Especialidad',NULL,'CO430, CONTRABAJO',NULL,NULL,'2024-01-16 06:39:18'),(81,'GC058','Inserción','Especialidad',NULL,'VI142, VIOLíN',NULL,NULL,'2024-01-16 06:39:25'),(82,'GC058','Inserción','Especialidad',NULL,'TR565, TROMPETA',NULL,NULL,'2024-01-16 06:39:32'),(83,'GC058','Inserción','Especialidad',NULL,' S935,  SAXOFóN CLARINETE FLAUTA ',NULL,NULL,'2024-01-16 06:39:43'),(84,'GC058','Inserción','Especialidad',NULL,'TTBT924, TROMPETA TUBA BARITONO TROMBON',NULL,NULL,'2024-01-16 06:40:08'),(85,'GC058','Edición','Especialidad',' S935,  SAXOFóN CLARINETE FLAUTA ',' S935,  SAXOFON CLARINETE FLAUTA ',NULL,NULL,'2024-01-16 06:40:15'),(86,'GC058','Inserción','Especialidad',NULL,'TYS329, TEORIA Y SOLFEO ',NULL,NULL,'2024-01-16 06:40:27'),(87,'GC058','Edición','Especialidad','VI142, VIOLíN','VI142, VIOLIN',NULL,NULL,'2024-01-16 06:40:36'),(88,'GC058','Inserción','Especialidad',NULL,'GU228, GUITARRA',NULL,NULL,'2024-01-16 06:40:56'),(89,'GC058','Inserción','Especialidad',NULL,'PI449, PIANO',NULL,NULL,'2024-01-16 06:41:01'),(90,'GC058','Inserción','Especialidad',NULL,'VI590, VIOLONCELLO',NULL,NULL,'2024-01-16 06:41:23'),(91,'GC058','Inserción','Empleado',NULL,'DL980, MANUEL ENRIQUE, DOMíNGUEZ LóPEZ, dl14006@ues.edu.sv, 1999-01-16, /assets/fotos/empleados/emp_DL980_8e2c93a7dc17ab24c6ddae944cc28773.jpg, San Vicente, Casa # 4 Pasaje 2, San Vicente, Casa # 4 Pasaje 2, 23323232-3',NULL,NULL,'2024-01-16 06:44:22'),(92,'GC058','Inserción','Marca',NULL,'FE581, FENDER',NULL,NULL,'2024-01-16 06:56:38'),(93,'GC058','Inserción','Marca',NULL,'GI863, GIBSON',NULL,NULL,'2024-01-16 06:56:42'),(94,'GC058','Inserción','Marca',NULL,'YA832, YAMAHA',NULL,NULL,'2024-01-16 06:56:45'),(95,'GC058','Inserción','Marca',NULL,'RO116, ROLAND',NULL,NULL,'2024-01-16 06:56:48'),(96,'GC058','Inserción','Marca',NULL,'S&S208, STEINWAY & SONS',NULL,NULL,'2024-01-16 06:56:53'),(97,'GC058','Inserción','Marca',NULL,'MA658, MARTIN',NULL,NULL,'2024-01-16 06:56:58'),(98,'GC058','Inserción','Marca',NULL,'TA738, TAYLOR',NULL,NULL,'2024-01-16 06:57:04'),(99,'GC058','Inserción','Marca',NULL,'P(RS860, PRS (PAUL REED SMITH)',NULL,NULL,'2024-01-16 06:57:09'),(100,'GC058','Inserción','Marca',NULL,'CA530, CASIO',NULL,NULL,'2024-01-16 06:57:27'),(101,'GC058','Inserción','Marca',NULL,'RO771, RODE',NULL,NULL,'2024-01-16 06:57:31'),(102,'GC058','Inserción','Marca',NULL,'TE053, TC ELECTRONIC',NULL,NULL,'2024-01-16 06:57:45'),(103,'GC058','Inserción','Marca',NULL,'SA053, SABIAN',NULL,NULL,'2024-01-16 06:57:55'),(104,'GC058','Inserción','Categoria',NULL,'PE309, PERCUSIóN',NULL,NULL,'2024-01-16 06:58:43'),(105,'GC058','Inserción','Categoria',NULL,'VM016, VIENTOS METALES ',NULL,NULL,'2024-01-16 06:58:50'),(106,'GC058','Inserción','Categoria',NULL,'VM846, VIENTOS MADERA ',NULL,NULL,'2024-01-16 06:58:55'),(107,'GC058','Inserción','Categoria',NULL,'C751, CUERDAS ',NULL,NULL,'2024-01-16 06:59:00'),(108,'GC058','Inserción','Categoria',NULL,'TE819, TECLADO',NULL,NULL,'2024-01-16 06:59:30'),(109,'GC058','Inserción','Categoria',NULL,'EL673, ELECTRóNICOS',NULL,NULL,'2024-01-16 06:59:36'),(110,'GC058','Edición','Categoria','EL673, ELECTRóNICOS','EL673, ELECTRONICOS',NULL,NULL,'2024-01-16 06:59:53'),(111,'GC058','Edición','Categoria','PE309, PERCUSIóN','PE309, PERCUSION',NULL,NULL,'2024-01-16 06:59:59'),(112,'GC058','Inserción','Instrumento',NULL,'GU552, GUITARRA, /assets/fotos/instrumentos/inc_GU552_b8220e74d3c119bc17bec3d671bc201d.jpg, C751, CA530',NULL,NULL,'2024-01-16 07:00:46'),(113,'GC058','Inserción','Instrumento',NULL,'VI111, VIOLIN, /assets/fotos/instrumentos/inc_VI111_1f9d0ca12637e478e54fec65f0bce9cb.jpg, C751, CA530',NULL,NULL,'2024-01-16 07:01:16'),(114,'GC058','Inserción','Instrumento',NULL,'TR331, TROMPETA, /assets/fotos/instrumentos/inc_TR331_c2ee182d9be171e867aa465ee03d2a7a.jpg, VM016, RO771',NULL,NULL,'2024-01-16 07:01:40'),(115,'GC058','Inserción','Instrumento',NULL,'CL653, CLARINETE, /assets/fotos/instrumentos/inc_CL653_08d4d45d64348a15f62332a16e9549f8.jpg, VM846, S&S208',NULL,NULL,'2024-01-16 07:01:59'),(116,'GC058','Inserción','Instrumento',NULL,'FL484, FLAUTA, /assets/fotos/instrumentos/inc_FL484_523a39227ea8c8a055bcf947280e3455.jpg, VM846, SA053',NULL,NULL,'2024-01-16 07:02:18'),(117,'GC058','Inserción','Instrumento',NULL,'GU416, GUITARRA, /assets/fotos/instrumentos/inc_GU416_89e3bc4caea2e5c4f86e8defb2b52cb8.jpg, EL673, MA658',NULL,NULL,'2024-01-16 07:02:33'),(118,'GC058','Inserción','Instrumento',NULL,'PI042, PIANO, /assets/fotos/instrumentos/inc_PI042_beeb35a340011245cf2f1cd1276a6dd6.jpg, TE819, RO116',NULL,NULL,'2024-01-16 07:02:58'),(119,'GC058','Inserción','Instrumento',NULL,'PI133, PIANO, /assets/fotos/instrumentos/inc_PI133_45d9ef64fe395a6cc373c14b5ac1a0d0.jpg, TE819, P(RS860',NULL,NULL,'2024-01-16 07:03:15'),(120,'GC058','Inserción de mayor ','Estudiante',NULL,'WW505, WEEWEW WEWE WEWE WEWE 2000-01-02 Soltero/a nanironoa@gmail.com 23423232-_ wewq wqew qq /assets/fotos/estudiantes/fotos/est_WW505_c6bb5b67a520b5326c55f825344a3b80.jpg',NULL,NULL,'2024-01-16 07:11:14'),(121,'GC058','Edición mayor estudiante','Estudiante','GC252, FLAVIO ALEJANDRO MOLINA HERNáNDEZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/estGC252_5dfff7fdd81844273fbd36e424ed4aea.jpg','GC252, FLAVIO ALEJANDRO MOLINA HERNáNDEZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/estGC252_5dfff7fdd81844273fbd36e424ed4aea.jpg',NULL,NULL,'2024-01-16 07:12:15'),(122,'GC058','Edición menor estudiante','Estudiante','WW505, WEEWEW WEWE WEWE WEWE 2000-01-02 Soltero/a wewq wqew qq /assets/fotos/estudiantes/fotos/est_WW505_c6bb5b67a520b5326c55f825344a3b80.jpg Escobar Serran Escobar Serran Ambos Padres wew wew (503)+ 1232-3232','WW505, WEEWEW WEWE WEWE WEWE 2018-01-02 Soltero/a wewq wqew qq /assets/fotos/estudiantes/fotos/est_WW505_c6bb5b67a520b5326c55f825344a3b80.jpg Escobar Serran Escobar Serran Ambos Padres wew wew (503)+ 1232-3232',NULL,NULL,'2024-01-16 07:13:04'),(123,'GC058','Edición mayor estudiante','Estudiante','GC252, FLAVIO ALEJANDRO MOLINA HERNáNDEZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/estGC252_5dfff7fdd81844273fbd36e424ed4aea.jpg','GC252, FLAVIO ALEJANDRO MOLINA HERNáNDEZ 2001-01-04 Soltero/a gc20062@ues.edu.sv 56465456-8 San Vicente /assets/fotos/estudiantes/fotos/estGC252_5dfff7fdd81844273fbd36e424ed4aea.jpg',NULL,NULL,'2024-01-17 01:04:58'),(124,'GC058','Edición de estado','Estudiante',NULL,NULL,'WW505, ACTIVO','WW505, INACTIVO','2024-01-17 01:05:14'),(125,'GC058','Inserción de mayor ','Estudiante',NULL,'CE882, RENáN GILBERTO CARRANZA ESTUPINIAN 1999-01-03 Soltero/a cc20011@ues.edu.sv 16556152-6 San Vicente /assets/fotos/estudiantes/fotos/est_CE882_83bad5a61d48f4c3e40df9e4b441ddcd.jpg',NULL,NULL,'2024-01-17 03:12:31'),(126,'GC058','Inserción de mayor ','Estudiante',NULL,'SD868, JORGE DANIEL SANCHEZ DIAZ 2001-01-03 Soltero/a cc20011@ues.edu.sv 78489489-4 San Vicente, Bajada de san vicente /assets/fotos/estudiantes/fotos/est_SD868_4bf50fbc32f3770f25651f24538ff434.jpg',NULL,NULL,'2024-01-17 03:16:10'),(127,'GC058','Inserción de menor','Estudiante',NULL,'AR541, JOSUé ADONAY AGUILAR RIVAS 2018-01-11 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg Alejandro Jiménez Gabriela Ramírez Solo Madre Gabriela Ramírez (503)+ 7847-8947',NULL,NULL,'2024-01-17 03:19:02'),(128,'GC058','Edición menor estudiante','Estudiante','AR541, JOSUé ADONAY AGUILAR RIVAS 2018-01-11 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg Alejandro Jiménez Gabriela Ramírez Solo Madre Gabriela Ramírez (503)+ 7847-8947','AR541, JOSUé ADONAY AGUILAR RIVAS 2018-01-11 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg Alejandro Jiménez Gabriela Ramírez Solo Madre Gabriela Ramírez (503)+ 7847-8947',NULL,NULL,'2024-01-17 03:19:14'),(129,'GC058','Inserción de mayor ','Estudiante',NULL,'MD177, NELLYS ELENA MARTINEZ DURáN 1999-01-04 Soltero/a CC20011@ues.edu.sv 49848948-9 Ilobasco, Cabañas /assets/fotos/estudiantes/fotos/est_MD177_9b6320effc72e8b8406b5e963f5f63eb.jpg',NULL,NULL,'2024-01-17 03:39:54'),(130,'GC058','Edición menor estudiante','Estudiante','AR541, JOSUé ADONAY AGUILAR RIVAS 2018-01-11 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg Alejandro Jiménez Gabriela Ramírez Solo Madre Gabriela Ramírez (503)+ 7847-8947','AR541, JOSUE ADONAY AGUILAR RIVAS 2018-01-11 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg Alejandro Jiménez Gabriela Ramírez Solo Madre Gabriela Ramírez (503)+ 7847-8947',NULL,NULL,'2024-01-17 03:41:25'),(131,'GC058','Inserción de menor','Estudiante',NULL,'ES350, GERSON STANLEY ESCOBAR SERRANO 2018-01-10 Soltero/a San Vicente /assets/fotos/estudiantes/fotos/est_ES350_459d88272d6398f1c165d4a22748035a.jpg Andrés Martínez Gabriela Ramírez Familiares Gabriela Ramírez (503)+ 3234-3432',NULL,NULL,'2024-01-17 03:43:32'),(132,'GC058','Inserción de mayor ','Estudiante',NULL,'CA680, KAREN ARACELI CHOPIN ALVARADO 2003-01-10 Soltero/a CC20011@ues.edu.sv 34213423-4 Santa Clara, nacazpilo /assets/fotos/estudiantes/fotos/est_CA680_498ebccbee69ac50f180c7b0496d57be.jpg',NULL,NULL,'2024-01-17 03:48:11'),(133,'GC058','Inserción de mayor ','Estudiante',NULL,'CA132, SHELSY YAMILETH CONSTANZA ABARCA 2005-01-16 Casado/a CC20011@ues.edu.sv 74894894-8 Santa Clara, pepeto /assets/fotos/estudiantes/fotos/est_CA132_60b5df2b3d0cc37e93e7721d8333c31e.jpg',NULL,NULL,'2024-01-17 03:54:51'),(134,'GC058','Edición mayor estudiante','Estudiante','CE882, RENáN GILBERTO CARRANZA ESTUPINIAN 1999-01-03 Soltero/a cc20011@ues.edu.sv 16556152-6 San Vicente /assets/fotos/estudiantes/fotos/est_CE882_83bad5a61d48f4c3e40df9e4b441ddcd.jpg','CE882, RENAN GILBERTO CARRANZA ESTUPINIAN 1999-01-03 Soltero/a cc20011@ues.edu.sv 16556152-6 San Vicente /assets/fotos/estudiantes/fotos/est_CE882_83bad5a61d48f4c3e40df9e4b441ddcd.jpg',NULL,NULL,'2024-01-17 03:55:12'),(135,'GC058','Edición','Usuario','EC039, CC568, S782, ELVIN CORTEZ, CC20011@ues.edu.sv','EC039, CC568, S782, ELVIN CORTEZ, CC20011@ues.edu.sv',NULL,NULL,'2024-01-17 04:02:37'),(136,'GC058','Edición','Usuario','WS629, SC090, SDPI960, WALTER SANCHEZ, SC20044@ues.edu.sv','WS629, SC090, SDPI960, WALTER SANCHEZ, SC20044@ues.edu.sv',NULL,NULL,'2024-01-17 04:02:40'),(137,'','Edición','Rol','SDPI960, SECRETARIA DE PRESTAMOS INSTRUMENTOS, 2','SDPI960, SECRETARIA DE PRESTAMOS INSTRUMENTOS, 3',NULL,NULL,'2024-01-17 04:12:30'),(138,'GC058','Inserción','Horarios',NULL,'4, LUNES, 13:00, 15:00, VI103, VYV541, DL980',NULL,NULL,'2024-01-18 17:03:19'),(139,'GC058','Pago me matricula','Mensualidad',NULL,'43, 7, 2024-01-18, 2024-01-16, 10, MATRICULA, CA132, CANCELADA',NULL,NULL,'2024-01-18 17:16:48'),(140,'GC058','Inserción','Cargo',NULL,'O250, ORDENANZA ',NULL,NULL,'2024-01-18 17:27:41'),(141,'GC058','Edición de estado','Cargo',NULL,NULL,'O250, ACTIVO','O250, INACTIVO','2024-01-18 17:27:49'),(142,'GC058','Inserción','Horarios',NULL,'5, LUNES, 14:00, 15:00, BA524, VYV541, DL980',NULL,NULL,'2024-01-18 17:30:01'),(143,'GC058','Inserción','Horarios',NULL,'6, LUNES, 13:00, 15:00, VI103, TYS309, GC768',NULL,NULL,'2024-01-18 17:31:54'),(144,'GC058','Inserción','Horarios',NULL,'7, MARTES, 13:00, 15:00, VI103, VYV541, DL980',NULL,NULL,'2024-01-18 17:44:45'),(145,'GC058','Inserción','Cargo',NULL,'OR098, ORDENANZA',NULL,NULL,'2024-01-18 19:00:55'),(146,'GC058','Edición de estado','Cargo',NULL,NULL,'OR098, ACTIVO','OR098, INACTIVO','2024-01-18 19:01:05'),(147,'GC058','Edición','Cargo','OR098, ORDENANZA','OR098, ORDENANZAA',NULL,NULL,'2024-01-18 19:01:15'),(148,'GC058','Inserción','Cargo',NULL,'OR156, ORDENANZA',NULL,NULL,'2024-01-18 19:01:27'),(149,'GC058','Inserción','Rol',NULL,'SE901, SECRETARIA, 2',NULL,NULL,'2024-01-18 19:02:09'),(150,'GC058','Edición de estado','Rol',NULL,NULL,'SE901, ACTIVO','SE901, INACTIVO','2024-01-18 19:02:30'),(151,'GC058','Edición','Rol','SE901, SECRETARIA, 2','SE901, SECRETARIAA, 1',NULL,NULL,'2024-01-18 19:02:49'),(152,'GC058','Inserción','Asignatura',NULL,'ST979, SAXOFON TENOR',NULL,NULL,'2024-01-18 19:03:37'),(153,'GC058','Edición de estado','Asignatura',NULL,NULL,'ST979, ACTIVO','ST979, INACTIVO','2024-01-18 19:03:52'),(154,'GC058','Edición de estado','Asignatura',NULL,NULL,'ST979, INACTIVO','ST979, ACTIVO','2024-01-18 19:03:58'),(155,'GC058','Inserción','Aula',NULL,'TE877, TEORIA, 1',NULL,NULL,'2024-01-18 19:04:22'),(156,'GC058','Edición de estado','Aula',NULL,NULL,'TE877, ACTIVO','TE877, INACTIVO','2024-01-18 19:04:34'),(157,'GC058','Edición','Aula','TE877, TEORIA, 1','TE877, TEORIA, 1',NULL,NULL,'2024-01-18 19:04:35'),(158,'GC058','Edición','Aula','TE877, TEORIA, 1','TE877, TEORIAA, 1',NULL,NULL,'2024-01-18 19:04:48'),(159,'GC058','Inserción','Horarios',NULL,'8, LUNES, 13:00, 15:00, VI103, CYC515, GC768',NULL,NULL,'2024-01-18 19:06:30'),(160,'GC058','Inserción','Especialidad',NULL,'CL328, CLARINETE',NULL,NULL,'2024-01-18 19:07:55'),(161,'GC058','Edición de estado','Especialidad',NULL,NULL,'CL328, ACTIVO','CL328, INACTIVO','2024-01-18 19:08:03'),(162,'GC058','Edición de estado','Especialidad',NULL,NULL,'CL328, INACTIVO','CL328, ACTIVO','2024-01-18 19:08:12'),(163,'GC058','Inserción','Empleado',NULL,'SC273, WALTER ERNESTO, SANCHEZ CERRITOS, sc20000@ues.edu.sv, 2000-01-11, /assets/fotos/empleados/emp_SC273_5e5d761c171ebfad11dd4fdbdb318125.jpg, San Esteban Catrina, San Esteban Catrina, 12542521-4',NULL,NULL,'2024-01-18 19:11:48'),(164,'GC058','Inserción de empleado','Telefonos',NULL,'105, CC568, (503)+ 2145-5544',NULL,NULL,'2024-01-18 19:12:18'),(165,'GC058','Edición','Empleado','SC273, WALTER ERNESTO, SANCHEZ CERRITOS, sc20000@ues.edu.sv, 2000-01-11, /assets/fotos/empleados/emp_SC273_5e5d761c171ebfad11dd4fdbdb318125.jpg, San Esteban Catrina, San Esteban Catrina, 12542521-4','GC058, WALTER ERNESTO, SANCHEZ CERRITOS, ecortescubias@gmail.com, 2000-01-11, /assets/fotos/empleados/emp_SC273_5e5d761c171ebfad11dd4fdbdb318125.jpg, San Esteban Catrina, San Esteban Catrina, 12542521-4',NULL,NULL,'2024-01-18 19:13:51'),(166,'GC058','Inserción','Usuario',NULL,'WP917, SC273, AD799, WALTER PALACIOS, ecortescubias@gmail.com',NULL,NULL,'2024-01-18 19:15:14'),(167,'GC058','Edición','Usuario','WP917, SC273, AD799, WALTER PALACIOS, ecortescubias@gmail.com','WP917, SC273, AD799, WALTER PALACIOS, ecortescubias@gmail.com',NULL,NULL,'2024-01-18 19:16:35'),(168,'GC058','Edición','Usuario','WP917, SC273, AD799, WALTER PALACIOS, ecortescubias@gmail.com','WP917, SC273, AD799, WALTER PALACIOS, ecortescubias@gmail.com',NULL,NULL,'2024-01-18 19:18:47'),(169,'WP917','Inserción de mayor ','Estudiante',NULL,'SC877, KARLA VANESSA SANCHEZ CERRITOS 2000-01-02 Soltero/a karlavanessa@gmail.com 12222214-5 San Esteban /assets/fotos/estudiantes/fotos/est_SC877_8fb90a04e68be294bb66d9350a5682ac.jpg',NULL,NULL,'2024-01-18 19:23:50'),(170,'WP917','Pago me matricula','Mensualidad',NULL,'56, 20, 2024-01-18, 2024-01-18, 10, MATRICULA, SC877, CANCELADA',NULL,NULL,'2024-01-18 19:25:18'),(171,'WP917','Pago couta','Mensualidad',NULL,'57, 21, 2024-01-18, 2024-02-01, 5, CUOTA, SC877, CANCELADA',NULL,NULL,'2024-01-18 19:25:48'),(172,'WP917','Pago couta','Mensualidad',NULL,'58, 22, 2024-01-18, 2024-03-01, 5, CUOTA, SC877, CANCELADA',NULL,NULL,'2024-01-18 19:26:06');
/*!40000 ALTER TABLE `bitacora` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cargo`
--

DROP TABLE IF EXISTS `cargo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cargo` (
  `idCargo` varchar(255) NOT NULL,
  `nombreCargo` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idCargo`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cargo`
--

LOCK TABLES `cargo` WRITE;
/*!40000 ALTER TABLE `cargo` DISABLE KEYS */;
INSERT INTO `cargo` VALUES ('AD224','ADMINISTRADOR','ACTIVO',''),('DO401','DOCENTE','ACTIVO','GC058'),('OR156','ORDENANZA','ACTIVO','GC058'),('SA149','SECRETARIA ADMISTRATIVA','ACTIVO','GC058'),('SDI487','SECRETARIA DE INSTRUMENTOS','ACTIVO','');
/*!40000 ALTER TABLE `cargo` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_cargo` AFTER INSERT ON `cargo` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Cargo', NULL, concat(NEW.idCargo,', ',NEW.nombreCargo)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_cargo` AFTER UPDATE ON `cargo` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Cargo',concat(old.idCargo,', ',old.estado), concat(NEW.idCargo,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Cargo', concat(old.idCargo,', ',old.nombreCargo), 	
                concat(NEW.idCargo,', ',NEW.nombreCargo));
        
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categoria` (
  `idCategoria` varchar(255) NOT NULL,
  `nombreCategoria` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idCategoria`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES ('C751','CUERDAS ','ACTIVO','GC058'),('EL673','ELECTRONICOS','ACTIVO','GC058'),('PE309','PERCUSION','ACTIVO','GC058'),('TE819','TECLADO','ACTIVO','GC058'),('VM016','VIENTOS METALES ','ACTIVO','GC058'),('VM846','VIENTOS MADERA ','ACTIVO','GC058');
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_categoria` AFTER INSERT ON `categoria` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Categoria', NULL, concat(NEW.idCategoria,', ',NEW.nombreCategoria)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_categoria` AFTER UPDATE ON `categoria` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Categoria',concat(old.idCategoria,', ',old.estado), concat(NEW.idCategoria,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Categoria', concat(old.idCategoria,', ',old.nombreCategoria), 	
                concat(NEW.idCategoria,', ',NEW.nombreCategoria));
        
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `configuracion`
--

DROP TABLE IF EXISTS `configuracion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configuracion` (
  `precioMatricula` double DEFAULT NULL,
  `precioMensualidad` double DEFAULT NULL,
  `idUsuario` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuracion`
--

LOCK TABLES `configuracion` WRITE;
/*!40000 ALTER TABLE `configuracion` DISABLE KEYS */;
INSERT INTO `configuracion` VALUES (10,10,''),(10,10,''),(10,10,'');
/*!40000 ALTER TABLE `configuracion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalleasignaturas`
--

DROP TABLE IF EXISTS `detalleasignaturas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalleasignaturas` (
  `idDetalleAsignatura` int(255) NOT NULL AUTO_INCREMENT,
  `idEstudiante` varchar(255) DEFAULT NULL,
  `idAsignatura` varchar(255) DEFAULT NULL,
  `idUsuario` varchar(30) NOT NULL,
  PRIMARY KEY (`idDetalleAsignatura`),
  KEY `fk_detalleAsignaturas_asignatura_1` (`idAsignatura`),
  KEY `fk_detalleAsignaturas_estudiante_1` (`idEstudiante`),
  CONSTRAINT `fk_detalleAsignaturas_asignatura_1` FOREIGN KEY (`idAsignatura`) REFERENCES `asignatura` (`idAsignatura`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_detalleAsignaturas_estudiante_1` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiante` (`idEstudiante`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalleasignaturas`
--

LOCK TABLES `detalleasignaturas` WRITE;
/*!40000 ALTER TABLE `detalleasignaturas` DISABLE KEYS */;
INSERT INTO `detalleasignaturas` VALUES (91,'SD868','TR092',''),(92,'SD868','TU473',''),(95,'MD177','CO448',''),(96,'MD177','F637',''),(97,'AR541','TU473',''),(98,'ES350','PI440',''),(99,'CA680','GU556',''),(100,'CA680','PI440',''),(101,'CA132','SA465',''),(102,'CE882','F637',''),(103,'SC877','F637',''),(104,'SC877','PI440',''),(105,'SC877','SA465','');
/*!40000 ALTER TABLE `detalleasignaturas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalleprestamos`
--

DROP TABLE IF EXISTS `detalleprestamos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalleprestamos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idInventario` varchar(255) NOT NULL,
  `idPrestamo` varchar(255) NOT NULL,
  `estado` varchar(255) NOT NULL,
  `observacion` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detalleprestamos_inventario_1` (`idInventario`),
  KEY `fk_detalleprestamos_prestamoinstrumento_1` (`idPrestamo`),
  CONSTRAINT `fk_detalleprestamos_inventario_1` FOREIGN KEY (`idInventario`) REFERENCES `inventario` (`idInventario`),
  CONSTRAINT `fk_detalleprestamos_prestamoinstrumento_1` FOREIGN KEY (`idPrestamo`) REFERENCES `prestamoinstrumento` (`idPrestamo`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=20991 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalleprestamos`
--

LOCK TABLES `detalleprestamos` WRITE;
/*!40000 ALTER TABLE `detalleprestamos` DISABLE KEYS */;
INSERT INTO `detalleprestamos` VALUES (20134,'20177','20273','Entregado',''),(20203,'20177','20525','Prestado',''),(20508,'20882','20937','Entregado',''),(20549,'20154','20937','Entregado',''),(20678,'20510','20683','Entregado','');
/*!40000 ALTER TABLE `detalleprestamos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donantes`
--

DROP TABLE IF EXISTS `donantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `donantes` (
  `idDonante` varchar(20) NOT NULL,
  `nombres` varchar(200) NOT NULL,
  `apellidos` varchar(200) NOT NULL,
  `correo` varchar(200) NOT NULL,
  `foto` varchar(250) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `estado` varchar(200) NOT NULL,
  `dui` varchar(255) NOT NULL,
  PRIMARY KEY (`idDonante`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donantes`
--

LOCK TABLES `donantes` WRITE;
/*!40000 ALTER TABLE `donantes` DISABLE KEYS */;
INSERT INTO `donantes` VALUES ('ES907','GERSON STANLEY','ESCOBAR SERRAN','es20004@ues.edu.sv','/assets/fotos/donantes/don_ES907_9f4694359a5a9df2dacac897a62967ba.jpg','(503)+ 7898-4894','ACTIVO','23242343-2'),('PL460','MARIO ALVERTO','PEREZ LAINES','ecortesperes@gmail.com','/assets/fotos/donantes/don_PL460_86e0530c2d055d2166492862c8fad29c.jpg','(503)+ 9261-21__','ACTIVO','97445495-4');
/*!40000 ALTER TABLE `donantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empleado`
--

DROP TABLE IF EXISTS `empleado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empleado` (
  `idEmpleado` varchar(255) NOT NULL,
  `nombresEmpleado` varchar(255) DEFAULT NULL,
  `apellidosEmpleado` varchar(255) DEFAULT NULL,
  `correoElectronico` varchar(255) DEFAULT NULL,
  `fechaNacimiento` varchar(20) DEFAULT NULL,
  `foto` varchar(500) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `idCargo` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `dui` varchar(20) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  `reputacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idEmpleado`) USING BTREE,
  KEY `fk_empleado_cargo_1` (`idCargo`) USING BTREE,
  CONSTRAINT `fk_empleado_cargo_1` FOREIGN KEY (`idCargo`) REFERENCES `cargo` (`idCargo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleado`
--

LOCK TABLES `empleado` WRITE;
/*!40000 ALTER TABLE `empleado` DISABLE KEYS */;
INSERT INTO `empleado` VALUES ('CC568','ELVIN BESALIEL','CORTEZ CUBIAS','CC20011@ues.edu.sv','2001-03-27','/assets/fotos/empleados/emp_CC568_4408471acd8af93d9284876cfda55def.jpg','Ilobasco, Cabañas','SA149','ACTIVO','15564613-2','GC058',NULL),('CC865','GUSTAVO ALEJANDRO','CUELLAR CORNEJO','cc17077@ues.edu.sv','1998-08-14','/assets/fotos/empleados/emp_CC865_c8191424677957c9c13f702f59ca39aa.jpg','bario el calvario 2º av. sur san esteban Catarina, San Vicente','AD224','ACTIVO','33205451-0','GC058',NULL),('DL980','MANUEL ENRIQUE','DOMíNGUEZ LóPEZ','dl14006@ues.edu.sv','1999-01-16','/assets/fotos/empleados/emp_DL980_8e2c93a7dc17ab24c6ddae944cc28773.jpg','San Vicente, Casa # 4 Pasaje 2','DO401','ACTIVO','23323232-3','GC058',NULL),('GC768','KEVIN ALEXANDER','GARCIA CRUZ','gc20062@ues.edu.sv','2000-01-16','/assets/fotos/empleados/emp_GC768_bda961d3ba6471ac86c3230d3a90b4d0.jpg','Zacatecoluca, calle 54','DO401','ACTIVO','23232322-3','GC058',NULL),('SC090','WALTER ALEXIS','SANCHEZ CERRITOS','SC20044@ues.edu.sv','2001-01-10','/assets/fotos/empleados/emp_SC090_06966d7d260e639fdb71801bbfccdc3d.jpg','San Estaban Catarina, San Vicente','SDI487','ACTIVO','85645665-5','GC058',NULL),('SC273','WALTER ERNESTO','SANCHEZ CERRITOS','ecortescubias@gmail.com','2000-01-11','/assets/fotos/empleados/emp_SC273_5e5d761c171ebfad11dd4fdbdb318125.jpg','San Esteban Catrina','DO401','ACTIVO','12542521-4','GC058',NULL);
/*!40000 ALTER TABLE `empleado` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_empleado` AFTER INSERT ON `empleado` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Empleado', NULL, concat(NEW.idEmpleado,', ',NEW.nombresEmpleado,', ',NEW.apellidosEmpleado,', ',NEW.correoElectronico,', ',NEW.fechaNacimiento,', ',NEW.foto,', ',NEW.direccion,', ',NEW.direccion,', ',NEW.dui)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_empleado` AFTER UPDATE ON `empleado` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Empleado',concat(old.idEmpleado,', ',old.estado), concat(NEW.idEmpleado,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Empleado', concat(old.idEmpleado,', ',old.nombresEmpleado,', ',old.apellidosEmpleado,', ',old.correoElectronico,', ',old.fechaNacimiento,', ',old.foto,', ',old.direccion,', ',old.direccion,', ',old.dui), 	
                
                concat(NEW.bitacora,', ',NEW.nombresEmpleado,', ',NEW.apellidosEmpleado,', ',NEW.correoElectronico,', ',NEW.fechaNacimiento,', ',NEW.foto,', ',NEW.direccion,', ',NEW.direccion,', ',NEW.dui));
        
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `empleado_especialidad`
--

DROP TABLE IF EXISTS `empleado_especialidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empleado_especialidad` (
  `idDetalleEspecialidad` int(11) NOT NULL AUTO_INCREMENT,
  `idEmpleado` varchar(255) NOT NULL,
  `idEspecialidad` varchar(100) NOT NULL,
  PRIMARY KEY (`idDetalleEspecialidad`),
  KEY `fk_empleado_especialidad_especialidad_1` (`idEspecialidad`),
  KEY `fk_empleado_especialidad_empleado_1` (`idEmpleado`),
  CONSTRAINT `fk_empleado_especialidad_empleado_1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_empleado_especialidad_especialidad_1` FOREIGN KEY (`idEspecialidad`) REFERENCES `especialidad` (`idEspecialidad`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleado_especialidad`
--

LOCK TABLES `empleado_especialidad` WRITE;
/*!40000 ALTER TABLE `empleado_especialidad` DISABLE KEYS */;
INSERT INTO `empleado_especialidad` VALUES (65,'GC768','GC002'),(66,'DL980','CO430'),(67,'DL980','VI142'),(68,'DL980','VI590'),(70,'SC273','CL328');
/*!40000 ALTER TABLE `empleado_especialidad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `especialidad`
--

DROP TABLE IF EXISTS `especialidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `especialidad` (
  `idEspecialidad` varchar(50) NOT NULL,
  `nombreEspecialidad` varchar(100) NOT NULL,
  `estado` varchar(10) NOT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idEspecialidad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `especialidad`
--

LOCK TABLES `especialidad` WRITE;
/*!40000 ALTER TABLE `especialidad` DISABLE KEYS */;
INSERT INTO `especialidad` VALUES (' S935',' SAXOFON CLARINETE FLAUTA ','ACTIVO','GC058'),('CL328','CLARINETE','ACTIVO','GC058'),('CO430','CONTRABAJO','ACTIVO','GC058'),('GC002','GUITARRA CLASICA','ACTIVO',''),('GU228','GUITARRA','ACTIVO','GC058'),('PI449','PIANO','ACTIVO','GC058'),('SA842','SAXOFON','ACTIVO',''),('TR565','TROMPETA','ACTIVO','GC058'),('TTBT924','TROMPETA TUBA BARITONO TROMBON','ACTIVO','GC058'),('TYS329','TEORIA Y SOLFEO ','ACTIVO','GC058'),('VI142','VIOLIN','ACTIVO','GC058'),('VI590','VIOLONCELLO','ACTIVO','GC058');
/*!40000 ALTER TABLE `especialidad` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_especialidad` AFTER INSERT ON `especialidad` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Especialidad', NULL, concat(NEW.idEspecialidad,', ',NEW.nombreEspecialidad)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_especialidad` AFTER UPDATE ON `especialidad` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Especialidad',concat(old.idEspecialidad,', ',old.estado), concat(NEW.idEspecialidad,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Especialidad', concat(old.idEspecialidad,', ',old.nombreEspecialidad), 	
                concat(NEW.idEspecialidad,', ',NEW.nombreEspecialidad));
        
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `estudiante`
--

DROP TABLE IF EXISTS `estudiante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estudiante` (
  `idEstudiante` varchar(255) NOT NULL,
  `nombreEstudiante` varchar(255) DEFAULT NULL,
  `apellidoEstudiante` varchar(255) DEFAULT NULL,
  `fechaNacimiento` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `lugarTrabajo` varchar(255) DEFAULT NULL,
  `detallesEnfermedad` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `estadoCivil` varchar(255) DEFAULT NULL,
  `nombrePadre` varchar(255) DEFAULT NULL,
  `nombreMadre` varchar(255) DEFAULT NULL,
  `nombreResponsable` varchar(255) DEFAULT NULL,
  `telefonoResponsable` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `convivenciaFamiliar` varchar(50) DEFAULT NULL,
  `correoEstudiante` varchar(100) DEFAULT NULL,
  `dui` varchar(10) DEFAULT NULL,
  `folio` varchar(10) DEFAULT NULL,
  `libro` varchar(10) DEFAULT NULL,
  `certificado` varchar(10) DEFAULT NULL,
  `hermanos` varchar(10) DEFAULT NULL,
  `tomo` varchar(30) DEFAULT NULL,
  `presentaPartida` varchar(300) DEFAULT NULL,
  `fotoPartida` varchar(300) DEFAULT NULL,
  `fechaMatricula` varchar(30) DEFAULT NULL,
  `bitacora` varchar(20) NOT NULL,
  `reputacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idEstudiante`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estudiante`
--

LOCK TABLES `estudiante` WRITE;
/*!40000 ALTER TABLE `estudiante` DISABLE KEYS */;
INSERT INTO `estudiante` VALUES ('AR541','JOSUE ADONAY','AGUILAR RIVAS','2018-01-11','/assets/fotos/estudiantes/fotos/est_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg','Universidad de el salvador','','San Vicente','Soltero/a','Alejandro Jiménez','Gabriela Ramírez','Gabriela Ramírez','(503)+ 7847-8947','ACTIVO','Solo Madre','','','1','1','1','FALSE','1','TRUE','/assets/fotos/estudiantes/partidas/parN_AR541_29a36968957bb56f77c3d4ef97b0cc87.jpg','2024-01-16','GC058',NULL),('CA132','SHELSY YAMILETH','CONSTANZA ABARCA','2005-01-16','/assets/fotos/estudiantes/fotos/est_CA132_60b5df2b3d0cc37e93e7721d8333c31e.jpg','Universidad de el salvador ','','Santa Clara, pepeto','Casado/a','Diego García','Isabella González','Isabella González','(503)+ 3243-____','ACTIVO','Solo Madre','CC20011@ues.edu.sv','74894894-8','','','','FALSE','','FALSE',NULL,'2024-01-16','GC058',NULL),('CA680','KAREN ARACELI','CHOPIN ALVARADO','2003-01-10','/assets/fotos/estudiantes/fotos/est_CA680_498ebccbee69ac50f180c7b0496d57be.jpg','Universidad de el salvador','','Santa Clara, nacazpilo','Soltero/a','Diego García','Isabella González','Diego García','(503)+ 2323-2323','ACTIVO','Ambos Padres','CC20011@ues.edu.sv','34213423-4','','','','FALSE','','FALSE',NULL,'2024-01-16','GC058',NULL),('CE882','RENAN GILBERTO','CARRANZA ESTUPINIAN','1999-01-03','/assets/fotos/estudiantes/fotos/est_CE882_83bad5a61d48f4c3e40df9e4b441ddcd.jpg','Universidad de el salvador','','San Vicente','Soltero/a','Juan Rodríguez','Carolina López','Carolina López','(503)+ 2342-2342','ACTIVO','Ambos Padres','cc20011@ues.edu.sv','16556152-6','','','','FALSE','','FALSE',NULL,'2024-01-16','GC058',NULL),('ES350','GERSON STANLEY','ESCOBAR SERRANO','2018-01-10','/assets/fotos/estudiantes/fotos/est_ES350_459d88272d6398f1c165d4a22748035a.jpg','Universidad de el salvador ','','San Vicente','Soltero/a','Andrés Martínez','Gabriela Ramírez','Gabriela Ramírez','(503)+ 3234-3432','ACTIVO','Familiares','','','2','2','2','FALSE','2','TRUE','/assets/fotos/estudiantes/partidas/parN_ES350_459d88272d6398f1c165d4a22748035a.jpg','2024-01-16','GC058',NULL),('MD177','NELLYS ELENA','MARTINEZ DURáN','1999-01-04','/assets/fotos/estudiantes/fotos/est_MD177_9b6320effc72e8b8406b5e963f5f63eb.jpg','Universidad de el salvador ','','Ilobasco, Cabañas','Soltero/a','Diego García','Gabriela Ramírez','Gabriela Ramírez','(503)+ 2234-2342','ACTIVO','Ambos Padres','CC20011@ues.edu.sv','49848948-9','','','','TRUE','','FALSE',NULL,'2024-01-16','GC058',NULL),('SC877','KARLA VANESSA','SANCHEZ CERRITOS','2000-01-02','/assets/fotos/estudiantes/fotos/est_SC877_8fb90a04e68be294bb66d9350a5682ac.jpg','Canton Amatitan Abajo','No','San Esteban','Soltero/a','Walter Ernesto','Adalicia Carmen','Mauricio Ernesto','(503)+ 7458-9865','ACTIVO','Ambos Padres','karlavanessa@gmail.com','12222214-5','','','','TRUE','','FALSE',NULL,'2024-01-18','WP917',NULL),('SD868','JORGE DANIEL','SANCHEZ DIAZ','2001-01-03','/assets/fotos/estudiantes/fotos/est_SD868_4bf50fbc32f3770f25651f24538ff434.jpg','Universidad de el salvador ','','San Vicente, Bajada de san vicente','Soltero/a','Andrés Martínez','Isabella González','Isabella González','(503)+ 2342-4234','ACTIVO','Ambos Padres','cc20011@ues.edu.sv','78489489-4','','','','FALSE','','FALSE',NULL,'2024-01-16','GC058',NULL);
/*!40000 ALTER TABLE `estudiante` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_estudiante` AFTER INSERT ON `estudiante` FOR EACH ROW BEGIN
    
     IF NEW.dui IS NOT NULL AND NEW.dui != 0 THEN
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Inserción de mayor ', 'Estudiante', NULL, CONCAT(NEW.idEstudiante , ', ', NEW.nombreEstudiante, ' ', NEW.apellidoEstudiante, ' ', NEW.fechaNacimiento, ' ', NEW.estadoCivil, ' ', NEW.correoEstudiante, ' ', NEW.dui, ' ', NEW.direccion, ' ', NEW.foto));
    ELSE
       
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Inserción de menor', 'Estudiante', NULL, CONCAT(NEW.idEstudiante , ', ', NEW.nombreEstudiante, ' ', NEW.apellidoEstudiante, ' ', NEW.fechaNacimiento, ' ', NEW.estadoCivil, ' ', NEW.direccion, ' ', NEW.foto, ' ', NEW.nombrePadre, ' ', NEW.nombreMadre	, ' ', NEW.convivenciaFamiliar, ' ', NEW.nombreResponsable, ' ', NEW.telefonoResponsable));
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_estudiante` AFTER UPDATE ON `estudiante` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo dui no es nulo
   IF TIMESTAMPDIFF(YEAR, NEW.fechaNacimiento, CURDATE()) > 18 AND (NEW.estado IS NULL OR NEW.estado =- '') THEN
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Edición mayor estudiante', 'Estudiante',  CONCAT(old.idEstudiante , ', ', old.nombreEstudiante, ' ', old.apellidoEstudiante, ' ', old.fechaNacimiento, ' ', old.estadoCivil, ' ', old.correoEstudiante, ' ', old.dui, ' ', old.direccion, ' ', old.foto), CONCAT(NEW.idEstudiante , ', ', NEW.nombreEstudiante, ' ', NEW.apellidoEstudiante, ' ', NEW.fechaNacimiento, ' ', NEW.estadoCivil, ' ', NEW.correoEstudiante, ' ', NEW.dui, ' ', NEW.direccion, ' ', NEW.foto));
    
    -- Condición 2: Verifica si el campo estado ha cambiado
    ELSEIF NEW.estado != OLD.estado THEN
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
        VALUES (NEW.bitacora, 'Edición de estado', 'Estudiante', CONCAT(OLD.idEstudiante, ', ', OLD.estado), CONCAT(NEW.idEstudiante, ', ', NEW.estado));
    
    -- Condición por defecto: Si ninguna de las condiciones anteriores se cumple
    ELSE
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Edición menor estudiante', 'Estudiante',  CONCAT(old.idEstudiante , ', ', old.nombreEstudiante, ' ', old.apellidoEstudiante, ' ', old.fechaNacimiento, ' ', old.estadoCivil, ' ', old.direccion, ' ', old.foto, ' ', old.nombrePadre, ' ', old.nombreMadre, ' ', old.convivenciaFamiliar, ' ', old.nombreResponsable, ' ', old.telefonoResponsable), CONCAT(NEW.idEstudiante , ', ', NEW.nombreEstudiante, ' ', NEW.apellidoEstudiante, ' ', NEW.fechaNacimiento, ' ', NEW.estadoCivil, ' ', NEW.direccion, ' ', NEW.foto, ' ', NEW.nombrePadre, ' ', NEW.nombreMadre, ' ', NEW.convivenciaFamiliar, ' ', NEW.nombreResponsable, ' ', NEW.telefonoResponsable));
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `horarios`
--

DROP TABLE IF EXISTS `horarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `horarios` (
  `idHorario` int(11) NOT NULL AUTO_INCREMENT,
  `dia` varchar(255) DEFAULT NULL,
  `horaInicio` varchar(255) DEFAULT NULL,
  `horaFin` varchar(255) DEFAULT NULL,
  `idAsisgnatura` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `idAula` varchar(255) DEFAULT NULL,
  `idEmpleado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idHorario`) USING BTREE,
  KEY `fk_horarios_asignatura_1` (`idAsisgnatura`) USING BTREE,
  KEY `fk_horarios_empleado_1` (`idEmpleado`),
  KEY `fk_horarios_aula_1` (`idAula`),
  CONSTRAINT `fk_horarios_asignatura_1` FOREIGN KEY (`idAsisgnatura`) REFERENCES `asignatura` (`idAsignatura`),
  CONSTRAINT `fk_horarios_aula_1` FOREIGN KEY (`idAula`) REFERENCES `aula` (`idAula`),
  CONSTRAINT `fk_horarios_empleado_1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `horarios`
--

LOCK TABLES `horarios` WRITE;
/*!40000 ALTER TABLE `horarios` DISABLE KEYS */;
INSERT INTO `horarios` VALUES (4,'LUNES','13:00','15:00','VI103','ACTIVO','VYV541','DL980','GC058'),(8,'MIERCOLES','13:00','15:00','VI103','ACTIVO','CYC515','GC768','GC058');
/*!40000 ALTER TABLE `horarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_horarios` AFTER INSERT ON `horarios` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Horarios', NULL, concat(NEW.idHorario ,', ',NEW.dia,', ',NEW.horaInicio ,', ',NEW.horaFin,', ',NEW.idAsisgnatura  ,', ',NEW.idAula ,', ',NEW.idEmpleado  )) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `instrumento`
--

DROP TABLE IF EXISTS `instrumento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `instrumento` (
  `idInstrumento` varchar(255) NOT NULL,
  `nombreInstruemento` varchar(255) DEFAULT NULL,
  `fotoIsntrumento` varchar(1000) DEFAULT NULL,
  `idCategoria` varchar(255) DEFAULT NULL,
  `idMarca` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idInstrumento`) USING BTREE,
  KEY `fk_instrumento_categoria_1` (`idCategoria`) USING BTREE,
  KEY `fk_instrumento_marca_1` (`idMarca`) USING BTREE,
  CONSTRAINT `fk_instrumento_categoria_1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`),
  CONSTRAINT `fk_instrumento_marca_1` FOREIGN KEY (`idMarca`) REFERENCES `marca` (`idMarca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instrumento`
--

LOCK TABLES `instrumento` WRITE;
/*!40000 ALTER TABLE `instrumento` DISABLE KEYS */;
INSERT INTO `instrumento` VALUES ('CL653','CLARINETE','/assets/fotos/instrumentos/inc_CL653_08d4d45d64348a15f62332a16e9549f8.jpg','VM846','S&S208','ACTIVO','GC058'),('FL484','FLAUTA','/assets/fotos/instrumentos/inc_FL484_523a39227ea8c8a055bcf947280e3455.jpg','VM846','SA053','ACTIVO','GC058'),('GU416','GUITARRA','/assets/fotos/instrumentos/inc_GU416_89e3bc4caea2e5c4f86e8defb2b52cb8.jpg','EL673','MA658','ACTIVO','GC058'),('GU552','GUITARRA','/assets/fotos/instrumentos/inc_GU552_b8220e74d3c119bc17bec3d671bc201d.jpg','C751','CA530','ACTIVO','GC058'),('PI042','PIANO','/assets/fotos/instrumentos/inc_PI042_beeb35a340011245cf2f1cd1276a6dd6.jpg','TE819','RO116','ACTIVO','GC058'),('PI133','PIANO','/assets/fotos/instrumentos/inc_PI133_45d9ef64fe395a6cc373c14b5ac1a0d0.jpg','TE819','P(RS860','ACTIVO','GC058'),('TR331','TROMPETA','/assets/fotos/instrumentos/inc_TR331_c2ee182d9be171e867aa465ee03d2a7a.jpg','VM016','RO771','ACTIVO','GC058'),('VI111','VIOLIN','/assets/fotos/instrumentos/inc_VI111_1f9d0ca12637e478e54fec65f0bce9cb.jpg','C751','CA530','ACTIVO','GC058');
/*!40000 ALTER TABLE `instrumento` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_instrumento` AFTER INSERT ON `instrumento` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Instrumento', NULL, concat(NEW.idInstrumento,', ',NEW.nombreInstruemento,', ',NEW.fotoIsntrumento,', ',NEW.idCategoria,', ',NEW.idMarca)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_instrumento` AFTER UPDATE ON `instrumento` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Instrumento',concat(old.idInstrumento,', ',old.estado), concat(NEW.idInstrumento,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Instrumento', concat(old.idInstrumento,', ',old.nombreInstruemento,', ',old.fotoIsntrumento,', ',old.idCategoria,', \r\n                                                 ',old.idMarca), 	
                concat(NEW.idInstrumento,', ',NEW.nombreInstruemento,', ',NEW.fotoIsntrumento,', ',NEW.idCategoria,', ',NEW.idMarca));
        
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `inventario`
--

DROP TABLE IF EXISTS `inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventario` (
  `idInventario` varchar(255) NOT NULL,
  `idAdquisicion` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `idInstrumento` varchar(255) NOT NULL,
  `adquisicionUs` varchar(255) NOT NULL,
  `estadoDelBien` varchar(255) NOT NULL,
  `detalle` varchar(255) NOT NULL,
  `idUsuario` varchar(30) NOT NULL,
  PRIMARY KEY (`idInventario`) USING BTREE,
  KEY `fk_inventario_adquisicion_1` (`idAdquisicion`) USING BTREE,
  KEY `idInstrumento` (`idInstrumento`),
  CONSTRAINT `fk_inventario_adquisicion_1` FOREIGN KEY (`idAdquisicion`) REFERENCES `adquisicion` (`idAdquisicio`),
  CONSTRAINT `fk_inventario_instrumento_1` FOREIGN KEY (`idInstrumento`) REFERENCES `instrumento` (`idInstrumento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario`
--

LOCK TABLES `inventario` WRITE;
/*!40000 ALTER TABLE `inventario` DISABLE KEYS */;
INSERT INTO `inventario` VALUES ('20154','20577','MANTENIMIENTO','CL653','1500','Buen estado','presenta estuche',''),('20177','20563','ACTIVO','GU552','100','buen estado','Electronica',''),('20510','20563','MANTENIMIENTO','GU552','33','excelente','pequeña',''),('20882','20563','MANTENIMIENTO','GU552','50','excelente','Color roja ','');
/*!40000 ALTER TABLE `inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mantenimiento`
--

DROP TABLE IF EXISTS `mantenimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mantenimiento` (
  `idMantenimiento` varchar(255) NOT NULL,
  `idInventario` varchar(255) DEFAULT NULL,
  `fechaMantenimiento` date DEFAULT NULL,
  `detalleMantenimiento` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `idUsuario` varchar(30) NOT NULL,
  PRIMARY KEY (`idMantenimiento`) USING BTREE,
  KEY `fk_mantenimiento_inventario_1` (`idInventario`) USING BTREE,
  CONSTRAINT `fk_mantenimiento_inventario_1` FOREIGN KEY (`idInventario`) REFERENCES `inventario` (`idInventario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mantenimiento`
--

LOCK TABLES `mantenimiento` WRITE;
/*!40000 ALTER TABLE `mantenimiento` DISABLE KEYS */;
INSERT INTO `mantenimiento` VALUES ('20744','20154','2024-01-15','se le cambio la 3ª llave ',NULL,'');
/*!40000 ALTER TABLE `mantenimiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marca`
--

DROP TABLE IF EXISTS `marca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marca` (
  `idMarca` varchar(255) NOT NULL,
  `nombreMarca` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idMarca`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marca`
--

LOCK TABLES `marca` WRITE;
/*!40000 ALTER TABLE `marca` DISABLE KEYS */;
INSERT INTO `marca` VALUES ('CA530','CASIO','ACTIVO','GC058'),('FE581','FENDER','ACTIVO','GC058'),('GI863','GIBSON','ACTIVO','GC058'),('MA658','MARTIN','ACTIVO','GC058'),('P(RS860','PRS (PAUL REED SMITH)','ACTIVO','GC058'),('RO116','ROLAND','ACTIVO','GC058'),('RO771','RODE','ACTIVO','GC058'),('S&S208','STEINWAY & SONS','ACTIVO','GC058'),('SA053','SABIAN','ACTIVO','GC058'),('TA738','TAYLOR','ACTIVO','GC058'),('TE053','TC ELECTRONIC','ACTIVO','GC058'),('YA832','YAMAHA','ACTIVO','GC058');
/*!40000 ALTER TABLE `marca` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_marca` AFTER INSERT ON `marca` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Marca', NULL, concat(NEW.idMarca,', ',NEW.nombreMarca)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_marca` AFTER UPDATE ON `marca` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición de estado', 'Marca',concat(old.idMarca,', ',old.estado), concat(NEW.idMarca,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Marca', concat(old.idMarca,', ',old.nombreMarca), 	
                concat(NEW.idMarca,', ',NEW.nombreMarca));
        
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `mensualidad`
--

DROP TABLE IF EXISTS `mensualidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mensualidad` (
  `idMensualidad` int(11) NOT NULL AUTO_INCREMENT,
  `numeroPago` int(11) NOT NULL,
  `fechaCancelacion` date DEFAULT NULL,
  `mesMensualidad` varchar(255) DEFAULT NULL,
  `cuota` varchar(11) DEFAULT NULL,
  `tipoPago` varchar(30) NOT NULL,
  `idEstudiante` varchar(255) DEFAULT NULL,
  `bitacora` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idMensualidad`) USING BTREE,
  KEY `fk_mensualidad_estudiante_1` (`idEstudiante`) USING BTREE,
  KEY `fk_mensualidad_usuario_1` (`bitacora`) USING BTREE,
  CONSTRAINT `fk_mensualidad_estudiante_1` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiante` (`idEstudiante`),
  CONSTRAINT `fk_mensualidad_usuario_1` FOREIGN KEY (`bitacora`) REFERENCES `usuario` (`idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensualidad`
--

LOCK TABLES `mensualidad` WRITE;
/*!40000 ALTER TABLE `mensualidad` DISABLE KEYS */;
INSERT INTO `mensualidad` VALUES (37,1,NULL,'2024-01-16','10','MATRICULA','CE882','GC058','PENDIENTE'),(38,2,NULL,'2024-01-16','10','MATRICULA','SD868','GC058','PENDIENTE'),(39,3,NULL,'2024-01-16','10','MATRICULA','AR541','GC058','PENDIENTE'),(40,4,NULL,'2024-01-16','10','MATRICULA','MD177','GC058','PENDIENTE'),(41,5,NULL,'2024-01-16','10','MATRICULA','ES350','GC058','PENDIENTE'),(42,6,NULL,'2024-01-16','10','MATRICULA','CA680','GC058','PENDIENTE'),(43,7,'2024-01-18','2024-01-16','10','MATRICULA','CA132','GC058','CANCELADA'),(44,8,NULL,'2024-02-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(45,9,NULL,'2024-03-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(46,10,NULL,'2024-04-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(47,11,NULL,'2024-05-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(48,12,NULL,'2024-06-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(49,13,NULL,'2024-07-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(50,14,NULL,'2024-08-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(51,15,NULL,'2024-09-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(52,16,NULL,'2024-10-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(53,17,NULL,'2024-11-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(54,18,NULL,'2024-12-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(55,19,NULL,'2025-01-01',NULL,'CUOTA','CA132','GC058','PENDIENTE'),(56,20,'2024-01-18','2024-01-18','10','MATRICULA','SC877','WP917','CANCELADA'),(57,21,'2024-01-18','2024-02-01','5','CUOTA','SC877','WP917','CANCELADA'),(58,22,'2024-01-18','2024-03-01','5','CUOTA','SC877','WP917','CANCELADA'),(59,23,NULL,'2024-04-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(60,24,NULL,'2024-05-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(61,25,NULL,'2024-06-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(62,26,NULL,'2024-07-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(63,27,NULL,'2024-08-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(64,28,NULL,'2024-09-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(65,29,NULL,'2024-10-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(66,30,NULL,'2024-11-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(67,31,NULL,'2024-12-01',NULL,'CUOTA','SC877','WP917','PENDIENTE'),(68,32,NULL,'2025-01-01',NULL,'CUOTA','SC877','WP917','PENDIENTE');
/*!40000 ALTER TABLE `mensualidad` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_mensualidad` AFTER UPDATE ON `mensualidad` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.tipoPago = 'MATRICULA' THEN
            INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
            VALUES (NEW.bitacora, 'Pago me matricula', 'Mensualidad',NULL,CONCAT(NEW.idMensualidad, ', ', NEW.numeroPago, ', ', NEW.fechaCancelacion, ', ', NEW.mesMensualidad, ', ', NEW.cuota, ', ', NEW.tipoPago, ', ', NEW.idEstudiante, ', ', NEW.estado));
 
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
        
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
            VALUES (NEW.bitacora, 'Pago couta', 'Mensualidad',NULL,CONCAT(NEW.idMensualidad, ', ', NEW.numeroPago, ', ', NEW.fechaCancelacion, ', ', NEW.mesMensualidad, ', ', NEW.cuota, ', ', NEW.tipoPago, ', ', NEW.idEstudiante, ', ', NEW.estado));
        
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `prestamoinstrumento`
--

DROP TABLE IF EXISTS `prestamoinstrumento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prestamoinstrumento` (
  `idPrestamo` varchar(255) NOT NULL,
  `fechaPrestamo` date DEFAULT NULL,
  `horaEntrega` time DEFAULT NULL,
  `fechadevolucion` date NOT NULL,
  `horaDevolucion` time DEFAULT NULL,
  `idEstudiante` varchar(255) DEFAULT NULL,
  `idEmpleado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idPrestamo`) USING BTREE,
  KEY `fk_prestamoInstrumento_empleado_1` (`idEmpleado`) USING BTREE,
  KEY `fk_prestamoInstrumento_estudiante_1` (`idEstudiante`) USING BTREE,
  KEY `fk_prestamoInstrumento_usuario_1` (`bitacora`) USING BTREE,
  CONSTRAINT `fk_prestamoInstrumento_empleado_1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`),
  CONSTRAINT `fk_prestamoInstrumento_estudiante_1` FOREIGN KEY (`idEstudiante`) REFERENCES `estudiante` (`idEstudiante`),
  CONSTRAINT `fk_prestamoInstrumento_usuario_1` FOREIGN KEY (`bitacora`) REFERENCES `usuario` (`idUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prestamoinstrumento`
--

LOCK TABLES `prestamoinstrumento` WRITE;
/*!40000 ALTER TABLE `prestamoinstrumento` DISABLE KEYS */;
INSERT INTO `prestamoinstrumento` VALUES ('20273','2024-01-16','21:55:42','2024-01-18','13:32:27','CA680',NULL,'GC058','Entregado'),('20525','2024-01-18','13:33:31','0000-00-00',NULL,'CA680',NULL,'WP917','Prestado'),('20683','2024-01-16','21:55:53','2024-01-18','13:32:37','MD177',NULL,'GC058','Entregado'),('20937','2024-01-18','13:31:47','2024-01-18','13:32:47','ES350',NULL,'WP917','Entregado');
/*!40000 ALTER TABLE `prestamoinstrumento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol` (
  `idRol` varchar(255) NOT NULL,
  `NombreRol` varchar(255) DEFAULT NULL,
  `Nivel` int(11) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idRol`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES ('AD799','ADMINISTRADOR',1,'ACTIVO',''),('S782','SECRETARIA GENAERAL',2,'ACTIVO',''),('SDPI960','SECRETARIA DE PRESTAMOS INSTRUMENTOS',3,'ACTIVO','');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_rol` AFTER INSERT ON `rol` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Rol', NULL, concat(NEW.idRol,', ',NEW.NombreRol,', ',NEW.Nivel)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_rol` AFTER UPDATE ON `rol` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
            INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
            VALUES (NEW.bitacora, 'Edición de estado', 'Rol', NULL,NULL,CONCAT(OLD.idRol, ', ', OLD.estado), CONCAT(NEW.idRol, ', ',NEW.estado));
 
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
        
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo, valor_anterior_estado, valor_nuevo_estado)
        VALUES (NEW.bitacora, 'Edición', 'Rol', concat(old.idRol,', ',old.NombreRol,', ',old.Nivel),concat(NEW.idRol,', ',NEW.NombreRol,', ',NEW.Nivel),   NULL,NULL);
        
     END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `telefonos`
--

DROP TABLE IF EXISTS `telefonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `telefonos` (
  `idTelefono` int(11) NOT NULL AUTO_INCREMENT,
  `idEmpleado` varchar(255) DEFAULT NULL,
  `idEstudiantes` varchar(255) DEFAULT NULL,
  `numero` varchar(255) DEFAULT NULL,
  `bitacora` varchar(255) NOT NULL,
  PRIMARY KEY (`idTelefono`) USING BTREE,
  KEY `fk_telefonos_empleado_1` (`idEmpleado`) USING BTREE,
  KEY `fk_telefonos_estudiante_1` (`idEstudiantes`) USING BTREE,
  CONSTRAINT `fk_telefonos_empleado_1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_telefonos_estudiante_1` FOREIGN KEY (`idEstudiantes`) REFERENCES `estudiante` (`idEstudiante`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telefonos`
--

LOCK TABLES `telefonos` WRITE;
/*!40000 ALTER TABLE `telefonos` DISABLE KEYS */;
INSERT INTO `telefonos` VALUES (103,'CC865',NULL,'(503)+ 4444-2312','GC058'),(104,'CC568',NULL,'(503)+ 4484-6846','GC058'),(105,'CC568',NULL,'(503)+ 2145-5544','GC058');
/*!40000 ALTER TABLE `telefonos` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_empleado_telefonos` AFTER INSERT ON `telefonos` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo idEmpleado ha cambiado
    IF NEW.idEmpleado IS NOT NULL  THEN
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Inserción de empleado', 'Telefonos', NULL, CONCAT(NEW.idTelefono, ', ', NEW.idEmpleado, ', ', NEW.numero));
    ELSE
        -- Condición 2: Verifica si el campo idEstudiantes ha cambiado
        INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
        VALUES (NEW.bitacora, 'Inserción de estudiante', 'Telefonos', NULL, CONCAT(NEW.idTelefono, ', ', NEW.idEstudiantes, ', ', NEW.numero));
   END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_empleado_telefonos` AFTER UPDATE ON `telefonos` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.idEstudiantes IS NULL OR NEW.idEstudiantes = ''THEN
      INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición telefono empleado', 'telefono', concat(old.idTelefono  ,', ',old.idEmpleado  ,', ',old.numero ), 	
               concat(NEW.idTelefono  ,', ',NEW.idEmpleado   ,', ',NEW.numero ));
        
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición telefono estudiante', 'telefono', concat(old.idTelefono  ,', ',old.idEstudiantes  ,', ',old.numero ), 	
               concat(NEW.idTelefono  ,', ',NEW.idEstudiantes   ,', ',NEW.numero ));
        
  END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `idUsuario` varchar(255) NOT NULL,
  `idEmpleado` varchar(255) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL,
  `idRol` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `usuario` varchar(255) DEFAULT NULL,
  `correo` varchar(255) DEFAULT NULL,
  `Token` text DEFAULT NULL,
  `verificado` varchar(255) DEFAULT NULL,
  `bitacora` varchar(30) NOT NULL,
  PRIMARY KEY (`idUsuario`) USING BTREE,
  KEY `fk_usuario_empleado_1` (`idEmpleado`) USING BTREE,
  KEY `fk_usuario_rol_1` (`idRol`) USING BTREE,
  CONSTRAINT `fk_usuario_empleado_1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`),
  CONSTRAINT `fk_usuario_rol_1` FOREIGN KEY (`idRol`) REFERENCES `rol` (`idRol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES ('EC039','CC568','U5dokfDgBOCsMBhiMdG9tw==','S782','ACTIVO','ELVIN CORTEZ','CC20011@ues.edu.sv','f47aea8bdcbd1179a1f3d91e6afeeb259488f2d1','1','GC058'),('GC058','CC865','U5dokfDgBOCsMBhiMdG9tw==','AD799','ACTIVO','GUSTAVO CUELLAR','cc17077@ues.edu.sv','28cc2209b234d9183848f1c6a8ff13e0311057b9','1',''),('WP917','SC273','ApWlMcLnTeHJGlqrmelYQQ==','AD799','ACTIVO','WALTER PALACIOS','ecortescubias@gmail.com','794bb3681babb52a3960b4b4802cb2941ec86aa5','1','GC058'),('WS629','SC090','U5dokfDgBOCsMBhiMdG9tw==','SDPI960','ACTIVO','WALTER SANCHEZ','SC20044@ues.edu.sv','b6e2efd8ffb991dd3ea069b7b9286d5e31f97b36','1','GC058');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_insert_usuario` AFTER INSERT ON `usuario` FOR EACH ROW INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
VALUES (NEW.bitacora, 'Inserción', 'Usuario', NULL, concat(NEW.idUsuario,', ',NEW.idEmpleado,', ',NEW.idRol,', ',NEW.usuario,', ',NEW.correo)) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`sistema1`@`localhost`*/ /*!50003 TRIGGER `after_update_usuario` AFTER UPDATE ON `usuario` FOR EACH ROW BEGIN
    -- Condición 1: Verifica si el campo NombreRol ha cambiado
     IF NEW.estado != OLD.estado THEN
       INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior_estado, valor_nuevo_estado)
		VALUES (NEW.bitacora, 'Edición estado', 'Usuario',concat(old.idUsuario,', ',old.estado), concat(NEW.idUsuario,', ',NEW.estado));
    ELSE
        -- Condición 2: Verifica si el campo estado ha cambiado
       
          INSERT INTO bitacora (usuario_id, accion, tabla_afectada, valor_anterior, valor_nuevo)
		VALUES (NEW.bitacora, 'Edición', 'Usuario', concat(old.idUsuario,', ',old.idEmpleado,', ',old.idRol,', ',old.usuario,', ',old.correo), 	
                concat(NEW.idUsuario,', ',NEW.idEmpleado,', ',NEW.idRol,', ',NEW.usuario,', ',NEW.correo));
        
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-01-18 13:36:11
