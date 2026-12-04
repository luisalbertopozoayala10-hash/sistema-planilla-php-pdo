-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para examen
CREATE DATABASE IF NOT EXISTS `examen` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `examen`;

-- Volcando estructura para tabla examen.planilla
CREATE TABLE IF NOT EXISTS `planilla` (
  `id_planilla` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `cargo` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `dias_trabajados` int NOT NULL,
  PRIMARY KEY (`id_planilla`),
  KEY `fk_planilla_usuario` (`id_usuario`),
  CONSTRAINT `fk_planilla_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla examen.planilla: ~5 rows (aproximadamente)
INSERT INTO `planilla` (`id_planilla`, `id_usuario`, `cargo`, `dias_trabajados`) VALUES
	(1, 1, 'Administrador', 30),
	(2, 2, 'Jefe', 28),
	(3, 3, 'Oficinista', 30),
	(4, 4, 'Servicio', 25),
	(6, 6, 'Servicio', 20);

-- Volcando estructura para tabla examen.usuario
CREATE TABLE IF NOT EXISTS `usuario` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `usuario_login` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tipo` int NOT NULL DEFAULT '2' COMMENT '1 = Administrador, 2 = Trabajador',
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `usuario_login` (`usuario_login`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla examen.usuario: ~5 rows (aproximadamente)
INSERT INTO `usuario` (`id_usuario`, `nombre_completo`, `usuario_login`, `password`, `tipo`) VALUES
	(1, 'Carlos Mendoza Quispe', 'cmendoza', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
	(2, 'Ana Lucía Torres Ríos', 'atorres', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
	(3, 'Jorge Luis Paredes Huamán', 'jparedes', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
	(4, 'María Elena Rojas Castro', 'mrojas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
	(6, 'Juan Carlos Quispe', 'juancarlos45', '$2y$10$WVqg/Az.B2a4j32.HeS2G.5aMpxguZs7KcRSKffSJYmets0oU4Aaa', 2);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
