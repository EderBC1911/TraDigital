-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2025 at 11:06 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `compradores`
--

CREATE TABLE `compradores` (
  `id_comprador` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `direccion` text NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `compradores`
--

INSERT INTO `compradores` (`id_comprador`, `nombre`, `apellido`, `email`, `telefono`, `direccion`, `fecha_registro`, `password`) VALUES
(3, 'Miguel', 'Posada', 'mpdv008@gmail.com', '3003117197', 'Cra 43b', '2025-05-15 12:40:08', '$2y$10$o07VPHqXquh58d65iD5i5.thYbnUphZeyDAt.G/UqlisZa.bGifOK'),
(4, 'Pedro', 'Perez', 'pedro@gmail.com', '3', '4', '2025-05-21 16:21:11', '$2y$10$jA0WGALv0W79oNUnXxjNguZLUo2I4e38008bJ1KBR1Op5YmD9vbku'),
(5, 'Maria', 'Molina', 'maria@gmail.com', '3000000', '3', '2025-05-21 16:23:31', '$2y$10$w0O/eap0eSZpsz8buBAFaeJA9by5mLCHHvgh5NHnDXT8iWZ17thke');

-- --------------------------------------------------------

--
-- Table structure for table `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(7, 5, 20, 2, 85000.00),
(8, 6, 20, 2, 85000.00),
(9, 7, 21, 1, 9000.00),
(10, 8, 20, 2, 85000.00),
(11, 9, 21, 1, 9000.00),
(12, 10, 20, 1, 85000.00),
(13, 11, 20, 1, 85000.00),
(14, 12, 21, 2, 9000.00),
(15, 13, 21, 1, 9000.00),
(16, 13, 22, 1, 12500.00),
(17, 14, 20, 1, 85000.00),
(18, 15, 57, 1, 95000.00),
(19, 15, 58, 1, 110000.00),
(20, 16, 52, 3, 18000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_comprador` int(11) NOT NULL,
  `id_puesto` int(11) NOT NULL,
  `fecha_pedido` datetime DEFAULT current_timestamp(),
  `estado` enum('pendiente','completado','cancelado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_comprador`, `id_puesto`, `fecha_pedido`, `estado`) VALUES
(5, 3, 14, '2025-05-20 18:28:41', 'pendiente'),
(6, 3, 14, '2025-05-20 18:51:31', 'pendiente'),
(7, 3, 4, '2025-05-20 18:51:31', 'pendiente'),
(8, 3, 14, '2025-05-21 15:47:04', 'pendiente'),
(9, 3, 4, '2025-05-21 15:47:04', 'pendiente'),
(10, 5, 14, '2025-05-21 16:30:28', 'pendiente'),
(11, 5, 14, '2025-05-21 16:30:39', 'pendiente'),
(12, 5, 4, '2025-05-21 16:30:39', 'pendiente'),
(13, 3, 4, '2025-05-28 15:21:39', 'pendiente'),
(14, 3, 14, '2025-05-28 15:21:39', 'pendiente'),
(15, 3, 16, '2025-05-29 16:04:14', 'pendiente'),
(16, 3, 15, '2025-05-29 16:04:14', 'pendiente');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `id_puesto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `costo_produccion` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id_producto`, `id_puesto`, `nombre`, `descripcion`, `cantidad`, `precio`, `imagen_url`, `costo_produccion`) VALUES
(20, 14, 'Camiseta en tela', 'Camiseta tejida a mano en tela', 10, 85000.00, 'https://media.gotrendier.com.co/media/p/2024/12/08/n_nmy2a1ixy58c67.33133b3b3b2b0b1b.jpeg', 50000.00),
(21, 4, 'Mermelada artesanal de mora', 'Mermelada artesanal de mora en frasco de 250g', 15, 9000.00, 'https://www.hogarmania.com/archivos/201909/mermelada-de-moras-xl-1280x720x80xX.jpg', 5000.00),
(22, 4, 'Mermelada de manzana', 'Mermelada artesanal de manzana en frasco de vidrio de 250g', 20, 12500.00, 'https://imag.bonviveur.com/mermelada-de-manzana.webp', 5000.00),
(23, 4, 'Mermeladada de lulo', 'Mermelada artesanal de lulo en frasco de 250g', 40, 15000.00, 'https://sumerlabs.com/sumer-app-90b8f.appspot.com/product_photos%2F96bc2a4c894285b13a4bd74dc4ddd1f1%2F83854c90-6d82-11ec-976b-09c728a2d4bf?alt=media&token=13d81bde-2802-4290-82a3-c5877b1df091', 7000.00),
(24, 4, 'Mermelada artesanal de mango', 'Mermelada artesanal de mango en frasco de vidrio de 250g', 100, 15000.00, 'https://imag.bonviveur.com/racion-de-mermelada-de-mango.jpg', 6000.00),
(40, 14, 'Ruana Campesina', 'Ruana tejida a mano con lana natural, ideal para el frío', 8, 70000.00, 'https://artesanias.boyaca.gov.co/wp-content/uploads/2020/10/Ruana-Gris-1.jpg', 50000.00),
(41, 14, 'Blusa Bordada', 'Blusa de algodón con bordados tradicionales campesinos', 15, 40000.00, 'https://www.puncli.com/wp-content/uploads/2023/06/blusa-bordada-con-detalles-en-el-cuello-F42-90.jpeg', 30000.00),
(42, 14, 'Sombrero de Fique', 'Sombrero artesanal elaborado con fique por campesinos locales', 10, 25000.00, 'https://recrearte.co/cdn/shop/products/25309.jpg?v=1611337045', 20000.00),
(43, 14, 'Cinturón de Cuero', 'Cinturón hecho a mano en cuero, resistente y duradero', 20, 30000.00, 'https://openhouse.com.co/cdn/shop/products/CINT-TEJIDO-CONAC-AMARILLO1_8538980e-8462-4bc1-b3d5-3fc4ec6a7eb5.jpg?v=1637794834', 15000.00),
(44, 14, 'Bolso Tejido', 'Bolso tejido artesanalmente con fibras naturales', 12, 35000.00, 'https://touche.com.co/cdn/shop/files/Bolso-0S04043-F_53d7810d-85ed-492e-b395-52aa37f9ef6d.jpg?v=1720805738', 20000.00),
(51, 15, 'Arequipe Artesanal', 'Arequipe hecho con leche fresca de la región.', 25, 12000.00, 'https://www.semana.com/resizer/v2/TTQVL6N7PVAIJLKJ7AFF4FJII4.jpg?auth=aa5ac164da8fbfd32e3342d70b9d910d7117c0ef5c3ce266aa5bf25cdb6546b5&smart=true&quality=75&width=1280&fitfill=false', 10000.00),
(52, 15, 'Queso Campesino', 'Queso fresco producido por campesinos locales.', 27, 18000.00, 'https://carnesoasis.com/wp-content/uploads/2020/09/Queso-fresco.jpg', 10000.00),
(54, 15, 'Pan de Yuca', 'Pan artesanal elaborado con almidón de yuca.', 35, 7000.00, 'https://alqueria.com.co/sites/default/files/2021-12/Pan%20de%20yuca%20de%20bubu_1.jpg', 4000.00),
(55, 15, 'Huevos de Campo', 'Huevos frescos de gallinas criadas en libertad.', 50, 12000.00, 'https://certifiedhumanelatino.org/wp-content/uploads/2019/07/gallinas-feliz-chile-600x440.jpg', 8000.00),
(56, 15, 'Leche Orgánica', 'Leche entera sin aditivos, recién ordeñada.', 20, 8000.00, 'https://escarola.co/wp-content/uploads/2023/06/WhatsApp-Image-2023-06-24-at-12.17.06-1.jpeg', 6000.00),
(57, 16, 'Anillo de Plata', 'Anillo artesanal de plata 925 con grabados tradicionales.', 11, 95000.00, 'https://www.eljineteazul.com/wp-content/uploads/2018/10/111-060w1.jpg', 60000.00),
(58, 16, 'Collar de Cuarzo', 'Collar con piedra de cuarzo natural y cadena de plata.', 9, 110000.00, 'https://cdnx.jumpseller.com/iconic/image/45724648/PJA30_1.jpg?1708549080', 100000.00),
(59, 16, 'Pulsera de Mostacilla', 'Pulsera colorida tejida a mano con mostacillas.', 20, 35000.00, 'https://i.pinimg.com/236x/4c/fd/7d/4cfd7dfee68767a5b0eab30ca2f0702c.jpg', 20000.00),
(60, 16, 'Aretes de Esmeralda', 'Aretes con esmeraldas naturales en montura de plata.', 8, 180000.00, 'https://joyeriabrillantes.com/wp-content/uploads/2023/04/ARETES-ESMERALDAS-UNAS-e1680922294891.jpg', 150000.00),
(61, 16, 'Broche de Filigrana', 'Broche artesanal en filigrana de oro y plata.', 5, 250000.00, 'https://www.antiguart.com/4211/broche-en-filigrana-de-plata-de-ley-en-forma-de-rosa.jpg', 200000.00),
(62, 16, 'Tobillera de Cobre', 'Tobillera hecha a mano con cobre y piedras naturales.', 15, 40000.00, 'https://tiendasmate.com/cdn/shop/files/talonera-3.png?v=1692291786', 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `puestos`
--

CREATE TABLE `puestos` (
  `id_puesto` int(11) NOT NULL,
  `id_vendedor` int(11) NOT NULL,
  `nombre_puesto` varchar(100) NOT NULL,
  `ubicacion` text NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `puestos`
--

INSERT INTO `puestos` (`id_puesto`, `id_vendedor`, `nombre_puesto`, `ubicacion`, `categoria`, `descripcion`, `logo_url`) VALUES
(4, 4, 'El Jardin De Las Mermeladas', 'Tienda Digital', 'Alimentos', 'Vendemos Mermeladas', 'https://img.freepik.com/vector-premium/mermelada-fresa_757131-11902.jpg?semt=ais_hybrid&w=740'),
(14, 10, 'Ropex', 'Tienda Digital', 'Ropa', 'Ropa tejida a mano', 'https://media.istockphoto.com/id/874045548/es/vector/icono-de-camiseta.jpg?s=612x612&w=0&k=20&c=V-4VjGAfb9pIlc_-CMfIOOX_nfK5A9iruN73Oe1jkkY='),
(15, 11, 'Delicias del Campo', 'Carrera 20 #15-10', 'Alimentos', 'Tienda de productos frescos y artesanales del campo.', 'https://images.rappi.com/restaurants_logo/logo-1663710861571.png'),
(16, 12, 'Brillos del Campo', 'Carrera 25 #14-30', 'Joyería', 'Joyería artesanal con diseños únicos hechos a mano.', 'https://static.vecteezy.com/system/resources/previews/007/059/039/non_2x/elegant-luxury-diamond-gem-stone-with-wings-for-jewelry-boutique-store-logo-design-vector.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `vendedores`
--

CREATE TABLE `vendedores` (
  `id_vendedor` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendedores`
--

INSERT INTO `vendedores` (`id_vendedor`, `nombre`, `apellido`, `email`, `telefono`, `password`, `fecha_registro`) VALUES
(4, 'Miguel', 'Posada', 'miguel@gmail.com', '3003117197', '$2y$10$5a3QDeq1sxTONfGQLG5xP.IXrJyd0oUAnkzChPDOI3/JSn6Qb11Y.', '2025-05-15 22:46:28'),
(10, 'Cesar', 'Posada', 'cesar@gmail.com', '3000000', '$2y$10$mA3Bm/nURQJUde3zWkhlSuJ1euSiOa8QGGRfdogzJQcVT75YG9OTC', '2025-05-20 17:59:34'),
(11, 'Laura', 'Ramírez', 'laura@gmail.com', '3101234567', '$2y$10$Q9HW5lvg74jyrhtE8xJnuuE4L4XOAO.dInI.eXXDI5I08Gn4vloJS', '2025-05-29 15:14:47'),
(12, 'Ana', 'García', 'ana@gmail.com', '3005551234', '$2y$10$Q9HW5lvg74jyrhtE8xJnuuE4L4XOAO.dInI.eXXDI5I08Gn4vloJS', '2025-05-29 15:20:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `compradores`
--
ALTER TABLE `compradores`
  ADD PRIMARY KEY (`id_comprador`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indexes for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_comprador` (`id_comprador`),
  ADD KEY `id_puesto` (`id_puesto`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_puesto` (`id_puesto`);

--
-- Indexes for table `puestos`
--
ALTER TABLE `puestos`
  ADD PRIMARY KEY (`id_puesto`),
  ADD UNIQUE KEY `nombre_puesto` (`nombre_puesto`),
  ADD KEY `id_vendedor` (`id_vendedor`);

--
-- Indexes for table `vendedores`
--
ALTER TABLE `vendedores`
  ADD PRIMARY KEY (`id_vendedor`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `compradores`
--
ALTER TABLE `compradores`
  MODIFY `id_comprador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `puestos`
--
ALTER TABLE `puestos`
  MODIFY `id_puesto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `vendedores`
--
ALTER TABLE `vendedores`
  MODIFY `id_vendedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Constraints for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_comprador`) REFERENCES `compradores` (`id_comprador`),
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_puesto`) REFERENCES `puestos` (`id_puesto`);

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_puesto`) REFERENCES `puestos` (`id_puesto`);

--
-- Constraints for table `puestos`
--
ALTER TABLE `puestos`
  ADD CONSTRAINT `puestos_ibfk_1` FOREIGN KEY (`id_vendedor`) REFERENCES `vendedores` (`id_vendedor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
