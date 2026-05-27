-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.17.0.7270
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para coop_sistema
CREATE DATABASE IF NOT EXISTS `coop_sistema` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `coop_sistema`;

-- Volcando estructura para tabla coop_sistema.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `activo` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla coop_sistema.roles: ~3 rows (aproximadamente)
INSERT INTO `roles` (`id`, `nombre`, `descripcion`, `activo`) VALUES
	(1, 'Admin', 'Administrador con acceso total al sistema', 1),
	(2, 'Operador', 'Puede gestionar usuarios pero con restricciones', 1),
	(3, 'Vewer', 'Solo puede visualizar información', 1);

-- Volcando estructura para tabla coop_sistema.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `fecha_nac` date DEFAULT NULL,
  `rol_id` int(11) NOT NULL DEFAULT 0,
  `domicilio` varchar(255) DEFAULT NULL,
  `cod_postal` varchar(10) DEFAULT NULL,
  `observacion` text DEFAULT NULL,
  `activo` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `dni` (`dni`),
  KEY `FK_usuarios_roles` (`rol_id`),
  CONSTRAINT `FK_usuarios_roles` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla coop_sistema.usuarios: ~5 rows (aproximadamente)
INSERT INTO `usuarios` (`ID`, `nombre`, `email`, `password_hash`, `dni`, `fecha_nac`, `rol_id`, `domicilio`, `cod_postal`, `observacion`, `activo`, `fecha_alta`) VALUES
	(1, 'Administrador', 'admin@pp2.com', '$2b$10$SZLy48iySwbU6B7FSXIraOcfhbKlyy3ztdRlNs5NJpJany2dg.LGO', '11111111', NULL, 1, NULL, NULL, NULL, 1, '2026-05-21 22:20:35'),
	(3, 'Maxi', 'aguileraad@gsd.com', '$2y$10$lytM7X2C/JZBUacbvQPBqeoLslxZUQNenOArx6n4rGGp4YnwujohG', '55555555', '2026-05-23', 1, 'osdfiofjsf 465', '1714', '', 1, '2026-05-21 22:37:05'),
	(4, 'Juan', 'juanpereza@gmail.com', '$2y$10$i1G8lRe3JhXH5YsK8pWlpuwr6WBAuShOCOVUcLklNi.p/g1eP9ByW', '12345678', '0000-00-00', 2, 'osdfiofjsf 465', '1714', '', 1, '2026-05-23 19:45:28'),
	(5, 'Marta', 'martapereza@gmail.com', '$2y$10$h.junPpP1lEWFKpCXjxWVOv4BT25k69upqyEGWglmRVncU4n1E9Q6', '11223344', '1982-04-12', 2, 'osdfiofjsf 465', '1714', '', 1, '2026-05-23 19:48:15'),
	(6, 'Jose', 'josepablo@gmail.com', '$2y$10$wBqjsHAr0FWvXKZCot7HHeK1TmWCfUtwGupXieM4MGPKeDPLVAvfS', '11224455', '1982-04-12', 2, 'osdfiofjsf 465', '1714', '', 1, '2026-05-23 20:17:24');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
