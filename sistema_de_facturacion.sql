-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-06-2026 a las 17:31:25
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_de_facturacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen`
--

CREATE TABLE `almacen` (
  `id_producto` int(11) NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `stock_minimo` int(11) DEFAULT NULL,
  `stock_maximo` int(11) DEFAULT NULL,
  `precio_compra` varchar(255) NOT NULL,
  `precio_venta` varchar(255) NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `imagen` text DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `almacen`
--

INSERT INTO `almacen` (`id_producto`, `codigo`, `nombre_producto`, `descripcion`, `stock`, `stock_minimo`, `stock_maximo`, `precio_compra`, `precio_venta`, `fecha_ingreso`, `imagen`, `id_usuario`, `id_categoria`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'P-00001', 'Audífonos', 'Color Magenta', 60, 35, 120, '18000', '25000', '2026-05-19', '2026-05-18_00-20-48__audifonos.webp', 1, 11, '2026-05-18 00:20:48', '0000-00-00 00:00:00'),
(2, 'P-00002', 'Cerveza Poker', '100% Alcoholica', 15, 25, 130, '14000', '21000', '2026-05-17', '2026-05-18_03-08-45__POKER_LATON.webp', 1, 1, '2026-05-18 03:08:45', '0000-00-00 00:00:00'),
(3, 'P-00003', 'Margarita Limón', 'Paketón Especial', 85, 15, 95, '6000', '8200', '2026-05-20', '2026-05-18_03-10-16__7702189056757.webp', 1, 5, '2026-05-18 03:10:16', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id_carrito` int(11) NOT NULL,
  `nro_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id_carrito`, `nro_venta`, `id_producto`, `cantidad`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(2, 1, 1, 7, '2026-05-24 09:51:42', '0000-00-00 00:00:00'),
(3, 1, 3, 7, '2026-05-24 10:22:26', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(255) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'Líquidos', '2026-05-01 18:59:54', '2026-05-01 18:59:54'),
(2, 'Frutas', '2026-05-01 12:58:44', '0000-00-00 00:00:00'),
(3, 'Verduras', '2026-05-01 12:59:02', '2026-05-01 14:18:27'),
(4, 'Tubérculos', '2026-05-01 12:59:05', '2026-05-01 14:19:13'),
(5, 'Paquetes', '2026-05-01 12:59:08', '2026-05-01 14:19:33'),
(6, 'Electrodomésticos', '2026-05-01 13:00:50', '2026-05-01 14:19:55'),
(7, 'Granos', '2026-05-01 13:00:52', '2026-05-01 14:20:11'),
(8, 'Medicamentos', '2026-05-01 13:04:13', '2026-05-01 14:20:17'),
(9, 'Bebidas', '2026-05-01 13:05:14', '0000-00-00 00:00:00'),
(10, 'Muebles', '2026-05-01 13:43:00', '2026-05-01 14:20:37'),
(11, 'Electrónicos', '2026-05-01 19:32:37', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre_cliente` varchar(255) NOT NULL,
  `nit_ci_cliente` varchar(255) NOT NULL,
  `celular_cliente` varchar(50) NOT NULL,
  `email_cliente` varchar(255) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre_cliente`, `nit_ci_cliente`, `celular_cliente`, `email_cliente`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'Juan Musso', '645278', '124574', 'musso@gmail.com', '2026-05-24 19:16:10', '2026-05-24 19:16:10'),
(2, 'María Becerra', '54202365', '9871248', 'becerra@gmail.com', '2026-05-24 19:16:10', '2026-05-24 19:16:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nro_compra` int(11) NOT NULL,
  `fecha_compra` date NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `comprobante` varchar(255) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `precio_compra` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id_compra`, `id_producto`, `nro_compra`, `fecha_compra`, `id_proveedor`, `comprobante`, `id_usuario`, `precio_compra`, `cantidad`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(2, 2, 2, '2026-05-18', 1, 'FACTURA NO. 45', 1, '14000', 25, '2026-05-18 14:16:00', '0000-00-00 00:00:00'),
(4, 2, 4, '2026-05-22', 1, 'FACTURA NO. 67', 1, '14000', 50, '2026-05-18 10:33:33', '0000-00-00 00:00:00'),
(5, 1, 5, '2026-05-18', 1, 'FACTURA NO. 100', 1, '500000', 80, '2026-05-18 10:34:19', '0000-00-00 00:00:00'),
(6, 1, 6, '2026-05-24', 2, 'FACTURA NO. 102', 1, '47000', 50, '2026-05-18 10:53:09', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_proveedor` varchar(255) NOT NULL,
  `celular` varchar(50) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `empresa` varchar(255) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `direccion` varchar(255) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre_proveedor`, `celular`, `telefono`, `empresa`, `email`, `direccion`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'Pablo García', '3244054083', '895678623', 'PABLO S.A.S.', 'pablo@gmail.com', 'Gran Plaza Bosa', '2026-05-17 23:37:56', '2026-05-18 00:13:21'),
(2, 'Julio', '78435651', '', 'Coca-Cola', 'johangarcia5.quinto@gmail.com', 'Calle 57R Sur #76A-15', '2026-05-17 21:39:07', '0000-00-00 00:00:00'),
(4, 'fvbvn', '561', '3', '4nbb', '5gb@gmail.com', 'sfjkv', '2026-05-17 22:16:45', '2026-05-17 22:57:07'),
(5, 'Jesús', '6556899', '58899120', 'Koaj', 'jesus@gmail.com', 'Bogotá', '2026-05-17 22:55:50', '2026-05-17 22:56:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `rol` varchar(255) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `rol`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'Secretaría', '2026-04-25 20:49:12', '2026-04-25 23:19:04'),
(30, 'Soporte', '2026-04-25 14:24:55', '0000-00-00 00:00:00'),
(31, 'Administrador', '2026-04-25 15:10:22', '2026-04-25 23:19:29'),
(32, 'Contador', '2026-04-25 15:10:28', '2026-04-25 23:19:48'),
(33, 'Mantenimiento', '2026-04-25 23:48:52', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password_user` text NOT NULL,
  `token` varchar(100) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_hora_creacion` datetime NOT NULL,
  `fecha_hora_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `password_user`, `token`, `id_rol`, `fecha_hora_creacion`, `fecha_hora_actualizacion`) VALUES
(1, 'Johan García', 'johan@gmail.com', '$2y$10$Ztf53qyU0mlQUQ6UayCd.eaTbN6J973NAJouN0dATOiZ0iygU9Ali', '', 31, '2026-04-26 08:53:15', '2026-04-26 08:53:15');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id_carrito`),
  ADD KEY `id_venta` (`nro_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacen`
--
ALTER TABLE `almacen`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD CONSTRAINT `almacen_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON UPDATE CASCADE,
  ADD CONSTRAINT `almacen_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `almacen` (`id_producto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `almacen` (`id_producto`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `compras_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
