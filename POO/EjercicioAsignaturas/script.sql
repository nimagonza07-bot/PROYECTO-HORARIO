CREATE TABLE IF NOT EXISTS `asignaturas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `abreviatura` VARCHAR(10) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `color_hex` VARCHAR(7) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `abreviatura` (`abreviatura`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;