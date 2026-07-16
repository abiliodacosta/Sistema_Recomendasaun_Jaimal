-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 03, 2024 at 02:24 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_transaction`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `Id_Admin` int(11) NOT NULL,
  `Naran_User` varchar(25) NOT NULL,
  `Password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`Id_Admin`, `Naran_User`, `Password`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategoria_produtu`
--

CREATE TABLE `tbl_kategoria_produtu` (
  `id_kategoria` int(11) NOT NULL,
  `naran_kategoria` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_kategoria_produtu`
--

INSERT INTO `tbl_kategoria_produtu` (`id_kategoria`, `naran_kategoria`) VALUES
(4, 'Bags Eskola'),
(5, 'Baby Shoes'),
(16, 'Laptop'),
(17, 'Jacket'),
(21, 'Kamija'),
(22, 'Tan Top'),
(23, 'Women Dress'),
(24, 'Bluzza'),
(25, 'Zeleira'),
(29, 'Sepatu Futsal'),
(30, 'Tas Bran'),
(31, 'Sepatu Kampus'),
(32, 'Sepatu Feto Bran'),
(34, 'Minyak telon'),
(35, 'Sun'),
(37, 'Parfume'),
(39, 'Hair'),
(40, 'Mouse'),
(41, 'Keyboard'),
(42, 'USB');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id_order` int(11) NOT NULL,
  `transaksaun_key` varchar(25) NOT NULL,
  `data_order` date NOT NULL,
  `produtu_id` varchar(15) NOT NULL,
  `kuantidade` int(5) NOT NULL,
  `status_order` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id_order`, `transaksaun_key`, `data_order`, `produtu_id`, `kuantidade`, `status_order`) VALUES
(16, '6706651cec83e', '2024-10-02', 'P04', 1, 'Order'),
(18, '6708a485e915e', '2024-10-01', 'P03', 1, 'Order'),
(19, '6708a485e915e', '2024-10-01', 'P06', 1, 'Order'),
(22, '6706651cec83e', '2024-10-01', 'P09', 1, 'Order'),
(23, '6706651cec83e', '2024-10-02', 'P10', 1, 'Order'),
(25, '670666a9df708', '2024-10-09', 'P61', 1, 'Order'),
(27, '6708a485e915e', '2024-10-09', 'P07', 1, 'Order'),
(28, '6708812448659', '2024-10-04', 'P14', 1, 'Order'),
(29, '670666a9df708', '2024-10-09', 'P11', 1, 'Order'),
(30, '670666a9df708', '2024-10-03', 'P12', 1, 'Order'),
(32, '6706693401a3c', '2024-10-08', 'P13', 1, 'Order'),
(33, '6708812448659', '2024-10-07', 'P14', 1, 'Order'),
(34, '6706693401a3c', '2024-10-09', 'P15', 1, 'Order'),
(36, '6706693401a3c', '2024-10-01', 'P17', 1, 'Order'),
(38, '6706693401a3c', '2024-10-09', 'P16', 2, 'Order'),
(39, '6706693401a3c', '2024-10-02', 'P18', 1, 'Order'),
(40, '6706693401a3c', '2024-10-05', 'P19', 1, 'Order'),
(41, '6706693401a3c', '2024-10-09', 'P20', 1, 'Order'),
(42, '6706693401a3c', '2024-10-09', 'P21', 1, 'Order'),
(43, '6706693401a3c', '2024-10-02', 'P37', 1, 'Order'),
(44, '6706693401a3c', '2024-10-09', 'P50', 1, 'Order'),
(45, '6706693401a3c', '2024-10-06', 'P22', 1, 'Order'),
(46, '6706693401a3c', '2024-10-09', 'P42', 1, 'Order'),
(48, '6706693401a3c', '2024-10-08', 'P33', 1, 'Order'),
(49, '670672aa081af', '2024-10-09', 'P30', 1, 'Order'),
(50, '670672aa081af', '2024-10-07', 'P48', 1, 'Order'),
(51, '670672aa081af', '2024-10-09', 'P34', 1, 'Order'),
(52, '670672aa081af', '2024-10-04', 'P57', 1, 'Order'),
(53, '670672aa081af', '2024-10-09', 'P27', 1, 'Order'),
(54, '670672aa081af', '2024-10-08', 'P31', 1, 'Order'),
(55, '670672aa081af', '2024-10-03', 'P35', 1, 'Order'),
(56, '670672aa081af', '2024-10-05', 'P24', 1, 'Order'),
(57, '67067468888cd', '2024-10-02', 'P28', 1, 'Order'),
(65, '6708812448659', '2024-10-11', 'P14', 1, 'Order'),
(70, '6708812448659', '2024-10-01', 'P14', 1, 'Order'),
(84, '670b7d81e4df6', '2024-10-13', 'P05', 2, 'Order'),
(85, '670b7d81e4df6', '2024-10-13', 'P05', 2, 'Order'),
(86, '670b7f6706d09', '2024-10-13', 'P03', 2, 'Order'),
(87, '670b7f8e372cc', '2024-10-13', 'P03', 2, 'Order'),
(88, '670b814179edb', '2024-10-13', 'P03', 1, 'Order'),
(90, '670b8314c33dd', '2024-10-13', 'P03', 1, 'Order'),
(91, '670b83504f209', '2024-10-13', 'P03', 1, 'Order'),
(92, '670b838a01b69', '2024-10-13', 'P03', 1, 'Order'),
(93, '670b8445a5516', '2024-10-13', 'P03', 1, 'Order');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_produtu`
--

CREATE TABLE `tbl_produtu` (
  `id` int(11) NOT NULL,
  `id_produtu` varchar(11) NOT NULL,
  `kategoria_produtu` int(11) NOT NULL,
  `naran_produtu` varchar(100) NOT NULL,
  `folin` float NOT NULL,
  `imagem` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_produtu`
--

INSERT INTO `tbl_produtu` (`id`, `id_produtu`, `kategoria_produtu`, `naran_produtu`, `folin`, `imagem`) VALUES
(66, 'P01', 17, 'Jacket Elzana', 12, 'Jacket Elzana L.jpg'),
(67, 'P02', 17, 'Jacket Fleence', 15, 'Jacket Fleence L,XL.jpg'),
(68, 'P03', 21, 'Kameja Chocolate', 12.5, 'kamija Chocolate.jpg'),
(69, 'P04', 21, 'Kameja Ajul', 10, 'kamija azul.jpg'),
(70, 'P05', 22, 'Tank Top Black', 9, 'tank top black.jpg'),
(71, 'P06', 22, 'Tank Top Chocolate', 9, 'tank chocolate.jpg'),
(72, 'P07', 16, 'Laptop Asus A516MA', 655.5, 'Laptop ASUS A509FA.jpg'),
(73, 'P08', 23, 'Women Dresss', 175, 'Women Dresss.jpg'),
(74, 'P09', 39, 'Catok Nova NHC', 15, 'Catok Nova NHC $15.jpg'),
(75, 'P10', 22, 'Bluza', 4, 'Bluza.jpg'),
(76, 'P11', 25, 'Freezer Sharp 250L', 265, 'Freezer Sharp 250L.jpg'),
(77, 'P12', 25, 'Minea Mini Bar', 82, 'Minea Mini Bar.jpg'),
(78, 'P13', 42, 'USB 32 GB', 20.5, 'USB HP 32 GB.jpg'),
(79, 'P14', 5, 'Baby Girls Shoes (0-6 months)', 2.5, 'Baby Girl Shoes (0-6 month) $2,50.jpg'),
(80, 'P15', 4, 'Pasta Eskokla', 18, 'Tas Sekola $18.jpg'),
(81, 'P16', 29, 'Adidas (size 40)', 14, 'adidas (size 40) $14.jpg'),
(82, 'P17', 5, 'Baby Boy Shoes (0-6 months)', 2.5, 'Baby Boy Shoes (0-6 months) $2,50.jpg'),
(83, 'P18', 30, 'Tas Selenham', 10, 'tas selenbam $10.jpg'),
(84, 'P19', 32, 'Flatshoes', 39, 'flatshoes $39.jpg'),
(85, 'P20', 32, 'Shoes Heels red', 38, 'Shoes Heel red $38.jpg'),
(86, 'P21', 31, 'Royce R', 12, 'Royce R.jpg'),
(87, 'P22', 31, 'Mark R', 12, 'Mark R.jpg'),
(88, 'P23', 32, 'Sepatu Zara', 42, 'Sapatu Zara.jpg'),
(89, 'P24', 32, 'Sepatu Charles Keith', 43.75, 'Sapatu Charles Keith.jpg'),
(90, 'P25', 30, 'Tas Lacoste Green', 22, 'Tas Lacoste green.jpg'),
(91, 'P26', 30, 'Tas Mark Yollow', 11.5, 'Tas Mark Yellow.jpg'),
(92, 'P27', 42, 'Hardisk External 1tb', 94.5, 'Hardisk External 1tb.jpg'),
(93, 'P28', 29, 'Sepatu Futsal NIKE', 52.5, 'Sapatu futsal Nike.jpg'),
(94, 'P29 ', 4, 'Adidas bag', 25, 'Adidas bag.jpg'),
(95, 'P30', 4, 'HDKEAN bag', 22.5, 'HDKEAN bag.jpg'),
(96, 'P31', 31, 'All Star', 25, 'All Start.jpg'),
(97, 'P32', 5, 'Baby Boy Shoes (0-6 month)', 2.5, 'Baby Boy shoes (0-6 months).jpg'),
(98, 'P33', 5, 'Baby Girls Shoes (0-6 month)', 2.5, 'Baby girl shoes (0-6 months).jpg'),
(99, 'P34', 23, 'Dress motif bunga', 51.75, 'Dress motif bunga $51,75.jpg'),
(100, 'P35', 17, 'Jacket Biru Tua', 12.5, 'Jacket biru tua $12,50.jpg'),
(101, 'P36', 35, 'Sun Ayam & Sayur', 1.5, 'Sun Ayam & Sayur.jpg'),
(102, 'P37', 35, 'Sun Tomat,Wortel & Ayam', 2.65, 'Sun Tomat Wortel & Ayam.jpg'),
(103, 'P38', 34, 'My baby minyal telon 85ml', 2.65, 'My baby Minyak Telon 85ml.jpg'),
(104, 'P39', 34, 'My baby minyal telon plus 145ml', 3.95, 'My baby Minyak Telon plus 145ml.jpg'),
(105, 'P40', 21, 'Kamija Loren', 11.5, 'Kamija loren $11,50.jpg'),
(106, 'P41', 34, 'Mitu baby bag paket', 6, 'mitu baby bag paket.jpg'),
(107, 'P42', 37, 'Parfume Hugo', 23, 'parfume Hugo.jpg'),
(108, 'P43', 35, 'Promina 120g', 1.35, 'Promina (120g).jpg'),
(109, 'P44', 39, 'Poit Profesional', 55, 'point professional.jpg'),
(110, 'P45', 39, 'Ayumi 350 wats', 25, 'Ayumi 350 wats.jpg'),
(111, 'P46', 37, 'Joy DIOR', 90, 'Joy Dior.jpg'),
(112, 'P47', 25, 'Uchida Showcase', 245, 'Uchida Showcase $245.jpg'),
(113, 'P48', 37, 'Lumine scence Eaude Parfum', 32, 'Luminescence Eaude parfim.jpg'),
(114, 'P49', 37, 'My Burberry Blush Edo 90ml', 61, 'My Burberry Blush Edo 90ml.jpg'),
(115, 'P50', 40, 'Logitech Wireless Mouse M221', 22, 'Logitech Wireless Mouse M221.jpg'),
(116, 'P51', 41, 'Logitech K120', 14, 'Logitech K120 $14.jpg'),
(117, 'P52', 16, 'Laptop Acer s40', 1025, 'Laptop Acer S40.jpg'),
(118, 'P53', 23, 'Women Dress', 170, 'Women Dress.jpg'),
(119, 'P54', 16, 'Laptop HP 14s-DQ256TU', 1455, 'Laptop HP 14s-DQ256TU.jpg'),
(120, 'P55', 29, 'Sepatu Futsal SNTU', 22.5, 'Sapatu futsal SNTU.jpg'),
(121, 'P56', 40, 'Wired Mouse x500 ', 9, 'Wired Mouse x500.jpg'),
(122, 'P57', 40, 'Mouse Lameme Cable', 11.5, 'Mouse Limeme Cable.jpg'),
(123, 'P58', 41, 'Keyboard Wireless Logitech MK270R+Mouse', 40, 'Keyboard.jpg'),
(124, 'P59', 41, 'Keyboard Votre KB2308', 7, 'Keyboard Votre KB2308 - Copy.jpg'),
(125, 'P60', 35, 'Nestle Cerelac', 2, 'Nestle Cerelac.jpg'),
(126, 'P61', 42, 'Data Traveler (USB 16 GB)', 16, 'DataTraveler 104 (USB 16 GB).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksaun`
--

CREATE TABLE `tbl_transaksaun` (
  `id_transaksaun` int(11) NOT NULL,
  `produtu` varchar(10) NOT NULL,
  `data` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transaksaun`
--

INSERT INTO `tbl_transaksaun` (`id_transaksaun`, `produtu`, `data`) VALUES
(274, 'P01', '2024-03-01'),
(275, 'P01', '2024-03-04'),
(276, 'P01', '2024-03-08'),
(277, 'P01', '2024-03-11'),
(278, 'P01', '2024-03-13'),
(279, 'P01', '2024-03-14'),
(280, 'P01', '2024-03-17'),
(281, 'P01', '2024-03-18'),
(282, 'P02', '2024-03-02'),
(284, 'P02', '2024-03-05'),
(285, 'P02', '2024-03-08'),
(286, 'P02', '2024-03-08'),
(287, 'P02', '2024-03-12'),
(288, 'P02', '2024-03-13'),
(289, 'P02', '2024-03-15'),
(290, 'P02', '2024-03-17'),
(291, 'P02', '2024-03-18'),
(292, 'P03', '2024-03-02'),
(293, 'P03', '2024-03-05'),
(294, 'P03', '2024-03-07'),
(295, 'P03', '2024-03-09'),
(296, 'P03', '2024-03-12'),
(297, 'P03', '2024-03-14'),
(298, 'P03', '2024-03-16'),
(299, 'P03', '2024-03-18'),
(300, 'P03', '2024-03-19'),
(301, 'P04', '2024-03-04'),
(302, 'P04', '2024-03-08'),
(303, 'P04', '2024-03-10'),
(304, 'P04', '2024-03-11'),
(305, 'P04', '2024-03-13'),
(306, 'P04', '2024-03-16'),
(307, 'P04', '2024-03-19'),
(308, 'P05', '2024-03-04'),
(309, 'P05', '2024-03-07'),
(310, 'P05', '2024-03-14'),
(311, 'P05', '2024-03-16'),
(312, 'P05', '2024-03-19'),
(313, 'P06', '2024-03-01'),
(314, 'P06', '2024-03-04'),
(315, 'P06', '2024-03-07'),
(316, 'P06', '2024-03-11'),
(317, 'P06', '2024-03-14'),
(318, 'P06', '2024-03-16'),
(319, 'P06', '2024-03-20'),
(320, 'P07', '2024-03-01'),
(321, 'P07', '2024-03-02'),
(322, 'P07', '2024-03-03'),
(323, 'P07', '2024-03-05'),
(324, 'P07', '2024-03-08'),
(325, 'P07', '2024-03-10'),
(326, 'P07', '2024-03-12'),
(327, 'P07', '2024-03-13'),
(328, 'P07', '2024-03-15'),
(329, 'P07', '2024-03-17'),
(330, 'P07', '2024-03-18'),
(331, 'P07', '2024-03-20'),
(332, 'P08', '2024-03-01'),
(333, 'P08', '2024-03-05'),
(334, 'P08', '2024-03-06'),
(335, 'P08', '2024-03-08'),
(336, 'P08', '2024-03-10'),
(337, 'P08', '2024-03-12'),
(338, 'P08', '2024-03-15'),
(339, 'P08', '2024-03-18'),
(340, 'P08', '2024-03-20'),
(341, 'P09', '2024-03-06'),
(342, 'P09', '2024-03-08'),
(343, 'P09', '2024-03-10'),
(344, 'P09', '2024-03-15'),
(345, 'P09', '2024-03-16'),
(346, 'P09', '2024-03-20'),
(347, 'P10', '2024-03-01'),
(348, 'P10', '2024-03-04'),
(349, 'P10', '2024-03-07'),
(350, 'P10', '2024-03-10'),
(351, 'P10', '2024-03-12'),
(352, 'P10', '2024-03-14'),
(353, 'P10', '2024-03-18'),
(354, 'P10', '2024-03-20'),
(355, 'P11', '2024-03-01'),
(356, 'P11', '2024-03-02'),
(357, 'P11', '2024-03-08'),
(358, 'P11', '2024-03-17'),
(359, 'P12', '2024-03-09'),
(360, 'P12', '2024-03-11'),
(361, 'P12', '2024-03-13'),
(362, 'P12', '2024-03-14'),
(363, 'P12', '2024-03-16'),
(364, 'P12', '2024-03-18'),
(365, 'P13', '2024-03-01'),
(366, 'P13', '2024-03-03'),
(367, 'P13', '2024-03-05'),
(368, 'P13', '2024-03-07'),
(369, 'P13', '2024-03-09'),
(370, 'P13', '2024-03-11'),
(371, 'P13', '2024-03-13'),
(372, 'P13', '2024-03-15'),
(373, 'P13', '2024-03-17'),
(374, 'P13', '2024-03-18'),
(375, 'P13', '2024-03-20'),
(376, 'P14', '2024-03-05'),
(377, 'P14', '2024-03-10'),
(378, 'P15', '2024-03-06'),
(379, 'P15', '2024-03-12'),
(380, 'P15', '2024-03-20'),
(381, 'P16', '2024-03-01'),
(382, 'P16', '2024-03-03'),
(383, 'P16', '2024-03-05'),
(384, 'P16', '2024-03-07'),
(385, 'P16', '2024-03-10'),
(386, 'P16', '2024-03-14'),
(387, 'P16', '2024-03-16'),
(388, 'P16', '2024-03-18'),
(389, 'P16', '2024-03-20'),
(390, 'P17', '2024-03-08'),
(391, 'P17', '2024-03-12'),
(392, 'P18', '2024-03-02'),
(393, 'P18', '2024-03-09'),
(394, 'P18', '2024-03-12'),
(395, 'P18', '2024-03-17'),
(396, 'P19', '2024-03-01'),
(397, 'P19', '2024-03-08'),
(398, 'P19', '2024-03-17'),
(399, 'P20', '2024-03-05'),
(400, 'P20', '2024-03-10'),
(401, 'P21', '2024-03-06'),
(402, 'P21', '2024-03-13'),
(403, 'P21', '2024-03-18'),
(404, 'P22', '2024-03-04'),
(405, 'P22', '2024-03-07'),
(406, 'P22', '2024-03-09'),
(407, 'P22', '2024-03-10'),
(408, 'P22', '2024-03-11'),
(409, 'P22', '2024-03-12'),
(410, 'P22', '2024-03-13'),
(411, 'P22', '2024-03-17'),
(413, 'P22', '2024-03-19'),
(414, 'P22', '2024-03-20'),
(415, 'P23', '2024-03-01'),
(416, 'P23', '2024-03-16'),
(417, 'P24', '2024-03-06'),
(418, 'P24', '2024-03-08'),
(419, 'P24', '2024-03-11'),
(420, 'P25', '2024-03-08'),
(421, 'P25', '2024-03-14'),
(422, 'P25', '2024-03-19'),
(423, 'P25', '2024-03-20'),
(424, 'P26', '2024-03-04'),
(425, 'P26', '2024-03-07'),
(426, 'P26', '2024-03-16'),
(427, 'P26', '2024-03-18'),
(428, 'P27', '2024-03-01'),
(429, 'P27', '2024-03-02'),
(430, 'P27', '2024-03-03'),
(431, 'P27', '2024-03-05'),
(432, 'P27', '2024-03-07'),
(433, 'P27', '2024-03-08'),
(434, 'P27', '2024-03-10'),
(435, 'P27', '2024-03-11'),
(436, 'P27', '2024-03-12'),
(437, 'P27', '2024-03-13'),
(438, 'P27', '2024-03-15'),
(439, 'P27', '2024-03-17'),
(440, 'P27', '2024-03-18'),
(441, 'P27', '2024-03-20'),
(442, 'P28', '2024-03-01'),
(443, 'P28', '2024-03-14'),
(444, 'P29 ', '2024-03-09'),
(445, 'P29 ', '2024-03-19'),
(446, 'P29 ', '2024-03-20'),
(447, 'P30', '2024-03-01'),
(448, 'P30', '2024-03-05'),
(449, 'P30', '2024-03-10'),
(450, 'P30', '2024-03-16'),
(451, 'P30', '2024-03-17'),
(452, 'P30', '2024-03-18'),
(453, 'P30', '2024-03-20'),
(454, 'P31', '2024-03-01'),
(455, 'P31', '2024-03-05'),
(456, 'P32', '2024-03-11'),
(457, 'P32', '2024-03-18'),
(458, 'P33', '2024-03-11'),
(459, 'P34', '2024-03-02'),
(460, 'P34', '2024-03-04'),
(461, 'P34', '2024-03-07'),
(462, 'P34', '2024-03-16'),
(463, 'P34', '2024-03-19'),
(464, 'P34', '2024-03-20'),
(465, 'P35', '2024-03-06'),
(466, 'P35', '2024-03-17'),
(467, 'P35', '2024-03-18'),
(468, 'P36', '2024-03-01'),
(469, 'P36', '2024-03-20'),
(470, 'P37', '2024-03-10'),
(471, 'P38', '2024-03-01'),
(472, 'P38', '2024-03-03'),
(473, 'P38', '2024-03-04'),
(474, 'P38', '2024-03-06'),
(475, 'P38', '2024-03-09'),
(476, 'P38', '2024-03-13'),
(477, 'P38', '2024-03-16'),
(478, 'P38', '2024-03-19'),
(479, 'P38', '2024-03-20'),
(480, 'P39', '2024-03-07'),
(481, 'P39', '2024-03-11'),
(482, 'P40', '2024-03-01'),
(483, 'P40', '2024-03-07'),
(484, 'P40', '2024-03-13'),
(485, 'P41', '2024-03-07'),
(486, 'P42', '2024-03-05'),
(487, 'P42', '2024-03-14'),
(488, 'P43', '2024-03-01'),
(489, 'P44', '2024-03-04'),
(490, 'P44', '2024-03-11'),
(491, 'P44', '2024-03-17'),
(492, 'P45', '2024-03-08'),
(493, 'P46', '2024-03-04'),
(494, 'P46', '2024-03-11'),
(495, 'P47', '2024-03-15'),
(496, 'P48', '2024-03-01'),
(497, 'P48', '2024-03-05'),
(498, 'P48', '2024-03-08'),
(499, 'P48', '2024-03-20'),
(500, 'P49', '2024-03-01'),
(501, 'P49', '2024-03-03'),
(502, 'P49', '2024-03-04'),
(503, 'P49', '2024-03-06'),
(504, 'P49', '2024-03-08'),
(505, 'P49', '2024-03-10'),
(506, 'P49', '2024-03-12'),
(507, 'P49', '2024-03-13'),
(508, 'P49', '2024-03-15'),
(509, 'P49', '2024-03-16'),
(510, 'P49', '2024-03-19'),
(511, 'P49', '2024-03-20'),
(512, 'P50', '2024-03-06'),
(513, 'P51', '2024-03-01'),
(514, 'P51', '2024-03-05'),
(515, 'P51', '2024-03-11'),
(516, 'P51', '2024-03-20'),
(517, 'P52', '2024-03-04'),
(518, 'P52', '2024-03-20'),
(519, 'P53', '2024-03-01'),
(520, 'P53', '2024-03-05'),
(521, 'P53', '2024-03-08'),
(522, 'P53', '2024-03-16'),
(523, 'P54', '2024-03-05'),
(524, 'P55', '2024-03-10'),
(525, 'P55', '2024-03-20'),
(526, 'P56', '2024-03-01'),
(527, 'P56', '2024-03-09'),
(528, 'P56', '2024-03-20'),
(529, 'P57', '2024-03-06'),
(530, 'P58', '2024-03-06'),
(531, 'P58', '2024-03-07'),
(532, 'P59', '2024-03-20'),
(533, 'P60', '2024-03-04'),
(534, 'P60', '2024-03-14'),
(535, 'P61', '2024-03-03'),
(536, 'P61', '2024-03-11'),
(537, 'P61', '2024-03-15'),
(538, 'P61', '2024-03-17'),
(539, 'P61', '2024-03-19'),
(557, 'P09', '2024-03-16'),
(558, 'P13', '2024-03-14'),
(559, 'P49', '2024-03-17'),
(618, 'P02', '2024-03-03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksaun_produtu`
--

CREATE TABLE `tbl_transaksaun_produtu` (
  `id_transaksaun` int(11) NOT NULL,
  `key_transaksaun` varchar(15) NOT NULL,
  `data` date NOT NULL,
  `naran` varchar(120) NOT NULL,
  `hela_fatin` varchar(120) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nu_telefone` varchar(25) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_transaksaun_produtu`
--

INSERT INTO `tbl_transaksaun_produtu` (`id_transaksaun`, `key_transaksaun`, `data`, `naran`, `hela_fatin`, `email`, `nu_telefone`, `status`) VALUES
(25, '670661b954cf8', '2024-10-09', 'Jemar', 'becora', 'admin@gamil.com', '7687', 'Paid'),
(26, '6706651cec83e', '2024-10-09', 'Domasio', 'Ailok laran', 'Domasio@gmail.com', '76757878', 'Paid'),
(27, '670666a9df708', '2024-10-09', 'sonia', 'beto', 'sonia@gmail.com', '737373737', 'Paid'),
(28, '6706693401a3c', '2024-10-09', 'jec', 'bidau', 'jec@gmail.com', '76767676', 'Paid'),
(29, '670672aa081af', '2024-10-09', 'Melo', 'G45', 'melo@mail.com', '73747476', 'Paid'),
(30, '67067468888cd', '2024-10-09', 'Ciciliu', 'Ponte Foun', 'Ciciliu@gmail.com', '78767574', 'Paid'),
(31, '670676da4ce9c', '2024-10-09', 'Antonio', 'Pantai Kelapa', 'antonio@gmail.com', '78767574', 'Paid'),
(32, '67087572cf121', '2024-10-11', 'DITA', 'Delta', 'dita@gmail.com', '78797675', 'Paid'),
(33, '67087c53402bb', '2024-10-11', 'Je', 'MADOHI', 'jemardioo@gmail.com', '76578493', 'Paid'),
(34, '6708812448659', '2024-10-11', 'Je', 'Becora', 'je@gmail.com', '76767676', 'Paid'),
(35, '6708a485e915e', '2024-10-11', 'Lili', 'Audian', 'li@gmail.com', '78767657', 'Paid'),
(43, '670b7c37eeb4a', '2024-10-13', 'Galih', 'Comoro', 'gali@gmail.com', '7868', 'Paid'),
(44, '670b7d81e4df6', '2024-10-13', 'KaKa', 'Becora', 'kaka@gmail.com', '7868', 'Paid'),
(45, '670b7f6706d09', '2024-10-13', 'hamar', 'kok', 'hamar@gmail.com', '847362', 'Paid'),
(46, '670b7f8e372cc', '2024-10-13', 'hadis', 'kaerm', 'hadis@gmail.com', '9398498', 'Paid'),
(47, '670b814179edb', '2024-10-13', 'maria', 'beto', 'ma@gmail.com', '76767676', 'Paid'),
(48, '670b8314c33dd', '2024-10-13', 'anton', 'aimutin', 'an@gmail.com', '78787878', 'Paid'),
(49, '670b83504f209', '2024-10-13', 'Maa', 'Ailok', 'm@gmail.com', '73728382', 'Paid'),
(50, '670b838a01b69', '2024-10-13', 'baa', 'nako', 'ba@gmail.com', '78767675', 'Paid'),
(51, '670b8445a5516', '2024-10-13', 'Caa', 'BEBE', 'ca@gmailcom', '78787675', 'Paid');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`Id_Admin`);

--
-- Indexes for table `tbl_kategoria_produtu`
--
ALTER TABLE `tbl_kategoria_produtu`
  ADD PRIMARY KEY (`id_kategoria`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id_order`);

--
-- Indexes for table `tbl_produtu`
--
ALTER TABLE `tbl_produtu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id_produtu` (`id_produtu`);

--
-- Indexes for table `tbl_transaksaun`
--
ALTER TABLE `tbl_transaksaun`
  ADD PRIMARY KEY (`id_transaksaun`);

--
-- Indexes for table `tbl_transaksaun_produtu`
--
ALTER TABLE `tbl_transaksaun_produtu`
  ADD PRIMARY KEY (`id_transaksaun`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kategoria_produtu`
--
ALTER TABLE `tbl_kategoria_produtu`
  MODIFY `id_kategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `tbl_produtu`
--
ALTER TABLE `tbl_produtu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `tbl_transaksaun`
--
ALTER TABLE `tbl_transaksaun`
  MODIFY `id_transaksaun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=623;

--
-- AUTO_INCREMENT for table `tbl_transaksaun_produtu`
--
ALTER TABLE `tbl_transaksaun_produtu`
  MODIFY `id_transaksaun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
