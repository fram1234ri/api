
-- Crea la base de datos
CREATE DATABASE `appJapon`;
USE `appJapon`;

-- --------------------------------------------------------
-- Tabla: categorias
-- --------------------------------------------------------
CREATE TABLE `categorias` (
  `idCategoria` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idCategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categorias` (`idCategoria`, `nombre`) VALUES
(1, 'Ventas'),
(2, 'test');

-- --------------------------------------------------------
-- Tabla: productos (con columna imagen)
-- --------------------------------------------------------
CREATE TABLE `productos` (
  `idProductos` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `idCategoria` int(11) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL, -- ✅ nueva columna para ruta de imagen
  PRIMARY KEY (`idProductos`),
  KEY `FK_IDCAT` (`idCategoria`),
  CONSTRAINT `FK_IDCAT` FOREIGN KEY (`idCategoria`) REFERENCES `categorias` (`idCategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `productos` (`idProductos`, `nombre`, `descripcion`, `precio`, `idCategoria`, `imagen`) VALUES
(1, 'Mouse', 'gamer', '20.00', 1, NULL);

-- --------------------------------------------------------
-- Tabla: tblRol
-- --------------------------------------------------------
CREATE TABLE `tblRol` (
  `idRol` int(11) NOT NULL AUTO_INCREMENT,
  `descripcionRol` varchar(100) DEFAULT NULL,
  `estadoRol` char(1) DEFAULT NULL,
  PRIMARY KEY (`idRol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblRol` (`idRol`, `descripcionRol`, `estadoRol`) VALUES
(1, 'Administrador', 'A'),
(2, 'Estudiante', 'A'),
(3, 'Cliente', 'A'),
(4, 'Ventas', 'A'),
(5, 'test', 'a');

-- --------------------------------------------------------
-- Tabla: tblUsuario
-- --------------------------------------------------------
CREATE TABLE `tblUsuario` (
  `idUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `cedulaUsuario` varchar(15) DEFAULT NULL,
  `nombresUsuario` varchar(100) DEFAULT NULL,
  `apellidosUsuarios` varchar(100) DEFAULT NULL,
  `correoUsuario` varchar(100) DEFAULT NULL,
  `nomloginUsuario` varchar(100) DEFAULT NULL,
  `contraseniaUsario` varchar(100) DEFAULT NULL,
  `idRol` int(11) DEFAULT NULL,
  PRIMARY KEY (`idUsuario`),
  KEY `FK_IDROL` (`idRol`),
  CONSTRAINT `FK_IDROL` FOREIGN KEY (`idRol`) REFERENCES `tblRol` (`idRol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblUsuario` (`idUsuario`, `cedulaUsuario`, `nombresUsuario`, `apellidosUsuarios`, `correoUsuario`, `nomloginUsuario`, `contraseniaUsario`, `idRol`) VALUES
(1, '1750982405', 'David Efrain', 'Navarrete Morales', 'davidnava1998efrain@outlook.com', 'dnavarrete', '123abc', 1),
(2, '1710962836', 'Juan', 'Perez', 'prez@itsj.com', 'jperez', '123456', 1);

COMMIT;
