-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 28 يوليو 2026 الساعة 12:34
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webix_pc`
--

-- --------------------------------------------------------

--
-- بنية الجدول `cases`
--

CREATE TABLE `cases` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `supported_form_factors` text NOT NULL,
  `max_gpu_length_mm` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cases`
--

INSERT INTO `cases` (`id`, `name`, `brand`, `supported_form_factors`, `max_gpu_length_mm`, `price`, `image`) VALUES
(1, 'Corsair 5000D Airflow', 'Corsair', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 400, 599.00, 'placeholder.png'),
(2, 'NZXT H7 Flow', 'NZXT', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 400, 549.00, 'placeholder.png'),
(3, 'Lian Li O11 Dynamic EVO', 'Lian Li', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 420, 699.00, 'placeholder.png'),
(4, 'Fractal Design Meshify 2', 'Fractal Design', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 467, 649.00, 'placeholder.png'),
(5, 'Cooler Master MasterBox TD500', 'Cooler Master', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 410, 449.00, 'placeholder.png'),
(6, 'be quiet! Pure Base 500DX', 'be quiet!', '[\"ATX\",\"Micro-ATX\",\"Mini-ITX\"]', 369, 499.00, 'placeholder.png');

-- --------------------------------------------------------

--
-- بنية الجدول `graphics_cards`
--

CREATE TABLE `graphics_cards` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `chipset_brand` varchar(50) NOT NULL,
  `vram_gb` int(11) NOT NULL,
  `power_watts` int(11) NOT NULL,
  `length_mm` int(11) NOT NULL,
  `recommended_psu_watts` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `graphics_cards`
--

INSERT INTO `graphics_cards` (`id`, `name`, `brand`, `chipset_brand`, `vram_gb`, `power_watts`, `length_mm`, `recommended_psu_watts`, `price`, `image`) VALUES
(1, 'NVIDIA RTX 4090 24GB', 'ASUS', 'NVIDIA', 24, 450, 336, 850, 7999.00, 'placeholder.png'),
(2, 'NVIDIA RTX 4090 24GB', 'MSI', 'NVIDIA', 24, 450, 330, 850, 7899.00, 'placeholder.png'),
(3, 'NVIDIA RTX 4090 24GB', 'Gigabyte', 'NVIDIA', 24, 450, 340, 850, 7799.00, 'placeholder.png'),
(4, 'NVIDIA RTX 4080 Super 16GB', 'ASUS', 'NVIDIA', 16, 320, 310, 750, 4999.00, 'placeholder.png'),
(5, 'NVIDIA RTX 4080 Super 16GB', 'MSI', 'NVIDIA', 16, 320, 315, 750, 4899.00, 'placeholder.png'),
(6, 'NVIDIA RTX 4080 Super 16GB', 'Gigabyte', 'NVIDIA', 16, 320, 320, 750, 4799.00, 'placeholder.png'),
(7, 'NVIDIA RTX 4070 Ti Super 16GB', 'ASUS', 'NVIDIA', 16, 285, 300, 700, 3999.00, 'placeholder.png'),
(8, 'NVIDIA RTX 4070 Ti Super 16GB', 'MSI', 'NVIDIA', 16, 285, 300, 700, 3899.00, 'placeholder.png'),
(9, 'NVIDIA RTX 4070 Super 12GB', 'ASUS', 'NVIDIA', 12, 220, 280, 650, 2999.00, 'placeholder.png'),
(10, 'NVIDIA RTX 4070 Super 12GB', 'Gigabyte', 'NVIDIA', 12, 220, 280, 650, 2899.00, 'placeholder.png'),
(11, 'NVIDIA RTX 4070 12GB', 'ASUS', 'NVIDIA', 12, 200, 270, 600, 2499.00, 'placeholder.png'),
(12, 'NVIDIA RTX 4070 12GB', 'MSI', 'NVIDIA', 12, 200, 270, 600, 2399.00, 'placeholder.png'),
(13, 'NVIDIA RTX 4060 Ti 16GB', 'ASUS', 'NVIDIA', 16, 160, 250, 550, 1899.00, 'placeholder.png'),
(14, 'NVIDIA RTX 4060 Ti 8GB', 'MSI', 'NVIDIA', 8, 160, 250, 550, 1499.00, 'placeholder.png'),
(15, 'NVIDIA RTX 4060 8GB', 'Gigabyte', 'NVIDIA', 8, 115, 240, 500, 1299.00, 'placeholder.png'),
(16, 'NVIDIA RTX 3090 Ti 24GB', 'ASUS', 'NVIDIA', 24, 450, 310, 850, 5999.00, 'placeholder.png'),
(17, 'NVIDIA RTX 3090 24GB', 'MSI', 'NVIDIA', 24, 350, 310, 750, 4999.00, 'placeholder.png'),
(18, 'NVIDIA RTX 3080 Ti 12GB', 'ASUS', 'NVIDIA', 12, 350, 300, 750, 3999.00, 'placeholder.png'),
(19, 'NVIDIA RTX 3080 10GB', 'Gigabyte', 'NVIDIA', 10, 320, 300, 700, 2999.00, 'placeholder.png'),
(20, 'NVIDIA RTX 3070 Ti 8GB', 'MSI', 'NVIDIA', 8, 290, 280, 650, 2299.00, 'placeholder.png'),
(21, 'NVIDIA RTX 3070 8GB', 'ASUS', 'NVIDIA', 8, 220, 280, 600, 1999.00, 'placeholder.png'),
(22, 'NVIDIA RTX 3060 Ti 8GB', 'Gigabyte', 'NVIDIA', 8, 200, 270, 550, 1699.00, 'placeholder.png'),
(23, 'NVIDIA RTX 3060 12GB', 'MSI', 'NVIDIA', 12, 170, 260, 550, 1399.00, 'placeholder.png'),
(24, 'NVIDIA RTX 3050 8GB', 'ASUS', 'NVIDIA', 8, 130, 250, 450, 999.00, 'placeholder.png'),
(25, 'AMD RX 7900 XTX 24GB', 'Sapphire', 'AMD', 24, 355, 310, 800, 6299.00, 'placeholder.png'),
(26, 'AMD RX 7900 XTX 24GB', 'XFX', 'AMD', 24, 355, 320, 800, 6199.00, 'placeholder.png'),
(27, 'AMD RX 7900 XT 20GB', 'PowerColor', 'AMD', 20, 300, 320, 750, 5299.00, 'placeholder.png'),
(28, 'AMD RX 7900 XT 20GB', 'Sapphire', 'AMD', 20, 300, 310, 750, 5199.00, 'placeholder.png'),
(29, 'AMD RX 7800 XT 16GB', 'ASUS', 'AMD', 16, 263, 300, 700, 3999.00, 'placeholder.png'),
(30, 'AMD RX 7800 XT 16GB', 'MSI', 'AMD', 16, 263, 290, 700, 3899.00, 'placeholder.png'),
(31, 'AMD RX 7700 XT 12GB', 'Sapphire', 'AMD', 12, 245, 280, 650, 3299.00, 'placeholder.png'),
(32, 'AMD RX 7600 XT 16GB', 'ASUS', 'AMD', 16, 190, 260, 550, 2299.00, 'placeholder.png'),
(33, 'AMD RX 7600 8GB', 'XFX', 'AMD', 8, 165, 250, 500, 1699.00, 'placeholder.png'),
(34, 'AMD RX 6950 XT 16GB', 'Sapphire', 'AMD', 16, 335, 310, 750, 4999.00, 'placeholder.png'),
(35, 'AMD RX 6900 XT 16GB', 'XFX', 'AMD', 16, 300, 300, 700, 4299.00, 'placeholder.png'),
(36, 'AMD RX 6800 XT 16GB', 'PowerColor', 'AMD', 16, 300, 300, 700, 3999.00, 'placeholder.png'),
(37, 'AMD RX 6800 16GB', 'ASUS', 'AMD', 16, 250, 290, 650, 3299.00, 'placeholder.png'),
(38, 'AMD RX 6700 XT 12GB', 'MSI', 'AMD', 12, 230, 280, 600, 2699.00, 'placeholder.png'),
(39, 'AMD RX 6600 XT 8GB', 'Sapphire', 'AMD', 8, 160, 260, 500, 1899.00, 'placeholder.png'),
(40, 'AMD RX 6600 8GB', 'XFX', 'AMD', 8, 132, 250, 450, 1499.00, 'placeholder.png');

-- --------------------------------------------------------

--
-- بنية الجدول `motherboards`
--

CREATE TABLE `motherboards` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `socket` varchar(50) NOT NULL,
  `memory_type` varchar(10) NOT NULL,
  `form_factor` varchar(20) NOT NULL,
  `max_memory_gb` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `motherboards`
--

INSERT INTO `motherboards` (`id`, `name`, `brand`, `socket`, `memory_type`, `form_factor`, `max_memory_gb`, `price`, `image`) VALUES
(1, 'ASUS ROG Maximus Z790 Hero', 'ASUS', 'LGA1700', 'DDR5', 'ATX', 192, 1599.00, 'placeholder.png'),
(2, 'ASUS ROG Strix Z790-E Gaming WiFi', 'ASUS', 'LGA1700', 'DDR5', 'ATX', 192, 1299.00, 'placeholder.png'),
(3, 'ASUS TUF Gaming Z790-Plus WiFi', 'ASUS', 'LGA1700', 'DDR5', 'ATX', 192, 999.00, 'placeholder.png'),
(4, 'MSI MEG Z790 Godlike', 'MSI', 'LGA1700', 'DDR5', 'E-ATX', 192, 1899.00, 'placeholder.png'),
(5, 'MSI MAG Z790 Tomahawk WiFi', 'MSI', 'LGA1700', 'DDR5', 'ATX', 192, 999.00, 'placeholder.png'),
(6, 'MSI PRO Z790-A WiFi', 'MSI', 'LGA1700', 'DDR5', 'ATX', 192, 899.00, 'placeholder.png'),
(7, 'Gigabyte Z790 AORUS Master', 'Gigabyte', 'LGA1700', 'DDR5', 'ATX', 192, 1399.00, 'placeholder.png'),
(8, 'Gigabyte Z790 AORUS Elite AX', 'Gigabyte', 'LGA1700', 'DDR5', 'ATX', 192, 899.00, 'placeholder.png'),
(9, 'Gigabyte Z790 UD AC', 'Gigabyte', 'LGA1700', 'DDR5', 'ATX', 192, 749.00, 'placeholder.png'),
(10, 'ASRock Z790 Taichi', 'ASRock', 'LGA1700', 'DDR5', 'ATX', 192, 1399.00, 'placeholder.png'),
(11, 'ASRock Z790 Pro RS', 'ASRock', 'LGA1700', 'DDR5', 'ATX', 192, 699.00, 'placeholder.png'),
(12, 'ASUS ROG Maximus Z690 Hero', 'ASUS', 'LGA1700', 'DDR5', 'ATX', 128, 1399.00, 'placeholder.png'),
(13, 'MSI MPG Z690 Carbon WiFi', 'MSI', 'LGA1700', 'DDR5', 'ATX', 128, 899.00, 'placeholder.png'),
(14, 'ASUS ROG Crosshair X670E Hero', 'ASUS', 'AM5', 'DDR5', 'ATX', 192, 1799.00, 'placeholder.png'),
(15, 'ASUS ROG Strix X670E-E Gaming WiFi', 'ASUS', 'AM5', 'DDR5', 'ATX', 192, 1399.00, 'placeholder.png'),
(16, 'ASUS TUF Gaming X670E-Plus WiFi', 'ASUS', 'AM5', 'DDR5', 'ATX', 192, 1099.00, 'placeholder.png'),
(17, 'MSI MEG X670E Godlike', 'MSI', 'AM5', 'DDR5', 'E-ATX', 192, 1999.00, 'placeholder.png'),
(18, 'MSI MAG X670E Tomahawk WiFi', 'MSI', 'AM5', 'DDR5', 'ATX', 192, 1099.00, 'placeholder.png'),
(19, 'MSI PRO X670-P WiFi', 'MSI', 'AM5', 'DDR5', 'ATX', 192, 899.00, 'placeholder.png'),
(20, 'Gigabyte X670E AORUS Master', 'Gigabyte', 'AM5', 'DDR5', 'ATX', 192, 1499.00, 'placeholder.png'),
(21, 'Gigabyte X670 AORUS Elite AX', 'Gigabyte', 'AM5', 'DDR5', 'ATX', 192, 999.00, 'placeholder.png'),
(22, 'Gigabyte B650E AORUS Master', 'Gigabyte', 'AM5', 'DDR5', 'ATX', 192, 1099.00, 'placeholder.png'),
(23, 'Gigabyte B650M AORUS Elite AX', 'Gigabyte', 'AM5', 'DDR5', 'Micro-ATX', 192, 799.00, 'placeholder.png'),
(24, 'ASRock X670E Taichi', 'ASRock', 'AM5', 'DDR5', 'ATX', 192, 1499.00, 'placeholder.png'),
(25, 'ASRock B650E Steel Legend', 'ASRock', 'AM5', 'DDR5', 'ATX', 192, 899.00, 'placeholder.png'),
(26, 'ASRock B650M Pro RS', 'ASRock', 'AM5', 'DDR5', 'Micro-ATX', 192, 699.00, 'placeholder.png'),
(27, 'ASUS ROG Crosshair VIII Dark Hero', 'ASUS', 'AM4', 'DDR4', 'ATX', 128, 1199.00, 'placeholder.png'),
(28, 'ASUS ROG Strix X570-E Gaming WiFi', 'ASUS', 'AM4', 'DDR4', 'ATX', 128, 899.00, 'placeholder.png'),
(29, 'ASUS TUF Gaming X570-Plus WiFi', 'ASUS', 'AM4', 'DDR4', 'ATX', 128, 699.00, 'placeholder.png'),
(30, 'MSI MEG X570 Godlike', 'MSI', 'AM4', 'DDR4', 'E-ATX', 128, 1499.00, 'placeholder.png'),
(31, 'MSI MAG X570 Tomahawk WiFi', 'MSI', 'AM4', 'DDR4', 'ATX', 128, 799.00, 'placeholder.png'),
(32, 'MSI B550 A-PRO', 'MSI', 'AM4', 'DDR4', 'ATX', 128, 599.00, 'placeholder.png'),
(33, 'Gigabyte X570 AORUS Master', 'Gigabyte', 'AM4', 'DDR4', 'ATX', 128, 999.00, 'placeholder.png'),
(34, 'Gigabyte B550 AORUS Elite V2', 'Gigabyte', 'AM4', 'DDR4', 'ATX', 128, 699.00, 'placeholder.png'),
(35, 'ASRock X570 Taichi', 'ASRock', 'AM4', 'DDR4', 'ATX', 128, 999.00, 'placeholder.png'),
(36, 'ASRock B550 Steel Legend', 'ASRock', 'AM4', 'DDR4', 'ATX', 128, 699.00, 'placeholder.png'),
(37, 'ASUS ROG Maximus XIII Hero', 'ASUS', 'LGA1200', 'DDR4', 'ATX', 128, 999.00, 'placeholder.png'),
(38, 'ASUS ROG Strix Z590-E Gaming WiFi', 'ASUS', 'LGA1200', 'DDR4', 'ATX', 128, 799.00, 'placeholder.png'),
(39, 'MSI MEG Z590 Godlike', 'MSI', 'LGA1200', 'DDR4', 'E-ATX', 128, 1299.00, 'placeholder.png'),
(40, 'MSI MAG Z590 Tomahawk WiFi', 'MSI', 'LGA1200', 'DDR4', 'ATX', 128, 699.00, 'placeholder.png'),
(41, 'Gigabyte Z590 AORUS Master', 'Gigabyte', 'LGA1200', 'DDR4', 'ATX', 128, 899.00, 'placeholder.png'),
(42, 'ASRock Z590 Taichi', 'ASRock', 'LGA1200', 'DDR4', 'ATX', 128, 899.00, 'placeholder.png'),
(43, 'ASUS ROG Rampage VI Extreme Encore', 'ASUS', 'LGA2066', 'DDR4', 'E-ATX', 256, 1699.00, 'placeholder.png'),
(44, 'MSI X299 XPower Gaming AC', 'MSI', 'LGA2066', 'DDR4', 'ATX', 256, 999.00, 'placeholder.png'),
(45, 'Gigabyte X299 AORUS Gaming 7', 'Gigabyte', 'LGA2066', 'DDR4', 'ATX', 256, 899.00, 'placeholder.png'),
(46, 'ASUS ROG Zenith II Extreme', 'ASUS', 'TRX4', 'DDR4', 'E-ATX', 256, 1999.00, 'placeholder.png'),
(47, 'MSI TRX40 Creator', 'MSI', 'TRX4', 'DDR4', 'ATX', 256, 1299.00, 'placeholder.png'),
(48, 'Gigabyte TRX40 AORUS Master', 'Gigabyte', 'TRX4', 'DDR4', 'ATX', 256, 1199.00, 'placeholder.png'),
(49, 'ASUS WS C621E SAGE', 'ASUS', 'LGA3647', 'DDR4', 'E-ATX', 512, 2699.00, 'placeholder.png'),
(50, 'SuperMicro X11DPH-T', 'SuperMicro', 'LGA3647', 'DDR4', 'E-ATX', 512, 2299.00, 'placeholder.png');

-- --------------------------------------------------------

--
-- بنية الجدول `power_supplies`
--

CREATE TABLE `power_supplies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `wattage` int(11) NOT NULL,
  `efficiency_rating` varchar(20) NOT NULL,
  `modular_type` varchar(20) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `power_supplies`
--

INSERT INTO `power_supplies` (`id`, `name`, `brand`, `wattage`, `efficiency_rating`, `modular_type`, `price`, `image`) VALUES
(1, 'Corsair HX1000i', 'Corsair', 1000, '80+ Platinum', 'Full Modular', 1499.00, 'placeholder.png'),
(2, 'Seasonic Prime TX-850', 'Seasonic', 850, '80+ Titanium', 'Full Modular', 1399.00, 'placeholder.png'),
(3, 'EVGA SuperNOVA 850 G5', 'EVGA', 850, '80+ Gold', 'Full Modular', 999.00, 'placeholder.png'),
(4, 'Cooler Master V850 SFX', 'Cooler Master', 850, '80+ Gold', 'Full Modular', 1099.00, 'placeholder.png'),
(5, 'Corsair RM750x', 'Corsair', 750, '80+ Gold', 'Full Modular', 849.00, 'placeholder.png'),
(6, 'Seasonic Focus GX-650', 'Seasonic', 650, '80+ Gold', 'Full Modular', 749.00, 'placeholder.png');

-- --------------------------------------------------------

--
-- بنية الجدول `processors`
--

CREATE TABLE `processors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `socket` varchar(50) NOT NULL,
  `cores` int(11) NOT NULL,
  `threads` int(11) NOT NULL,
  `base_clock` decimal(4,2) NOT NULL,
  `power_watts` int(11) NOT NULL,
  `integrated_graphics` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `processors`
--

INSERT INTO `processors` (`id`, `name`, `brand`, `socket`, `cores`, `threads`, `base_clock`, `power_watts`, `integrated_graphics`, `price`, `image`) VALUES
(1, 'Intel Core i9-14900KS', 'Intel', 'LGA1700', 24, 32, 3.20, 150, 'Intel UHD 770', 3899.00, 'placeholder.png'),
(2, 'Intel Core i9-14900K', 'Intel', 'LGA1700', 24, 32, 3.20, 125, 'Intel UHD 770', 3499.00, 'placeholder.png'),
(3, 'Intel Core i9-14900KF', 'Intel', 'LGA1700', 24, 32, 3.20, 125, NULL, 3299.00, 'placeholder.png'),
(4, 'Intel Core i7-14700K', 'Intel', 'LGA1700', 20, 28, 3.40, 125, 'Intel UHD 770', 2499.00, 'placeholder.png'),
(5, 'Intel Core i7-14700KF', 'Intel', 'LGA1700', 20, 28, 3.40, 125, NULL, 2299.00, 'placeholder.png'),
(6, 'Intel Core i5-14600K', 'Intel', 'LGA1700', 14, 20, 3.50, 125, 'Intel UHD 770', 1799.00, 'placeholder.png'),
(7, 'Intel Core i5-14600KF', 'Intel', 'LGA1700', 14, 20, 3.50, 125, NULL, 1699.00, 'placeholder.png'),
(8, 'Intel Core i5-14500', 'Intel', 'LGA1700', 14, 20, 2.60, 65, 'Intel UHD 770', 1299.00, 'placeholder.png'),
(9, 'Intel Core i5-14400', 'Intel', 'LGA1700', 10, 16, 2.50, 65, 'Intel UHD 770', 999.00, 'placeholder.png'),
(10, 'Intel Core i3-14100', 'Intel', 'LGA1700', 4, 8, 3.50, 60, 'Intel UHD 730', 699.00, 'placeholder.png'),
(11, 'Intel Core i9-13900K', 'Intel', 'LGA1700', 24, 32, 3.00, 125, 'Intel UHD 770', 2999.00, 'placeholder.png'),
(12, 'Intel Core i9-13900KF', 'Intel', 'LGA1700', 24, 32, 3.00, 125, NULL, 2799.00, 'placeholder.png'),
(13, 'Intel Core i9-13900', 'Intel', 'LGA1700', 24, 32, 2.00, 65, 'Intel UHD 770', 2699.00, 'placeholder.png'),
(14, 'Intel Core i9-13900F', 'Intel', 'LGA1700', 24, 32, 2.00, 65, NULL, 2599.00, 'placeholder.png'),
(15, 'Intel Core i7-13700K', 'Intel', 'LGA1700', 16, 24, 3.40, 125, 'Intel UHD 770', 2199.00, 'placeholder.png'),
(16, 'Intel Core i7-13700KF', 'Intel', 'LGA1700', 16, 24, 3.40, 125, NULL, 1999.00, 'placeholder.png'),
(17, 'Intel Core i7-13700', 'Intel', 'LGA1700', 16, 24, 2.10, 65, 'Intel UHD 770', 1899.00, 'placeholder.png'),
(18, 'Intel Core i7-13700F', 'Intel', 'LGA1700', 16, 24, 2.10, 65, NULL, 1799.00, 'placeholder.png'),
(19, 'Intel Core i5-13600K', 'Intel', 'LGA1700', 14, 20, 3.50, 125, 'Intel UHD 770', 1599.00, 'placeholder.png'),
(20, 'Intel Core i5-13600KF', 'Intel', 'LGA1700', 14, 20, 3.50, 125, NULL, 1499.00, 'placeholder.png'),
(21, 'Intel Core i5-13600', 'Intel', 'LGA1700', 14, 20, 2.70, 65, 'Intel UHD 770', 1399.00, 'placeholder.png'),
(22, 'Intel Core i5-13500', 'Intel', 'LGA1700', 14, 20, 2.50, 65, 'Intel UHD 770', 1199.00, 'placeholder.png'),
(23, 'Intel Core i5-13400', 'Intel', 'LGA1700', 10, 16, 2.50, 65, 'Intel UHD 730', 899.00, 'placeholder.png'),
(24, 'Intel Core i5-13400F', 'Intel', 'LGA1700', 10, 16, 2.50, 65, NULL, 799.00, 'placeholder.png'),
(25, 'Intel Core i3-13100', 'Intel', 'LGA1700', 4, 8, 3.40, 60, 'Intel UHD 730', 599.00, 'placeholder.png'),
(26, 'Intel Core i3-13100F', 'Intel', 'LGA1700', 4, 8, 3.40, 60, NULL, 549.00, 'placeholder.png'),
(27, 'Intel Core i9-12900K', 'Intel', 'LGA1700', 16, 24, 3.20, 125, 'Intel UHD 770', 2299.00, 'placeholder.png'),
(28, 'Intel Core i9-12900KF', 'Intel', 'LGA1700', 16, 24, 3.20, 125, NULL, 2099.00, 'placeholder.png'),
(29, 'Intel Core i9-12900', 'Intel', 'LGA1700', 16, 24, 2.40, 65, 'Intel UHD 770', 1999.00, 'placeholder.png'),
(30, 'Intel Core i9-12900F', 'Intel', 'LGA1700', 16, 24, 2.40, 65, NULL, 1899.00, 'placeholder.png'),
(31, 'Intel Core i7-12700K', 'Intel', 'LGA1700', 12, 20, 3.60, 125, 'Intel UHD 770', 1699.00, 'placeholder.png'),
(32, 'Intel Core i7-12700KF', 'Intel', 'LGA1700', 12, 20, 3.60, 125, NULL, 1599.00, 'placeholder.png'),
(33, 'Intel Core i7-12700', 'Intel', 'LGA1700', 12, 20, 2.10, 65, 'Intel UHD 770', 1499.00, 'placeholder.png'),
(34, 'Intel Core i7-12700F', 'Intel', 'LGA1700', 12, 20, 2.10, 65, NULL, 1399.00, 'placeholder.png'),
(35, 'Intel Core i5-12600K', 'Intel', 'LGA1700', 10, 16, 3.70, 125, 'Intel UHD 770', 1199.00, 'placeholder.png'),
(36, 'Intel Core i5-12600KF', 'Intel', 'LGA1700', 10, 16, 3.70, 125, NULL, 1099.00, 'placeholder.png'),
(37, 'Intel Core i5-12500', 'Intel', 'LGA1700', 6, 12, 3.00, 65, 'Intel UHD 770', 899.00, 'placeholder.png'),
(38, 'Intel Core i5-12400', 'Intel', 'LGA1700', 6, 12, 2.50, 65, 'Intel UHD 730', 749.00, 'placeholder.png'),
(39, 'Intel Core i5-12400F', 'Intel', 'LGA1700', 6, 12, 2.50, 65, NULL, 649.00, 'placeholder.png'),
(40, 'Intel Core i3-12100', 'Intel', 'LGA1700', 4, 8, 3.30, 60, 'Intel UHD 730', 499.00, 'placeholder.png'),
(41, 'Intel Core i3-12100F', 'Intel', 'LGA1700', 4, 8, 3.30, 60, NULL, 449.00, 'placeholder.png'),
(42, 'AMD Ryzen 9 7950X', 'AMD', 'AM5', 16, 32, 4.50, 170, 'AMD Radeon Graphics', 3299.00, 'placeholder.png'),
(43, 'AMD Ryzen 9 7950X3D', 'AMD', 'AM5', 16, 32, 4.20, 120, 'AMD Radeon Graphics', 3899.00, 'placeholder.png'),
(44, 'AMD Ryzen 9 7900X', 'AMD', 'AM5', 12, 24, 4.70, 170, 'AMD Radeon Graphics', 2699.00, 'placeholder.png'),
(45, 'AMD Ryzen 9 7900X3D', 'AMD', 'AM5', 12, 24, 4.40, 120, 'AMD Radeon Graphics', 2999.00, 'placeholder.png'),
(46, 'AMD Ryzen 7 7800X3D', 'AMD', 'AM5', 8, 16, 4.20, 120, 'AMD Radeon Graphics', 2399.00, 'placeholder.png'),
(47, 'AMD Ryzen 7 7700X', 'AMD', 'AM5', 8, 16, 4.50, 105, 'AMD Radeon Graphics', 1999.00, 'placeholder.png'),
(48, 'AMD Ryzen 5 7600X', 'AMD', 'AM5', 6, 12, 4.70, 105, 'AMD Radeon Graphics', 1499.00, 'placeholder.png'),
(49, 'AMD Ryzen 5 7600', 'AMD', 'AM5', 6, 12, 3.80, 65, 'AMD Radeon Graphics', 1299.00, 'placeholder.png'),
(50, 'AMD Ryzen 5 7500F', 'AMD', 'AM5', 6, 12, 3.70, 65, NULL, 1099.00, 'placeholder.png'),
(51, 'AMD Ryzen 9 5950X', 'AMD', 'AM4', 16, 32, 3.40, 105, NULL, 2299.00, 'placeholder.png'),
(52, 'AMD Ryzen 9 5900X', 'AMD', 'AM4', 12, 24, 3.70, 105, NULL, 1899.00, 'placeholder.png'),
(53, 'AMD Ryzen 7 5800X3D', 'AMD', 'AM4', 8, 16, 3.40, 105, NULL, 1799.00, 'placeholder.png'),
(54, 'AMD Ryzen 7 5800X', 'AMD', 'AM4', 8, 16, 3.80, 105, NULL, 1499.00, 'placeholder.png'),
(55, 'AMD Ryzen 7 5700X', 'AMD', 'AM4', 8, 16, 3.40, 65, NULL, 1199.00, 'placeholder.png'),
(56, 'AMD Ryzen 7 5700G', 'AMD', 'AM4', 8, 16, 3.80, 65, 'AMD Radeon Graphics', 1299.00, 'placeholder.png'),
(57, 'AMD Ryzen 5 5600X', 'AMD', 'AM4', 6, 12, 3.70, 65, NULL, 899.00, 'placeholder.png'),
(58, 'AMD Ryzen 5 5600', 'AMD', 'AM4', 6, 12, 3.50, 65, NULL, 749.00, 'placeholder.png'),
(59, 'AMD Ryzen 5 5600G', 'AMD', 'AM4', 6, 12, 3.90, 65, 'AMD Radeon Graphics', 849.00, 'placeholder.png'),
(60, 'AMD Ryzen 5 5500', 'AMD', 'AM4', 6, 12, 3.60, 65, NULL, 649.00, 'placeholder.png'),
(61, 'AMD Ryzen 3 5100', 'AMD', 'AM4', 4, 8, 3.80, 65, NULL, 499.00, 'placeholder.png'),
(62, 'AMD Ryzen 7 4700G', 'AMD', 'AM4', 8, 16, 3.60, 65, 'AMD Radeon Graphics', 899.00, 'placeholder.png'),
(63, 'AMD Ryzen 5 4600G', 'AMD', 'AM4', 6, 12, 3.70, 65, 'AMD Radeon Graphics', 649.00, 'placeholder.png'),
(64, 'AMD Ryzen 3 4300G', 'AMD', 'AM4', 4, 8, 3.80, 65, 'AMD Radeon Graphics', 449.00, 'placeholder.png'),
(65, 'Intel Core i9-10980XE', 'Intel', 'LGA2066', 18, 36, 3.00, 165, NULL, 3499.00, 'placeholder.png'),
(66, 'Intel Core i9-10940X', 'Intel', 'LGA2066', 14, 28, 3.30, 165, NULL, 2799.00, 'placeholder.png'),
(67, 'Intel Core i9-10920X', 'Intel', 'LGA2066', 12, 24, 3.50, 165, NULL, 2299.00, 'placeholder.png'),
(68, 'Intel Core i9-10900X', 'Intel', 'LGA2066', 10, 20, 3.70, 165, NULL, 1899.00, 'placeholder.png'),
(69, 'Intel Core i9-11900K', 'Intel', 'LGA1200', 8, 16, 3.50, 125, 'Intel UHD 750', 1599.00, 'placeholder.png'),
(70, 'Intel Core i9-11900', 'Intel', 'LGA1200', 8, 16, 2.50, 65, 'Intel UHD 750', 1499.00, 'placeholder.png'),
(71, 'Intel Core i7-11700K', 'Intel', 'LGA1200', 8, 16, 3.60, 125, 'Intel UHD 750', 1299.00, 'placeholder.png'),
(72, 'Intel Core i7-11700', 'Intel', 'LGA1200', 8, 16, 2.50, 65, 'Intel UHD 750', 1199.00, 'placeholder.png'),
(73, 'Intel Core i5-11600K', 'Intel', 'LGA1200', 6, 12, 3.90, 125, 'Intel UHD 750', 999.00, 'placeholder.png'),
(74, 'Intel Core i5-11400', 'Intel', 'LGA1200', 6, 12, 2.60, 65, 'Intel UHD 730', 699.00, 'placeholder.png'),
(75, 'Intel Core i5-11400F', 'Intel', 'LGA1200', 6, 12, 2.60, 65, NULL, 599.00, 'placeholder.png'),
(76, 'Intel Core i3-11100', 'Intel', 'LGA1200', 4, 8, 3.80, 65, 'Intel UHD 730', 449.00, 'placeholder.png'),
(77, 'AMD Ryzen 9 3950X', 'AMD', 'AM4', 16, 32, 3.50, 105, NULL, 1899.00, 'placeholder.png'),
(78, 'AMD Ryzen 9 3900X', 'AMD', 'AM4', 12, 24, 3.80, 105, NULL, 1499.00, 'placeholder.png'),
(79, 'AMD Ryzen 7 3800X', 'AMD', 'AM4', 8, 16, 3.90, 105, NULL, 1099.00, 'placeholder.png'),
(80, 'AMD Ryzen 7 3700X', 'AMD', 'AM4', 8, 16, 3.60, 65, NULL, 999.00, 'placeholder.png'),
(81, 'AMD Ryzen 5 3600X', 'AMD', 'AM4', 6, 12, 3.80, 95, NULL, 799.00, 'placeholder.png'),
(82, 'AMD Ryzen 5 3600', 'AMD', 'AM4', 6, 12, 3.60, 65, NULL, 699.00, 'placeholder.png'),
(83, 'AMD Ryzen 3 3300X', 'AMD', 'AM4', 4, 8, 3.80, 65, NULL, 499.00, 'placeholder.png'),
(84, 'AMD Ryzen 3 3100', 'AMD', 'AM4', 4, 8, 3.60, 65, NULL, 449.00, 'placeholder.png'),
(85, 'Intel Xeon Gold 6258R', 'Intel', 'LGA3647', 28, 56, 2.70, 205, NULL, 15999.00, 'placeholder.png'),
(86, 'Intel Xeon Gold 6248', 'Intel', 'LGA3647', 20, 40, 2.50, 150, NULL, 9999.00, 'placeholder.png'),
(87, 'Intel Xeon Silver 4216', 'Intel', 'LGA3647', 16, 32, 2.10, 100, NULL, 5999.00, 'placeholder.png'),
(88, 'Intel Core i9-10900K', 'Intel', 'LGA1200', 10, 20, 3.70, 125, 'Intel UHD 630', 1399.00, 'placeholder.png'),
(89, 'Intel Core i9-10900', 'Intel', 'LGA1200', 10, 20, 2.80, 65, 'Intel UHD 630', 1299.00, 'placeholder.png'),
(90, 'Intel Core i7-10700K', 'Intel', 'LGA1200', 8, 16, 3.80, 125, 'Intel UHD 630', 1099.00, 'placeholder.png'),
(91, 'Intel Core i7-10700', 'Intel', 'LGA1200', 8, 16, 2.90, 65, 'Intel UHD 630', 999.00, 'placeholder.png'),
(92, 'Intel Core i5-10600K', 'Intel', 'LGA1200', 6, 12, 4.10, 125, 'Intel UHD 630', 899.00, 'placeholder.png'),
(93, 'Intel Core i5-10400', 'Intel', 'LGA1200', 6, 12, 2.90, 65, 'Intel UHD 630', 599.00, 'placeholder.png'),
(94, 'Intel Core i5-10400F', 'Intel', 'LGA1200', 6, 12, 2.90, 65, NULL, 499.00, 'placeholder.png'),
(95, 'Intel Core i3-10100', 'Intel', 'LGA1200', 4, 8, 3.60, 65, 'Intel UHD 630', 399.00, 'placeholder.png'),
(96, 'Intel Core i3-10100F', 'Intel', 'LGA1200', 4, 8, 3.60, 65, NULL, 349.00, 'placeholder.png'),
(97, 'Intel Core i3-10105', 'Intel', 'LGA1200', 4, 8, 3.70, 65, 'Intel UHD 630', 419.00, 'placeholder.png'),
(98, 'AMD Ryzen Threadripper 3990X', 'AMD', 'TRX4', 64, 128, 2.90, 280, NULL, 13999.00, 'placeholder.png'),
(99, 'AMD Ryzen Threadripper 3970X', 'AMD', 'TRX4', 32, 64, 3.70, 280, NULL, 7999.00, 'placeholder.png'),
(100, 'AMD Ryzen Threadripper 3960X', 'AMD', 'TRX4', 24, 48, 3.80, 280, NULL, 5999.00, 'placeholder.png'),
(101, 'AMD Ryzen Threadripper 3950X', 'AMD', 'TRX4', 16, 32, 3.50, 105, NULL, 3999.00, 'placeholder.png'),
(102, 'AMD Ryzen 7 8700G', 'AMD', 'AM5', 8, 16, 4.20, 65, 'AMD Radeon 780M', 1899.00, 'placeholder.png'),
(103, 'AMD Ryzen 5 8600G', 'AMD', 'AM5', 6, 12, 4.30, 65, 'AMD Radeon 760M', 1399.00, 'placeholder.png'),
(104, 'AMD Ryzen 5 8500G', 'AMD', 'AM5', 6, 12, 3.50, 65, 'AMD Radeon 740M', 1199.00, 'placeholder.png');

-- --------------------------------------------------------

--
-- بنية الجدول `ram`
--

CREATE TABLE `ram` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `memory_type` varchar(10) NOT NULL,
  `capacity_gb` int(11) NOT NULL,
  `speed_mhz` int(11) NOT NULL,
  `modules_count` int(11) DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.png'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- إرجاع أو استيراد بيانات الجدول `ram`
--

INSERT INTO `ram` (`id`, `name`, `brand`, `memory_type`, `capacity_gb`, `speed_mhz`, `modules_count`, `price`, `image`) VALUES
(1, 'Corsair Dominator Platinum DDR5', 'Corsair', 'DDR5', 32, 6000, 2, 899.00, 'placeholder.png'),
(2, 'G.Skill Trident Z5 RGB DDR5', 'G.Skill', 'DDR5', 32, 6000, 2, 849.00, 'placeholder.png'),
(3, 'Kingston Fury Beast DDR5', 'Kingston', 'DDR5', 32, 5600, 2, 749.00, 'placeholder.png'),
(4, 'Corsair Vengeance DDR5', 'Corsair', 'DDR5', 16, 5200, 1, 399.00, 'placeholder.png'),
(5, 'G.Skill Ripjaws S5 DDR5', 'G.Skill', 'DDR5', 32, 6000, 2, 829.00, 'placeholder.png'),
(6, 'Kingston Fury Renegade DDR5', 'Kingston', 'DDR5', 32, 6400, 2, 899.00, 'placeholder.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `graphics_cards`
--
ALTER TABLE `graphics_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `motherboards`
--
ALTER TABLE `motherboards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `power_supplies`
--
ALTER TABLE `power_supplies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `processors`
--
ALTER TABLE `processors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ram`
--
ALTER TABLE `ram`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `graphics_cards`
--
ALTER TABLE `graphics_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `motherboards`
--
ALTER TABLE `motherboards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `power_supplies`
--
ALTER TABLE `power_supplies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `processors`
--
ALTER TABLE `processors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `ram`
--
ALTER TABLE `ram`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
