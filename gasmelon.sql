-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 03:18 PM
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
-- Database: `gasmelon`
--

-- --------------------------------------------------------

--
-- Table structure for table `desa`
--

CREATE TABLE `desa` (
  `id` int(11) NOT NULL,
  `kecamatan_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `desa`
--

INSERT INTO `desa` (`id`, `kecamatan_id`, `nama`) VALUES
(1, 1, 'Kapasa');

-- --------------------------------------------------------

--
-- Table structure for table `kabupaten`
--

CREATE TABLE `kabupaten` (
  `id` int(11) NOT NULL,
  `provinsi_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kabupaten`
--

INSERT INTO `kabupaten` (`id`, `provinsi_id`, `nama`) VALUES
(1, 1, 'Kota Makassar');

-- --------------------------------------------------------

--
-- Table structure for table `kecamatan`
--

CREATE TABLE `kecamatan` (
  `id` int(11) NOT NULL,
  `kabupaten_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kecamatan`
--

INSERT INTO `kecamatan` (`id`, `kabupaten_id`, `nama`) VALUES
(1, 1, 'Tamalanrea');

-- --------------------------------------------------------

--
-- Table structure for table `konsumen_lpj`
--

CREATE TABLE `konsumen_lpj` (
  `nik` char(16) NOT NULL,
  `didaftarkan_oleh` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konsumen_lpj`
--

INSERT INTO `konsumen_lpj` (`nik`, `didaftarkan_oleh`, `created_at`) VALUES
('7300063524603584', 2, '2026-12-04 07:07:05'),
('7300641309893700', 2, '2026-12-04 07:07:05'),
('7301241762869384', 2, '2026-12-04 07:07:05'),
('7302558536886202', 2, '2026-12-04 07:06:34'),
('7302956631991798', 2, '2026-12-04 07:07:05'),
('7303008874263236', 2, '2026-12-04 07:06:34'),
('7303052859065194', 2, '2026-12-04 07:06:34'),
('7303073002937332', 2, '2026-12-04 07:06:34'),
('7303286014370499', 2, '2026-12-04 07:07:05'),
('7304398832115312', 2, '2026-12-04 07:06:34'),
('7304720123157799', 2, '2026-12-04 07:07:05'),
('7306037269768221', 2, '2026-12-04 07:06:34'),
('7306396385914738', 2, '2026-12-04 07:06:34'),
('7307277474859877', 2, '2026-12-04 07:07:05'),
('7308065786589756', 2, '2026-12-04 07:06:34'),
('7308281699710279', 2, '2026-12-04 07:07:05'),
('7308735015564964', 2, '2026-12-04 07:06:34'),
('7309865966876475', 2, '2026-12-04 07:06:34'),
('7309996001884750', 2, '2026-12-04 07:07:05'),
('7310288554554797', 2, '2026-12-04 07:06:34'),
('7310324704812445', 2, '2026-12-04 07:06:34'),
('7310685038545699', 2, '2026-12-04 07:07:05'),
('7312490502996224', 2, '2026-12-04 07:07:05'),
('7313072392699127', 2, '2026-12-04 07:07:05'),
('7314905940386014', 2, '2026-12-04 07:06:34'),
('7315161750051020', 2, '2026-12-04 07:07:05'),
('7315177238947571', 2, '2026-12-04 07:06:34'),
('7315371797877960', 2, '2026-12-04 07:07:05'),
('7318082156541245', 2, '2026-12-04 07:06:34'),
('7318718629374754', 2, '2026-12-04 07:06:34'),
('7319072350602301', 2, '2026-12-04 07:07:05'),
('7319104162121813', 2, '2026-12-04 07:07:05'),
('7319973644802111', 2, '2026-12-04 07:06:34'),
('7320191763956396', 2, '2026-12-04 07:06:34'),
('7320525088979611', 2, '2026-12-04 07:06:34'),
('7320975936113734', 2, '2026-12-04 07:07:05'),
('7321733493230086', 2, '2026-12-04 07:06:34'),
('7322126823102041', 2, '2026-12-04 07:07:05'),
('7322282246911991', 2, '2026-12-04 07:07:05'),
('7323281844522208', 2, '2026-12-04 07:07:05'),
('7324140296076477', 2, '2026-12-04 07:07:05'),
('7324175552879783', 2, '2026-12-04 07:06:34'),
('7324323000981702', 2, '2026-12-04 07:06:34'),
('7325318561601947', 2, '2026-12-04 07:07:05'),
('7325815604482871', 2, '2026-12-04 07:06:34'),
('7326158537265145', 2, '2026-12-04 07:06:34'),
('7326487335144286', 2, '2026-12-04 07:06:34'),
('7326558808921993', 2, '2026-12-04 07:07:05'),
('7326715673615579', 2, '2026-12-04 07:06:34'),
('7327036266385504', 2, '2026-12-04 07:07:05'),
('7327437358140620', 2, '2026-12-04 07:06:34'),
('7327677628140423', 2, '2026-12-04 07:06:34'),
('7328303042397642', 2, '2026-12-04 07:06:34'),
('7328366659668854', 2, '2026-12-04 07:06:34'),
('7328489284279761', 2, '2026-12-04 07:07:05'),
('7328800378716520', 2, '2026-12-04 07:07:05'),
('7328866724779369', 2, '2026-12-04 07:07:05'),
('7328902915333899', 2, '2026-12-04 07:06:34'),
('7329012146216431', 2, '2026-12-04 07:07:05'),
('7329672489507544', 2, '2026-12-04 07:07:05'),
('7329898403500251', 2, '2026-12-04 07:07:05'),
('7330068754482098', 2, '2026-12-04 07:07:05'),
('7330948575242543', 2, '2026-12-04 07:07:05'),
('7331358333327076', 2, '2026-12-04 07:06:34'),
('7331474887082962', 2, '2026-12-04 07:07:05'),
('7332164166303858', 2, '2026-12-04 07:06:34'),
('7332245824497849', 2, '2026-12-04 07:07:05'),
('7332274773583018', 2, '2026-12-04 07:07:05'),
('7333351600227738', 2, '2026-12-04 07:06:34'),
('7335009430208578', 2, '2026-12-04 07:06:34'),
('7335083485939437', 2, '2026-12-04 07:07:05'),
('7335369156972129', 2, '2026-12-04 07:06:34'),
('7335551356527455', 2, '2026-12-04 07:07:05'),
('7335760160599955', 2, '2026-12-04 07:07:05'),
('7335866985020528', 2, '2026-12-04 07:07:05'),
('7336655661962222', 2, '2026-12-04 07:07:05'),
('7336967331677100', 2, '2026-12-04 07:06:34'),
('7337574514417362', 2, '2026-12-04 07:07:05'),
('7338278727253667', 2, '2026-12-04 07:07:05'),
('7338349171723430', 2, '2026-12-04 07:07:05'),
('7338366697416279', 2, '2026-12-04 07:06:34'),
('7339179063183599', 2, '2026-12-04 07:07:05'),
('7339209865966876', 2, '2026-12-04 07:07:05'),
('7340039171782621', 2, '2026-12-04 07:07:05'),
('7340855219477869', 2, '2026-12-04 07:07:05'),
('7340982736618621', 2, '2026-12-04 07:07:05'),
('7343855900325218', 2, '2026-12-04 07:07:05'),
('7344132070025248', 2, '2026-12-04 07:06:34'),
('7344535532542477', 2, '2026-12-04 07:07:05'),
('7346370937153249', 2, '2026-12-04 07:06:34'),
('7347557467013104', 2, '2026-12-04 07:06:34'),
('7349120462049260', 2, '2026-12-04 07:07:05'),
('7349151329691357', 2, '2026-12-04 07:07:05'),
('7349586293353610', 2, '2026-12-04 07:06:34'),
('7350149059403860', 2, '2026-12-04 07:07:05'),
('7350348414148423', 2, '2026-12-04 07:06:34'),
('7350968493466507', 2, '2026-12-04 07:07:05'),
('7351321127769242', 2, '2026-12-04 07:07:05'),
('7351353963728198', 2, '2026-12-04 07:06:34'),
('7351555597689960', 2, '2026-12-04 07:06:34'),
('7351714667761644', 2, '2026-12-04 07:07:05'),
('7352132677329419', 2, '2026-12-04 07:07:05'),
('7352150490864022', 2, '2026-12-04 07:06:34'),
('7352627677628140', 2, '2026-12-04 07:07:05'),
('7353776999495756', 2, '2026-12-04 07:07:05'),
('7355900325218296', 2, '2026-12-04 07:06:34'),
('7356178536471472', 2, '2026-12-04 07:06:34'),
('7356555571395492', 2, '2026-12-04 07:06:34'),
('7357362675313232', 2, '2026-12-04 07:06:34'),
('7357451441736251', 2, '2026-12-04 07:06:34'),
('7357861315021124', 2, '2026-12-04 07:07:05'),
('7358678860220095', 2, '2026-12-04 07:06:34'),
('7358747405038296', 2, '2026-12-04 07:07:05'),
('7358912523875399', 2, '2026-12-04 07:06:34'),
('7359400430628040', 2, '2026-12-04 07:06:34'),
('7359404759367057', 2, '2026-12-04 07:07:05'),
('7359446885607939', 2, '2026-12-04 07:06:34'),
('7360457661172756', 2, '2026-12-04 07:07:05'),
('7360989390487724', 2, '2026-12-04 07:07:05'),
('7361491695893195', 2, '2026-12-04 07:06:34'),
('7362061554985398', 2, '2026-12-04 07:07:05'),
('7362251166614502', 2, '2026-12-04 07:06:34'),
('7362308862402669', 2, '2026-12-04 07:07:05'),
('7363237851131151', 2, '2026-12-04 07:06:34'),
('7363375449756950', 2, '2026-12-04 07:06:34'),
('7364051081536984', 2, '2026-12-04 07:06:34'),
('7364849127409944', 2, '2026-12-04 07:06:34'),
('7364928661608029', 2, '2026-12-04 07:06:34'),
('7365843976936005', 2, '2026-12-04 07:07:05'),
('7366132204230323', 2, '2026-12-04 07:06:34'),
('7367190613955869', 2, '2026-12-04 07:07:05'),
('7367478421265485', 2, '2026-12-04 07:06:34'),
('7368307770119319', 2, '2026-12-04 07:07:05'),
('7369080312745582', 2, '2026-12-04 07:06:34'),
('7369218554384621', 2, '2026-12-04 07:07:05'),
('7369284512684113', 2, '2026-12-04 07:07:05'),
('7369358462962579', 2, '2026-12-04 07:06:34'),
('7370845766878692', 2, '2026-12-04 07:06:34'),
('7370968703424493', 2, '2026-12-04 07:07:05'),
('7371084940756755', 2, '2026-12-04 07:07:05'),
('7371440136486114', 2, '2026-12-04 07:06:34'),
('7372093025234428', 2, '2026-12-04 07:07:05'),
('7372911594532361', 2, '2026-12-04 07:06:34'),
('7373394363176079', 2, '2026-12-04 07:07:05'),
('7373729115945323', 2, '2026-12-04 07:07:05'),
('7375321325496014', 2, '2026-12-04 07:06:34'),
('7375617097370309', 2, '2026-12-04 07:07:05'),
('7375678807754795', 2, '2026-12-04 07:06:34'),
('7376465729646244', 2, '2026-12-04 07:06:34'),
('7376490702976345', 2, '2026-12-04 07:06:34'),
('7376913673301647', 2, '2026-12-04 07:06:34'),
('7378040468211040', 2, '2026-12-04 07:07:05'),
('7378060510145692', 2, '2026-12-04 07:07:05'),
('7381080691095998', 2, '2026-12-04 07:07:05'),
('7381269117607599', 2, '2026-12-04 07:07:05'),
('7381785943696015', 2, '2026-12-04 07:06:34'),
('7382275121497375', 2, '2026-12-04 07:06:34'),
('7382360525031268', 2, '2026-12-04 07:07:05'),
('7383201985475721', 2, '2026-12-04 07:06:34'),
('7383485643287340', 2, '2026-12-04 07:06:34'),
('7384204171473447', 2, '2026-12-04 07:07:05'),
('7385014509965154', 2, '2026-12-04 07:07:05'),
('7385298298364089', 2, '2026-12-04 07:07:05'),
('7385663945117057', 2, '2026-12-04 07:07:05'),
('7386178488794894', 2, '2026-12-04 07:07:05'),
('7386672477936954', 2, '2026-12-04 07:06:34'),
('7387031863902112', 2, '2026-12-04 07:07:05'),
('7387416773148281', 2, '2026-12-04 07:06:34'),
('7387533002980273', 2, '2026-12-04 07:07:05'),
('7387622355249575', 2, '2026-12-04 07:06:34'),
('7389689080624516', 2, '2026-12-04 07:06:34'),
('7389840350025148', 2, '2026-12-04 07:06:34'),
('7389916121186537', 2, '2026-12-04 07:06:34'),
('7390182996642680', 2, '2026-12-04 07:06:34'),
('7390606555105172', 2, '2026-12-04 07:07:05'),
('7390714849261210', 2, '2026-12-04 07:07:05'),
('7390816510544846', 2, '2026-12-04 07:07:05'),
('7392101488640195', 2, '2026-12-04 07:06:34'),
('7392432300098170', 2, '2026-12-04 07:07:05'),
('7392717720939806', 2, '2026-12-04 07:07:05'),
('7392845126841132', 2, '2026-12-04 07:06:34'),
('7392901763404480', 2, '2026-12-04 07:07:05'),
('7393026322149131', 2, '2026-12-04 07:06:34'),
('7393451252042998', 2, '2026-12-04 07:06:34'),
('7393682814802091', 2, '2026-12-04 07:06:34'),
('7393722188333412', 2, '2026-12-04 07:06:34'),
('7393940775257168', 2, '2026-12-04 07:07:05'),
('7395250107388053', 2, '2026-12-04 07:06:34'),
('7395354654091819', 2, '2026-12-04 07:06:34'),
('7395751497892136', 2, '2026-12-04 07:06:34'),
('7395786355919355', 2, '2026-12-04 07:06:34'),
('7395989490364827', 2, '2026-12-04 07:06:34'),
('7396045581562610', 2, '2026-12-04 07:06:34'),
('7396111162525716', 2, '2026-12-04 07:06:34'),
('7396587917972530', 2, '2026-12-04 07:07:05'),
('7396849346650720', 2, '2026-12-04 07:06:34'),
('7396981002253726', 2, '2026-12-04 07:06:34'),
('7398332149669495', 2, '2026-12-04 07:07:05'),
('7398975750034794', 2, '2026-12-04 07:07:05'),
('7399144325548920', 2, '2026-12-04 07:07:05');

-- --------------------------------------------------------

--
-- Table structure for table `pangkalan`
--

CREATE TABLE `pangkalan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `desa_id` int(11) NOT NULL,
  `nomor_pangkalan` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `jatah_tabung` int(11) NOT NULL DEFAULT 0,
  `jadwal_antar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pangkalan`
--

INSERT INTO `pangkalan` (`id`, `user_id`, `desa_id`, `nomor_pangkalan`, `stok`, `jatah_tabung`, `jadwal_antar`) VALUES
(1, 5, 1, 1, 0, 20, '2026-12-23'),
(2, 10, 1, 2, 196, 58, '2026-12-23'),
(3, 11, 1, 3, 137, 43, '2026-12-17'),
(4, 12, 1, 4, 67, 20, '2026-12-12'),
(5, 13, 1, 5, 166, 41, '2026-12-09'),
(6, 14, 1, 6, 88, 41, '2026-12-16'),
(7, 15, 1, 7, 43, 60, '2026-12-05'),
(8, 16, 1, 8, 141, 43, '2026-12-17'),
(9, 17, 1, 9, 112, 24, '2026-12-19'),
(10, 18, 1, 10, 193, 32, '2026-12-14');

-- --------------------------------------------------------

--
-- Table structure for table `pasokan`
--

CREATE TABLE `pasokan` (
  `id` int(11) NOT NULL,
  `pangkalan_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `jumlah_diterima` int(11) DEFAULT NULL,
  `status` enum('menunggu','diterima','selisih') NOT NULL DEFAULT 'menunggu',
  `tanggal_kirim` date NOT NULL,
  `tanggal_terima` datetime DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `dibuat_oleh` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pasokan`
--

INSERT INTO `pasokan` (`id`, `pangkalan_id`, `jumlah`, `jumlah_diterima`, `status`, `tanggal_kirim`, `tanggal_terima`, `catatan`, `dibuat_oleh`) VALUES
(1, 1, 50, NULL, 'menunggu', '2026-12-04', NULL, NULL, 2),
(2, 1, 15, NULL, 'menunggu', '2026-12-10', NULL, NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `penduduk`
--

CREATE TABLE `penduduk` (
  `nik` char(16) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penduduk`
--

INSERT INTO `penduduk` (`nik`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`) VALUES
('7300063524603584', 'Hartati Kusuma', 'Takalar', '1956-10-24', 'P', 'Jl. Pahlawan No. 194, Desa Kapasa, Kota Makassar'),
('7300641309893700', 'Maya Mappa', 'Pinrang', '2006-08-29', 'L', 'Jl. Merdeka No. 165, Desa Kapasa, Kota Makassar'),
('7301241762869384', 'Wati Wijaya', 'Sidrap', '1999-08-23', 'P', 'Jl. Pendidikan No. 100, Desa Kapasa, Kota Makassar'),
('7302558536886202', 'Hartati Hasanuddin', 'Bone', '1995-12-22', 'L', 'Jl. Pahlawan No. 149, Desa Kapasa, Kota Makassar'),
('7302956631991798', 'Taufik Lubis', 'Bone', '2002-01-18', 'P', 'Jl. Sultan Hasanuddin No. 111, Desa Kapasa, Kota Makassar'),
('7303008874263236', 'Nur Putra', 'Wajo', '1990-09-25', 'L', 'Lorong No. 111, Desa Kapasa, Kota Makassar'),
('7303052859065194', 'Rahmat Mappa', 'Bulukumba', '1975-06-23', 'L', 'Lorong No. 166, Desa Kapasa, Kota Makassar'),
('7303073002937332', 'Lestari Hasanuddin', 'Sidrap', '1971-06-11', 'P', 'Jl. Pendidikan No. 160, Desa Kapasa, Kota Makassar'),
('7303286014370499', 'Irfan Saputra', 'Makassar', '1979-01-13', 'L', 'Jl. Pahlawan No. 23, Desa Kapasa, Kota Makassar'),
('7304398832115312', 'Hendra Pratama', 'Bone', '1979-04-28', 'P', 'Jl. Pahlawan No. 130, Desa Kapasa, Kota Makassar'),
('7304720123157799', 'Irfan Gunawan', 'Wajo', '1989-08-22', 'P', 'Jl. Poros No. 66, Desa Kapasa, Kota Makassar'),
('7306037269768221', 'Fatimah Pratama', 'Wajo', '2003-12-16', 'P', 'Jl. Pahlawan No. 174, Desa Kapasa, Kota Makassar'),
('7306396385914738', 'Sulastri Lubis', 'Soppeng', '1984-09-28', 'P', 'Jl. Sultan Hasanuddin No. 49, Desa Kapasa, Kota Makassar'),
('7307277474859877', 'Sulastri Putra', 'Soppeng', '1990-03-01', 'L', 'Jl. Sultan Hasanuddin No. 152, Desa Kapasa, Kota Makassar'),
('7308065786589756', 'Wati Hidayat', 'Pinrang', '1973-05-31', 'P', 'Lorong No. 28, Desa Kapasa, Kota Makassar'),
('7308281699710279', 'Rina Daeng', 'Bulukumba', '1978-08-07', 'L', 'Jl. Pendidikan No. 167, Desa Kapasa, Kota Makassar'),
('7308735015564964', 'Ahmad Kusuma', 'Maros', '2007-05-29', 'P', 'Jl. Pendidikan No. 119, Desa Kapasa, Kota Makassar'),
('7309865966876475', 'Syamsul Mappa', 'Bone', '1974-01-15', 'P', 'Jl. Sultan Hasanuddin No. 35, Desa Kapasa, Kota Makassar'),
('7309996001884750', 'Budi Lubis', 'Maros', '1959-05-14', 'P', 'Jl. Pahlawan No. 192, Desa Kapasa, Kota Makassar'),
('7310288554554797', 'Andi Kusuma', 'Pinrang', '1998-10-13', 'P', 'Jl. Sultan Hasanuddin No. 103, Desa Kapasa, Kota Makassar'),
('7310324704812445', 'Budi Rahman', 'Makassar', '1996-04-04', 'P', 'Jl. Merdeka No. 106, Desa Kapasa, Kota Makassar'),
('7310685038545699', 'Budi Rahman', 'Pinrang', '1987-12-02', 'P', 'Jl. Merdeka No. 146, Desa Kapasa, Kota Makassar'),
('7312490502996224', 'Hasan Wijaya', 'Gowa', '1986-04-11', 'P', 'Jl. Sultan Hasanuddin No. 42, Desa Kapasa, Kota Makassar'),
('7313072392699127', 'Hasan Rahman', 'Bulukumba', '1967-02-28', 'L', 'Jl. Pendidikan No. 200, Desa Kapasa, Kota Makassar'),
('7314905940386014', 'Lestari Ramadhan', 'Bone', '2000-04-12', 'P', 'Jl. Pahlawan No. 109, Desa Kapasa, Kota Makassar'),
('7315161750051020', 'Sri Daeng', 'Soppeng', '1977-09-01', 'P', 'Lorong No. 136, Desa Kapasa, Kota Makassar'),
('7315177238947571', 'Agus Hasanuddin', 'Wajo', '1985-09-06', 'L', 'Jl. Sultan Hasanuddin No. 134, Desa Kapasa, Kota Makassar'),
('7315371797877960', 'Sri Hidayat', 'Gowa', '1990-05-06', 'P', 'Jl. Pahlawan No. 142, Desa Kapasa, Kota Makassar'),
('7318082156541245', 'Sulastri Rahman', 'Makassar', '2008-10-20', 'L', 'Lorong No. 25, Desa Kapasa, Kota Makassar'),
('7318718629374754', 'Dewi Ramadhan', 'Bulukumba', '1965-05-11', 'P', 'Jl. Sultan Hasanuddin No. 58, Desa Kapasa, Kota Makassar'),
('7319072350602301', 'Lestari Mappa', 'Bone', '2003-01-09', 'L', 'Jl. Pahlawan No. 105, Desa Kapasa, Kota Makassar'),
('7319104162121813', 'Yusuf Kusuma', 'Maros', '1997-04-25', 'P', 'Jl. Merdeka No. 194, Desa Kapasa, Kota Makassar'),
('7319973644802111', 'Syamsul Wijaya', 'Sidrap', '1967-03-21', 'L', 'Jl. Pendidikan No. 16, Desa Kapasa, Kota Makassar'),
('7320191763956396', 'Ahmad Gunawan', 'Makassar', '1969-12-26', 'L', 'Jl. Pendidikan No. 20, Desa Kapasa, Kota Makassar'),
('7320525088979611', 'Hendra Sahrul', 'Bone', '1992-02-11', 'L', 'Jl. Poros No. 59, Desa Kapasa, Kota Makassar'),
('7320975936113734', 'Rudi Nasution', 'Maros', '1987-03-30', 'L', 'Jl. Pendidikan No. 144, Desa Kapasa, Kota Makassar'),
('7321733493230086', 'Nur Gunawan', 'Maros', '1957-12-09', 'P', 'Jl. Poros No. 98, Desa Kapasa, Kota Makassar'),
('7322126823102041', 'Rahmat Setiawan', 'Soppeng', '1995-01-27', 'P', 'Jl. Poros No. 22, Desa Kapasa, Kota Makassar'),
('7322282246911991', 'Rina Hasanuddin', 'Bone', '1955-08-27', 'L', 'Lorong No. 70, Desa Kapasa, Kota Makassar'),
('7323281844522208', 'Ani Kusuma', 'Bulukumba', '1972-12-19', 'L', 'Jl. Poros No. 196, Desa Kapasa, Kota Makassar'),
('7324140296076477', 'Sri Daeng', 'Soppeng', '1992-01-16', 'L', 'Jl. Poros No. 165, Desa Kapasa, Kota Makassar'),
('7324175552879783', 'Wati Mappa', 'Maros', '1981-05-23', 'L', 'Jl. Pendidikan No. 110, Desa Kapasa, Kota Makassar'),
('7324323000981702', 'Rina Hidayat', 'Gowa', '1986-06-11', 'L', 'Jl. Pahlawan No. 117, Desa Kapasa, Kota Makassar'),
('7325318561601947', 'Agus Rahman', 'Bone', '1963-06-21', 'L', 'Jl. Merdeka No. 104, Desa Kapasa, Kota Makassar'),
('7325815604482871', 'Dewi Ramadhan', 'Soppeng', '1966-12-08', 'P', 'Jl. Merdeka No. 2, Desa Kapasa, Kota Makassar'),
('7326158537265145', 'Yusuf Kusuma', 'Sidrap', '2005-11-16', 'L', 'Jl. Pendidikan No. 131, Desa Kapasa, Kota Makassar'),
('7326487335144286', 'Ahmad Tahir', 'Bulukumba', '1987-05-14', 'L', 'Jl. Pahlawan No. 55, Desa Kapasa, Kota Makassar'),
('7326558808921993', 'Maya Mappa', 'Bone', '2005-06-22', 'P', 'Jl. Merdeka No. 187, Desa Kapasa, Kota Makassar'),
('7326715673615579', 'Maya Kusuma', 'Gowa', '1992-02-03', 'P', 'Jl. Sultan Hasanuddin No. 86, Desa Kapasa, Kota Makassar'),
('7327036266385504', 'Ani Mappa', 'Sidrap', '1975-01-01', 'L', 'Jl. Sultan Hasanuddin No. 58, Desa Kapasa, Kota Makassar'),
('7327437358140620', 'Maya Gunawan', 'Bone', '1982-11-27', 'L', 'Lorong No. 99, Desa Kapasa, Kota Makassar'),
('7327677628140423', 'Agus Hidayat', 'Takalar', '1992-08-08', 'P', 'Jl. Poros No. 120, Desa Kapasa, Kota Makassar'),
('7328303042397642', 'Agus Hasanuddin', 'Bulukumba', '1963-08-14', 'P', 'Jl. Sultan Hasanuddin No. 149, Desa Kapasa, Kota Makassar'),
('7328366659668854', 'Rudi Gunawan', 'Makassar', '1998-06-25', 'P', 'Jl. Sultan Hasanuddin No. 185, Desa Kapasa, Kota Makassar'),
('7328489284279761', 'Ahmad Mappa', 'Pinrang', '1963-07-17', 'L', 'Jl. Poros No. 32, Desa Kapasa, Kota Makassar'),
('7328800378716520', 'Lestari Setiawan', 'Makassar', '1976-11-27', 'P', 'Jl. Pendidikan No. 14, Desa Kapasa, Kota Makassar'),
('7328866724779369', 'Ahmad Daeng', 'Takalar', '1983-03-01', 'P', 'Lorong No. 96, Desa Kapasa, Kota Makassar'),
('7328902915333899', 'Irfan Putra', 'Pinrang', '1981-11-14', 'P', 'Jl. Merdeka No. 37, Desa Kapasa, Kota Makassar'),
('7329012146216431', 'Fatimah Kusuma', 'Makassar', '1972-06-30', 'L', 'Jl. Pahlawan No. 119, Desa Kapasa, Kota Makassar'),
('7329672489507544', 'Ahmad Hasanuddin', 'Bone', '1988-07-09', 'L', 'Jl. Poros No. 12, Desa Kapasa, Kota Makassar'),
('7329898403500251', 'Hasan Sahrul', 'Bulukumba', '1988-08-27', 'P', 'Jl. Pendidikan No. 108, Desa Kapasa, Kota Makassar'),
('7330068754482098', 'Yusuf Nasution', 'Bulukumba', '1983-12-07', 'P', 'Jl. Pahlawan No. 95, Desa Kapasa, Kota Makassar'),
('7330948575242543', 'Sulastri Hasanuddin', 'Gowa', '2001-09-27', 'P', 'Jl. Pahlawan No. 78, Desa Kapasa, Kota Makassar'),
('7331358333327076', 'Siti Daeng', 'Wajo', '1984-01-03', 'L', 'Jl. Pendidikan No. 7, Desa Kapasa, Kota Makassar'),
('7331474887082962', 'Andi Daeng', 'Bulukumba', '1966-04-30', 'L', 'Lorong No. 162, Desa Kapasa, Kota Makassar'),
('7332164166303858', 'Dewi Kusuma', 'Pinrang', '1983-02-20', 'L', 'Jl. Pahlawan No. 144, Desa Kapasa, Kota Makassar'),
('7332245824497849', 'Siti Tahir', 'Bulukumba', '1995-09-02', 'L', 'Jl. Merdeka No. 11, Desa Kapasa, Kota Makassar'),
('7332274773583018', 'Hendra Rahman', 'Bone', '1990-10-24', 'P', 'Jl. Pahlawan No. 137, Desa Kapasa, Kota Makassar'),
('7333351600227738', 'Hasan Gunawan', 'Sidrap', '1964-07-15', 'P', 'Jl. Merdeka No. 115, Desa Kapasa, Kota Makassar'),
('7335009430208578', 'Ahmad Saputra', 'Makassar', '1987-11-13', 'L', 'Jl. Poros No. 19, Desa Kapasa, Kota Makassar'),
('7335083485939437', 'Ilham Ramadhan', 'Soppeng', '1974-03-11', 'L', 'Jl. Pendidikan No. 84, Desa Kapasa, Kota Makassar'),
('7335369156972129', 'Maya Mappa', 'Maros', '1972-11-23', 'L', 'Jl. Poros No. 62, Desa Kapasa, Kota Makassar'),
('7335551356527455', 'Siti Wijaya', 'Gowa', '2001-06-11', 'P', 'Jl. Pahlawan No. 148, Desa Kapasa, Kota Makassar'),
('7335760160599955', 'Andi Saputra', 'Makassar', '2007-08-19', 'L', 'Jl. Merdeka No. 1, Desa Kapasa, Kota Makassar'),
('7335866985020528', 'Syamsul Daeng', 'Pinrang', '1955-08-23', 'P', 'Jl. Poros No. 159, Desa Kapasa, Kota Makassar'),
('7336655661962222', 'Andi Kusuma', 'Gowa', '1977-08-21', 'L', 'Jl. Pendidikan No. 112, Desa Kapasa, Kota Makassar'),
('7336967331677100', 'Hasan Hidayat', 'Takalar', '1981-09-09', 'P', 'Lorong No. 63, Desa Kapasa, Kota Makassar'),
('7337574514417362', 'Budi Hasanuddin', 'Maros', '1970-11-26', 'L', 'Lorong No. 15, Desa Kapasa, Kota Makassar'),
('7338278727253667', 'Ani Sahrul', 'Pinrang', '1991-06-02', 'L', 'Jl. Sultan Hasanuddin No. 9, Desa Kapasa, Kota Makassar'),
('7338349171723430', 'Sulastri Putra', 'Takalar', '1993-06-01', 'L', 'Jl. Pahlawan No. 90, Desa Kapasa, Kota Makassar'),
('7338366697416279', 'Syamsul Putra', 'Gowa', '1957-12-30', 'P', 'Lorong No. 149, Desa Kapasa, Kota Makassar'),
('7339179063183599', 'Hasan Hasanuddin', 'Soppeng', '1971-02-02', 'L', 'Lorong No. 76, Desa Kapasa, Kota Makassar'),
('7339209865966876', 'Rosmini Ramadhan', 'Takalar', '1974-01-15', 'P', 'Jl. Sultan Hasanuddin No. 35, Desa Kapasa, Kota Makassar'),
('7340039171782621', 'Maya Lubis', 'Makassar', '1957-12-04', 'L', 'Jl. Poros No. 151, Desa Kapasa, Kota Makassar'),
('7340855219477869', 'Rosmini Pratama', 'Bone', '1961-04-26', 'L', 'Jl. Pendidikan No. 171, Desa Kapasa, Kota Makassar'),
('7340982736618621', 'Taufik Rahman', 'Makassar', '2004-03-13', 'L', 'Lorong No. 23, Desa Kapasa, Kota Makassar'),
('7343855900325218', 'Budi Mappa', 'Bulukumba', '2006-05-08', 'P', 'Jl. Poros No. 181, Desa Kapasa, Kota Makassar'),
('7344132070025248', 'Ilham Tahir', 'Pinrang', '1978-02-26', 'P', 'Lorong No. 32, Desa Kapasa, Kota Makassar'),
('7344535532542477', 'Rudi Lubis', 'Takalar', '1994-05-28', 'P', 'Jl. Merdeka No. 178, Desa Kapasa, Kota Makassar'),
('7346370937153249', 'Hasan Pratama', 'Bulukumba', '1995-01-20', 'P', 'Jl. Pahlawan No. 65, Desa Kapasa, Kota Makassar'),
('7347557467013104', 'Taufik Pratama', 'Bone', '1968-03-19', 'P', 'Jl. Pendidikan No. 62, Desa Kapasa, Kota Makassar'),
('7349120462049260', 'Syamsul Lubis', 'Takalar', '1957-07-27', 'L', 'Lorong No. 128, Desa Kapasa, Kota Makassar'),
('7349151329691357', 'Maya Rahman', 'Bulukumba', '1959-01-20', 'P', 'Jl. Pahlawan No. 160, Desa Kapasa, Kota Makassar'),
('7349586293353610', 'Rudi Setiawan', 'Sidrap', '1981-04-22', 'L', 'Jl. Pahlawan No. 140, Desa Kapasa, Kota Makassar'),
('7350149059403860', 'Syamsul Gunawan', 'Gowa', '1995-09-20', 'L', 'Jl. Pahlawan No. 143, Desa Kapasa, Kota Makassar'),
('7350348414148423', 'Budi Nasution', 'Sidrap', '1994-11-17', 'P', 'Jl. Pahlawan No. 147, Desa Kapasa, Kota Makassar'),
('7350968493466507', 'Taufik Gunawan', 'Bone', '1984-03-23', 'L', 'Jl. Merdeka No. 70, Desa Kapasa, Kota Makassar'),
('7351321127769242', 'Rudi Hasanuddin', 'Pinrang', '1981-04-10', 'L', 'Jl. Poros No. 152, Desa Kapasa, Kota Makassar'),
('7351353963728198', 'Ahmad Wijaya', 'Bulukumba', '1956-05-09', 'P', 'Jl. Pahlawan No. 109, Desa Kapasa, Kota Makassar'),
('7351555597689960', 'Rina Rahman', 'Bone', '1983-08-25', 'L', 'Lorong No. 115, Desa Kapasa, Kota Makassar'),
('7351714667761644', 'Andi Nasution', 'Bone', '1987-06-05', 'L', 'Jl. Pahlawan No. 151, Desa Kapasa, Kota Makassar'),
('7352132677329419', 'Ilham Lubis', 'Pinrang', '1969-06-13', 'P', 'Jl. Poros No. 189, Desa Kapasa, Kota Makassar'),
('7352150490864022', 'Hartati Hidayat', 'Soppeng', '1961-08-08', 'L', 'Jl. Merdeka No. 44, Desa Kapasa, Kota Makassar'),
('7352627677628140', 'Rudi Sahrul', 'Bone', '1958-02-24', 'L', 'Jl. Sultan Hasanuddin No. 175, Desa Kapasa, Kota Makassar'),
('7353776999495756', 'Wati Putra', 'Maros', '1958-03-26', 'P', 'Jl. Merdeka No. 47, Desa Kapasa, Kota Makassar'),
('7355900325218296', 'Andi Rahman', 'Soppeng', '1960-11-19', 'L', 'Jl. Pahlawan No. 87, Desa Kapasa, Kota Makassar'),
('7356178536471472', 'Syamsul Saputra', 'Wajo', '1989-08-11', 'P', 'Jl. Merdeka No. 170, Desa Kapasa, Kota Makassar'),
('7356555571395492', 'Budi Bakri', 'Makassar', '1958-08-26', 'L', 'Jl. Sultan Hasanuddin No. 98, Desa Kapasa, Kota Makassar'),
('7357362675313232', 'Wati Bakri', 'Wajo', '1983-03-14', 'L', 'Jl. Poros No. 59, Desa Kapasa, Kota Makassar'),
('7357451441736251', 'Sri Kusuma', 'Takalar', '1989-06-11', 'P', 'Jl. Sultan Hasanuddin No. 19, Desa Kapasa, Kota Makassar'),
('7357861315021124', 'Nur Hidayat', 'Soppeng', '1959-03-15', 'L', 'Jl. Pendidikan No. 33, Desa Kapasa, Kota Makassar'),
('7358678860220095', 'Dewi Bakri', 'Bone', '1960-11-11', 'L', 'Jl. Pendidikan No. 65, Desa Kapasa, Kota Makassar'),
('7358747405038296', 'Rahmat Bakri', 'Pinrang', '1972-12-31', 'L', 'Jl. Pahlawan No. 67, Desa Kapasa, Kota Makassar'),
('7358912523875399', 'Hasan Lubis', 'Sidrap', '1986-01-06', 'L', 'Jl. Poros No. 91, Desa Kapasa, Kota Makassar'),
('7359400430628040', 'Hendra Putra', 'Pinrang', '1992-10-24', 'L', 'Jl. Sultan Hasanuddin No. 73, Desa Kapasa, Kota Makassar'),
('7359404759367057', 'Hendra Pratama', 'Soppeng', '2002-01-10', 'P', 'Jl. Poros No. 89, Desa Kapasa, Kota Makassar'),
('7359446885607939', 'Agus Mappa', 'Sidrap', '1969-06-07', 'L', 'Jl. Sultan Hasanuddin No. 160, Desa Kapasa, Kota Makassar'),
('7360457661172756', 'Yusuf Setiawan', 'Bulukumba', '1991-10-19', 'P', 'Jl. Pendidikan No. 17, Desa Kapasa, Kota Makassar'),
('7360989390487724', 'Irfan Nasution', 'Takalar', '2000-01-22', 'P', 'Lorong No. 53, Desa Kapasa, Kota Makassar'),
('7361491695893195', 'Irfan Lubis', 'Sidrap', '1984-07-22', 'P', 'Jl. Sultan Hasanuddin No. 75, Desa Kapasa, Kota Makassar'),
('7362061554985398', 'Agus Bakri', 'Pinrang', '1964-07-03', 'L', 'Jl. Pendidikan No. 74, Desa Kapasa, Kota Makassar'),
('7362251166614502', 'Maya Hasanuddin', 'Bone', '1970-10-01', 'P', 'Lorong No. 185, Desa Kapasa, Kota Makassar'),
('7362308862402669', 'Rosmini Rahman', 'Pinrang', '1979-06-15', 'P', 'Jl. Poros No. 184, Desa Kapasa, Kota Makassar'),
('7363237851131151', 'Ilham Gunawan', 'Sidrap', '2004-05-26', 'L', 'Jl. Sultan Hasanuddin No. 49, Desa Kapasa, Kota Makassar'),
('7363375449756950', 'Irfan Rahman', 'Pinrang', '2000-01-27', 'L', 'Jl. Merdeka No. 148, Desa Kapasa, Kota Makassar'),
('7364051081536984', 'Yusuf Hasanuddin', 'Takalar', '1982-02-19', 'P', 'Jl. Pendidikan No. 105, Desa Kapasa, Kota Makassar'),
('7364849127409944', 'Budi Pratama', 'Pinrang', '2003-12-11', 'P', 'Jl. Poros No. 22, Desa Kapasa, Kota Makassar'),
('7364928661608029', 'Rudi Rahman', 'Bone', '1991-11-18', 'L', 'Lorong No. 25, Desa Kapasa, Kota Makassar'),
('7365843976936005', 'Taufik Hidayat', 'Soppeng', '1997-03-18', 'L', 'Jl. Pendidikan No. 9, Desa Kapasa, Kota Makassar'),
('7366132204230323', 'Rudi Sahrul', 'Maros', '1960-08-06', 'P', 'Jl. Merdeka No. 120, Desa Kapasa, Kota Makassar'),
('7367190613955869', 'Ahmad Bakri', 'Bone', '2006-06-04', 'P', 'Jl. Merdeka No. 6, Desa Kapasa, Kota Makassar'),
('7367478421265485', 'Ahmad Bakri', 'Makassar', '1964-03-02', 'L', 'Lorong No. 172, Desa Kapasa, Kota Makassar'),
('7368307770119319', 'Sulastri Wijaya', 'Maros', '2007-03-23', 'P', 'Jl. Sultan Hasanuddin No. 23, Desa Kapasa, Kota Makassar'),
('7369080312745582', 'Sri Daeng', 'Maros', '1974-11-07', 'L', 'Jl. Pahlawan No. 66, Desa Kapasa, Kota Makassar'),
('7369218554384621', 'Rudi Daeng', 'Makassar', '1996-09-10', 'L', 'Lorong No. 145, Desa Kapasa, Kota Makassar'),
('7369284512684113', 'Sri Daeng', 'Wajo', '2001-12-01', 'L', 'Jl. Pahlawan No. 188, Desa Kapasa, Kota Makassar'),
('7369358462962579', 'Taufik Hidayat', 'Maros', '1983-12-12', 'L', 'Jl. Merdeka No. 14, Desa Kapasa, Kota Makassar'),
('7370845766878692', 'Dewi Hidayat', 'Bone', '1973-08-06', 'L', 'Jl. Pendidikan No. 110, Desa Kapasa, Kota Makassar'),
('7370968703424493', 'Budi Hidayat', 'Sidrap', '1999-06-05', 'L', 'Lorong No. 34, Desa Kapasa, Kota Makassar'),
('7371084940756755', 'Hasan Ramadhan', 'Takalar', '1979-05-29', 'L', 'Jl. Poros No. 106, Desa Kapasa, Kota Makassar'),
('7371440136486114', 'Yusuf Rahman', 'Takalar', '1983-04-19', 'P', 'Jl. Sultan Hasanuddin No. 160, Desa Kapasa, Kota Makassar'),
('7372093025234428', 'Wati Putra', 'Maros', '1964-03-04', 'P', 'Jl. Merdeka No. 92, Desa Kapasa, Kota Makassar'),
('7372911594532361', 'Hendra Sahrul', 'Bone', '1993-03-12', 'P', 'Jl. Pendidikan No. 1, Desa Kapasa, Kota Makassar'),
('7373394363176079', 'Yusuf Rahman', 'Makassar', '1977-07-21', 'L', 'Jl. Sultan Hasanuddin No. 14, Desa Kapasa, Kota Makassar'),
('7373729115945323', 'Nur Hidayat', 'Soppeng', '2006-05-25', 'L', 'Jl. Merdeka No. 75, Desa Kapasa, Kota Makassar'),
('7375321325496014', 'Budi Mappa', 'Bulukumba', '1992-10-13', 'P', 'Jl. Pahlawan No. 73, Desa Kapasa, Kota Makassar'),
('7375617097370309', 'Hasan Saputra', 'Makassar', '1963-09-17', 'P', 'Jl. Merdeka No. 97, Desa Kapasa, Kota Makassar'),
('7375678807754795', 'Andi Ramadhan', 'Bulukumba', '1960-04-22', 'P', 'Jl. Merdeka No. 71, Desa Kapasa, Kota Makassar'),
('7376465729646244', 'Budi Saputra', 'Pinrang', '1966-01-25', 'P', 'Jl. Pahlawan No. 142, Desa Kapasa, Kota Makassar'),
('7376490702976345', 'Hartati Mappa', 'Makassar', '1994-10-20', 'L', 'Jl. Poros No. 160, Desa Kapasa, Kota Makassar'),
('7376913673301647', 'Dewi Daeng', 'Bone', '1963-02-22', 'L', 'Jl. Pendidikan No. 154, Desa Kapasa, Kota Makassar'),
('7378040468211040', 'Rosmini Kusuma', 'Soppeng', '2004-08-24', 'L', 'Jl. Pahlawan No. 139, Desa Kapasa, Kota Makassar'),
('7378060510145692', 'Nur Wijaya', 'Bone', '1955-06-25', 'P', 'Jl. Sultan Hasanuddin No. 89, Desa Kapasa, Kota Makassar'),
('7381080691095998', 'Agus Ramadhan', 'Gowa', '1999-10-07', 'P', 'Lorong No. 151, Desa Kapasa, Kota Makassar'),
('7381269117607599', 'Wati Lubis', 'Soppeng', '2007-11-11', 'P', 'Jl. Pahlawan No. 57, Desa Kapasa, Kota Makassar'),
('7381785943696015', 'Ilham Ramadhan', 'Takalar', '1985-08-11', 'L', 'Jl. Sultan Hasanuddin No. 72, Desa Kapasa, Kota Makassar'),
('7382275121497375', 'Rina Hidayat', 'Makassar', '1955-12-11', 'L', 'Lorong No. 18, Desa Kapasa, Kota Makassar'),
('7382360525031268', 'Hasan Rahman', 'Bulukumba', '2001-03-08', 'P', 'Jl. Poros No. 19, Desa Kapasa, Kota Makassar'),
('7383201985475721', 'Yusuf Daeng', 'Wajo', '2002-05-22', 'P', 'Jl. Pendidikan No. 173, Desa Kapasa, Kota Makassar'),
('7383485643287340', 'Nur Rahman', 'Pinrang', '1987-12-06', 'P', 'Jl. Sultan Hasanuddin No. 132, Desa Kapasa, Kota Makassar'),
('7384204171473447', 'Syamsul Tahir', 'Maros', '1962-06-16', 'P', 'Lorong No. 191, Desa Kapasa, Kota Makassar'),
('7385014509965154', 'Andi Hasanuddin', 'Pinrang', '1990-06-28', 'L', 'Lorong No. 104, Desa Kapasa, Kota Makassar'),
('7385298298364089', 'Yusuf Setiawan', 'Maros', '2002-09-27', 'L', 'Jl. Poros No. 102, Desa Kapasa, Kota Makassar'),
('7385663945117057', 'Ahmad Lubis', 'Gowa', '1992-09-04', 'L', 'Lorong No. 10, Desa Kapasa, Kota Makassar'),
('7386178488794894', 'Agus Hasanuddin', 'Bulukumba', '2000-02-23', 'L', 'Jl. Sultan Hasanuddin No. 143, Desa Kapasa, Kota Makassar'),
('7386672477936954', 'Wati Hidayat', 'Bulukumba', '1981-05-12', 'L', 'Jl. Sultan Hasanuddin No. 184, Desa Kapasa, Kota Makassar'),
('7387031863902112', 'Fatimah Nasution', 'Pinrang', '1963-05-12', 'L', 'Jl. Pahlawan No. 147, Desa Kapasa, Kota Makassar'),
('7387416773148281', 'Budi Kusuma', 'Sidrap', '1985-03-11', 'L', 'Jl. Pendidikan No. 30, Desa Kapasa, Kota Makassar'),
('7387533002980273', 'Taufik Rahman', 'Pinrang', '2007-10-10', 'L', 'Jl. Pahlawan No. 102, Desa Kapasa, Kota Makassar'),
('7387622355249575', 'Irfan Putra', 'Soppeng', '2000-10-23', 'P', 'Jl. Pahlawan No. 100, Desa Kapasa, Kota Makassar'),
('7389689080624516', 'Nur Kusuma', 'Soppeng', '1969-09-06', 'L', 'Jl. Pendidikan No. 128, Desa Kapasa, Kota Makassar'),
('7389840350025148', 'Taufik Mappa', 'Bulukumba', '1999-04-03', 'L', 'Lorong No. 61, Desa Kapasa, Kota Makassar'),
('7389916121186537', 'Ahmad Hasanuddin', 'Maros', '1987-03-21', 'P', 'Lorong No. 103, Desa Kapasa, Kota Makassar'),
('7390182996642680', 'Rosmini Lubis', 'Wajo', '1981-10-07', 'L', 'Jl. Pendidikan No. 84, Desa Kapasa, Kota Makassar'),
('7390606555105172', 'Rosmini Hasanuddin', 'Maros', '1971-12-03', 'P', 'Jl. Pahlawan No. 31, Desa Kapasa, Kota Makassar'),
('7390714849261210', 'Nur Lubis', 'Maros', '1967-11-15', 'P', 'Jl. Merdeka No. 22, Desa Kapasa, Kota Makassar'),
('7390816510544846', 'Wati Nasution', 'Pinrang', '2008-10-11', 'L', 'Jl. Pendidikan No. 46, Desa Kapasa, Kota Makassar'),
('7392101488640195', 'Andi Pratama', 'Bulukumba', '1957-09-01', 'P', 'Jl. Pahlawan No. 92, Desa Kapasa, Kota Makassar'),
('7392432300098170', 'Nur Sahrul', 'Bulukumba', '1977-09-27', 'P', 'Jl. Pendidikan No. 145, Desa Kapasa, Kota Makassar'),
('7392717720939806', 'Nur Gunawan', 'Maros', '2003-12-14', 'P', 'Jl. Merdeka No. 70, Desa Kapasa, Kota Makassar'),
('7392845126841132', 'Maya Saputra', 'Sidrap', '2008-05-30', 'L', 'Lorong No. 108, Desa Kapasa, Kota Makassar'),
('7392901763404480', 'Irfan Mappa', 'Maros', '2007-02-04', 'P', 'Jl. Pahlawan No. 172, Desa Kapasa, Kota Makassar'),
('7393026322149131', 'Hartati Putra', 'Gowa', '1985-03-01', 'L', 'Lorong No. 196, Desa Kapasa, Kota Makassar'),
('7393451252042998', 'Hartati Pratama', 'Bone', '1977-10-06', 'P', 'Jl. Pahlawan No. 6, Desa Kapasa, Kota Makassar'),
('7393682814802091', 'Hasan Kusuma', 'Bone', '1995-04-16', 'P', 'Jl. Merdeka No. 162, Desa Kapasa, Kota Makassar'),
('7393722188333412', 'Lestari Wijaya', 'Bulukumba', '1973-09-06', 'P', 'Jl. Merdeka No. 13, Desa Kapasa, Kota Makassar'),
('7393940775257168', 'Ani Wijaya', 'Bone', '1986-11-24', 'P', 'Lorong No. 45, Desa Kapasa, Kota Makassar'),
('7395250107388053', 'Ahmad Wijaya', 'Makassar', '1976-01-25', 'P', 'Jl. Pahlawan No. 100, Desa Kapasa, Kota Makassar'),
('7395354654091819', 'Rahmat Bakri', 'Pinrang', '1960-05-24', 'L', 'Jl. Pendidikan No. 189, Desa Kapasa, Kota Makassar'),
('7395751497892136', 'Nur Setiawan', 'Bone', '1978-10-27', 'P', 'Jl. Poros No. 114, Desa Kapasa, Kota Makassar'),
('7395786355919355', 'Andi Tahir', 'Bulukumba', '2003-12-17', 'L', 'Lorong No. 42, Desa Kapasa, Kota Makassar'),
('7395989490364827', 'Budi Tahir', 'Makassar', '1955-07-25', 'L', 'Jl. Poros No. 196, Desa Kapasa, Kota Makassar'),
('7396045581562610', 'Sri Wijaya', 'Bone', '2007-08-25', 'P', 'Jl. Merdeka No. 132, Desa Kapasa, Kota Makassar'),
('7396111162525716', 'Dewi Saputra', 'Gowa', '1966-05-20', 'P', 'Jl. Poros No. 53, Desa Kapasa, Kota Makassar'),
('7396587917972530', 'Budi Gunawan', 'Takalar', '1981-02-24', 'L', 'Jl. Pahlawan No. 64, Desa Kapasa, Kota Makassar'),
('7396849346650720', 'Budi Hasanuddin', 'Pinrang', '1992-02-16', 'L', 'Jl. Sultan Hasanuddin No. 163, Desa Kapasa, Kota Makassar'),
('7396981002253726', 'Dewi Bakri', 'Bone', '1996-06-22', 'P', 'Jl. Pahlawan No. 53, Desa Kapasa, Kota Makassar'),
('7398332149669495', 'Yusuf Tahir', 'Pinrang', '2007-08-11', 'L', 'Jl. Pendidikan No. 119, Desa Kapasa, Kota Makassar'),
('7398975750034794', 'Nur Tahir', 'Takalar', '1976-07-14', 'P', 'Jl. Pendidikan No. 161, Desa Kapasa, Kota Makassar'),
('7399144325548920', 'Yusuf Gunawan', 'Maros', '1984-03-23', 'L', 'Jl. Pendidikan No. 176, Desa Kapasa, Kota Makassar');

-- --------------------------------------------------------

--
-- Table structure for table `penyaluran`
--

CREATE TABLE `penyaluran` (
  `id` int(11) NOT NULL,
  `pangkalan_id` int(11) NOT NULL,
  `nik` char(16) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyaluran`
--

INSERT INTO `penyaluran` (`id`, `pangkalan_id`, `nik`, `jumlah`, `tanggal`, `waktu`, `catatan`) VALUES
(1, 1, '7362061554985398', 1, '2026-12-10', '15:21:59', 'Pembelian LPJ 3Kg oleh konsumen'),
(2, 1, '7362061554985398', 1, '2026-12-10', '14:44:52', 'Pembelian LPJ 3Kg oleh konsumen'),
(3, 1, '7362061554985398', 3, '2026-12-10', '14:46:00', ''),
(4, 1, '7362061554985398', 3, '2026-12-10', '14:50:00', ''),
(5, 1, NULL, 16, '2026-12-10', '14:50:00', ''),
(6, 1, '7362061554985398', 6, '2026-12-10', '14:52:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `provinsi`
--

CREATE TABLE `provinsi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `provinsi`
--

INSERT INTO `provinsi` (`id`, `nama`) VALUES
(1, 'Sulawesi Selatan');

-- --------------------------------------------------------

--
-- Table structure for table `stok_log`
--

CREATE TABLE `stok_log` (
  `id` int(11) NOT NULL,
  `pangkalan_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stok_log`
--

INSERT INTO `stok_log` (`id`, `pangkalan_id`, `jumlah`, `keterangan`, `created_at`) VALUES
(1, 1, 30, 'Penambahan stok oleh admin', '2026-12-10 08:21:29'),
(2, 1, -1, 'Penyaluran ke konsumen NIK 7362061554985398', '2026-12-10 08:21:59'),
(3, 1, -1, 'Penyaluran ke konsumen NIK 7362061554985398', '2026-12-10 07:44:52'),
(4, 1, -3, 'Penyaluran ke konsumen', '2026-12-10 07:50:05'),
(5, 1, -3, 'Penyaluran ke konsumen', '2026-12-10 07:50:36'),
(6, 1, -16, 'Penyaluran ke konsumen', '2026-12-10 07:52:55'),
(7, 1, -6, 'Penyaluran ke konsumen', '2026-12-10 07:53:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `role` enum('admin','admin2','pangkalan','instansi') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$u4dGXzWX10Jvc4xG0KH0z.KsxLhnTmz4F9rn5xqpzQgShI9DR4vnm', 'Admin Pengguna', 'admin', '2026-12-04 03:56:42'),
(2, 'admin2', '$2y$10$pnARDaoCawwRbW/cODM77uAG8owSvk0DrPLZ937BZ1ZO9rCQk.y7m', 'Admin Stok & Rekap', 'admin2', '2026-12-04 03:56:42'),
(5, 'pangkalan1', '$2y$10$BfMCc/RR21WzyhD8rE9hD.bNPmEQNECNsvWSe4nulyaa7eWtL81lG', 'Budi', 'pangkalan', '2026-12-04 06:44:42'),
(6, 'instansi', '$2y$10$4cnJHEfzQT/edf8pjGCv7Op3HVoaeg4toqSQRJxOAkZOwiBPibu7m', 'Sinta', 'instansi', '2026-12-04 06:45:22'),
(9, 'instansi_kab1', '$2y$10$gOKa4Lopv/NZHIL4RpyfHe6GX505CdLbnn/7akLPKOByUlrP2SkFi', 'Instansi2', 'instansi', '2026-12-04 07:06:34'),
(10, 'pk_1_2', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Yusuf Putra', 'pangkalan', '2026-12-04 07:06:34'),
(11, 'pk_1_3', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Syamsul Mappa', 'pangkalan', '2026-12-04 07:06:34'),
(12, 'pk_1_4', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Nur Rahman', 'pangkalan', '2026-12-04 07:06:34'),
(13, 'pk_1_5', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Maya Mappa', 'pangkalan', '2026-12-04 07:06:34'),
(14, 'pk_1_6', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Agus Gunawan', 'pangkalan', '2026-12-04 07:06:34'),
(15, 'pk_1_7', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Siti Sahrul', 'pangkalan', '2026-12-04 07:06:34'),
(16, 'pk_1_8', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Agus Sahrul', 'pangkalan', '2026-12-04 07:06:34'),
(17, 'pk_1_9', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Taufik Tahir', 'pangkalan', '2026-12-04 07:06:34'),
(18, 'pk_1_10', '$2y$10$hCFLkWi.KYpf2tI440lACeSxRRrnCtBJKqwjJxDdWGCCfRiJ3FW5a', 'Ilham Tahir', 'pangkalan', '2026-12-04 07:06:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `desa`
--
ALTER TABLE `desa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kecamatan_id` (`kecamatan_id`);

--
-- Indexes for table `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provinsi_id` (`provinsi_id`);

--
-- Indexes for table `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kabupaten_id` (`kabupaten_id`);

--
-- Indexes for table `konsumen_lpj`
--
ALTER TABLE `konsumen_lpj`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `didaftarkan_oleh` (`didaftarkan_oleh`);

--
-- Indexes for table `pangkalan`
--
ALTER TABLE `pangkalan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `uq_pangkalan_desa_nomor` (`desa_id`,`nomor_pangkalan`);

--
-- Indexes for table `pasokan`
--
ALTER TABLE `pasokan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pasokan_status` (`pangkalan_id`,`status`),
  ADD KEY `dibuat_oleh` (`dibuat_oleh`);

--
-- Indexes for table `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `penyaluran`
--
ALTER TABLE `penyaluran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_penyaluran_tanggal` (`tanggal`),
  ADD KEY `idx_penyaluran_nik` (`nik`),
  ADD KEY `pangkalan_id` (`pangkalan_id`);

--
-- Indexes for table `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stok_log`
--
ALTER TABLE `stok_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pangkalan_id` (`pangkalan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `desa`
--
ALTER TABLE `desa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kabupaten`
--
ALTER TABLE `kabupaten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kecamatan`
--
ALTER TABLE `kecamatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pangkalan`
--
ALTER TABLE `pangkalan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pasokan`
--
ALTER TABLE `pasokan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `penyaluran`
--
ALTER TABLE `penyaluran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stok_log`
--
ALTER TABLE `stok_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `desa`
--
ALTER TABLE `desa`
  ADD CONSTRAINT `desa_ibfk_1` FOREIGN KEY (`kecamatan_id`) REFERENCES `kecamatan` (`id`);

--
-- Constraints for table `kabupaten`
--
ALTER TABLE `kabupaten`
  ADD CONSTRAINT `kabupaten_ibfk_1` FOREIGN KEY (`provinsi_id`) REFERENCES `provinsi` (`id`);

--
-- Constraints for table `kecamatan`
--
ALTER TABLE `kecamatan`
  ADD CONSTRAINT `kecamatan_ibfk_1` FOREIGN KEY (`kabupaten_id`) REFERENCES `kabupaten` (`id`);

--
-- Constraints for table `konsumen_lpj`
--
ALTER TABLE `konsumen_lpj`
  ADD CONSTRAINT `konsumen_lpj_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE,
  ADD CONSTRAINT `konsumen_lpj_ibfk_2` FOREIGN KEY (`didaftarkan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pangkalan`
--
ALTER TABLE `pangkalan`
  ADD CONSTRAINT `pangkalan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pangkalan_ibfk_2` FOREIGN KEY (`desa_id`) REFERENCES `desa` (`id`);

--
-- Constraints for table `pasokan`
--
ALTER TABLE `pasokan`
  ADD CONSTRAINT `pasokan_ibfk_1` FOREIGN KEY (`pangkalan_id`) REFERENCES `pangkalan` (`id`),
  ADD CONSTRAINT `pasokan_ibfk_2` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `penyaluran`
--
ALTER TABLE `penyaluran`
  ADD CONSTRAINT `penyaluran_ibfk_1` FOREIGN KEY (`pangkalan_id`) REFERENCES `pangkalan` (`id`),
  ADD CONSTRAINT `penyaluran_ibfk_2` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`);

--
-- Constraints for table `stok_log`
--
ALTER TABLE `stok_log`
  ADD CONSTRAINT `stok_log_ibfk_1` FOREIGN KEY (`pangkalan_id`) REFERENCES `pangkalan` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
