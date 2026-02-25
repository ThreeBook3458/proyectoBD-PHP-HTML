-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 15-11-2023 a las 17:34:28
-- Versión del servidor: 8.0.17
-- Versión de PHP: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `almacen`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destinatario`
--

CREATE TABLE `destinatario` (
  `nombre` varchar(40) NOT NULL,
  `direccion` varchar(40) NOT NULL,
  `cp` int(11) NOT NULL,
  `telefono` int(14) NOT NULL,
  `codigo_i` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf-8;

--
-- Volcado de datos para la tabla `destinatario`
--

INSERT INTO `destinatario` (`nombre`, `direccion`, `cp`, `telefono`, `codigo_i`) VALUES
('amilcar', 'chaneja45', 467889, 2147483647, 7890),
('pedro jimenez', 'michoacan 6', 5420, 214784364, 4321),
('', '', 0, 449298909, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `nombreP` varchar(40) NOT NULL,
  `acesor` varchar(40) NOT NULL,
  `codigoB` varchar(11) NOT NULL,
  `n_almacen` int(11) NOT NULL,
  `codigo_i` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`nombreP`, `acesor`, `codigoB`, `n_almacen`, `codigo_i`) VALUES
('muñeca inflable', ' pedro jimenez', '78900989', 3, 4321),
('pantalla tactil TRX34', ' Amilcar rene Meraz Chavez', '2147483647', 2, 908765),
('iphone 11', ' juan jimenez', '98472364', 2, 7898);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `nombre` varchar(40) NOT NULL,
  `empresa` varchar(40) NOT NULL,
  `correo` varchar(40) NOT NULL,
  `telefono` varchar(11) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabajadores`
--

CREATE TABLE `trabajadores` (
  `nombre` varchar(40) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `correo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `direccion` varchar(40) NOT NULL,
  `id_empleado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
