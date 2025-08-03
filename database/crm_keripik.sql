-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 02 Agu 2025 pada 06.35
-- Versi Server: 10.1.8-MariaDB
-- PHP Version: 5.6.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crm_keripik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama`) VALUES
(1, 'admin', 'admin', 'Administrator');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `id_cart` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_keripik` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keripik`
--

CREATE TABLE `keripik` (
  `id_keripik` int(11) NOT NULL,
  `nama_keripik` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `komposisi` text NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `keripik`
--

INSERT INTO `keripik` (`id_keripik`, `nama_keripik`, `stok`, `harga`, `komposisi`, `deskripsi`, `gambar`) VALUES
(1, 'Ripik Pisang 250g', 27, 15000, '<p>Pisang, Minyak Goreng, Garam, Tepung</p>\r\n', '<p>cemilan yg enak untuk disantap saat bersantai ditemani kopi atau teh juga asik .diolah dan diproses dengan baik dan higienis pastinya anak anak juga dijamin suka ya ka.buruan di CO kak</p>\r\n', 'Dua-Putri_1611902419.png'),
(2, 'Pisang Salay 250g', 29, 20000, '<p>Pisang, Minyak Goreng, Garam, Tepung</p>\r\n', '<p>cemilan yg enak untuk disantap saat bersantai ditemani kopi atau teh juga asik .diolah dan diproses dengan baik dan higienis pastinya anak anak juga dijamin suka ya ka.buruan di CO kak</p>\r\n', 'Dua-Putri_1611906978.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ongkir`
--

CREATE TABLE `ongkir` (
  `id_ongkir` int(11) NOT NULL,
  `kota` varchar(100) NOT NULL,
  `tarif` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `ongkir`
--

INSERT INTO `ongkir` (`id_ongkir`, `kota`, `tarif`) VALUES
(1, 'Padang', 5000),
(2, 'Solok', 12000),
(3, 'Padang Panjang', 14000),
(4, 'Bukittinggi', 15000),
(5, 'Pesisir Selatan', 20000),
(6, 'Pasaman', 20000),
(7, 'Pasaman Barat', 24000),
(8, 'Sawahlunto', 14000),
(9, 'Sijunjung', 14000),
(10, 'Dharmasraya', 20000),
(11, 'Pekanbaru', 20000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembeli`
--

CREATE TABLE `pembeli` (
  `id_pembeli` int(11) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `jk` varchar(20) NOT NULL,
  `telp` varchar(13) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pembeli`
--

INSERT INTO `pembeli` (`id_pembeli`, `username`, `password`, `fullname`, `email`, `jk`, `telp`, `alamat`) VALUES
(12, 'aidil', 'aidil', 'aidil fitrawan', 'aidilfitrawan@yahoo.com', 'Laki-laki', '081371782438', 'jl pemancungan'),
(13, 'putra', 'putra', 'putra abdul', 'putraabdul@yahoo.com', 'Laki-laki', '0813726482', 'bukittinggi'),
(14, 'putri', 'putri', 'putri', 'putri@yahoo.com', 'Perempuan', '0813627483737', 'solok'),
(15, 'zaki', 'zaki', 'zaki', 'zaki@yahoo.com', 'Laki-laki', '08125362536', 'Pasaman');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` varchar(10) NOT NULL,
  `id_keripik` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_keripik`, `qty`, `harga`) VALUES
('DP00001', 2, 3, 24000),
('DP00002', 1, 1, 7000),
('DP00002', 2, 1, 8000),
('DP00003', 1, 1, 7000),
('DP00004', 2, 4, 32000),
('DP00005', 1, 1, 15000),
('DP00006', 2, 1, 20000),
('DP00007', 1, 1, 15000),
('DP00008', 2, 2, 40000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_pesanan` varchar(10) NOT NULL,
  `id_ongkir` int(11) NOT NULL,
  `tgl_pesan` date NOT NULL,
  `total` int(11) NOT NULL,
  `status` varchar(30) NOT NULL,
  `bukti` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pembeli`, `id_pesanan`, `id_ongkir`, `tgl_pesan`, `total`, `status`, `bukti`) VALUES
(17, 12, 'DP00005', 1, '2025-07-10', 20000, 'Selesai', 'Bukti-Transfer_1753688985.jpg'),
(18, 13, 'DP00006', 4, '2025-07-10', 35000, 'Selesai', 'Bukti-Transfer_1753689427.jpg'),
(19, 14, 'DP00007', 2, '2025-07-11', 27000, 'Selesai', 'Bukti-Transfer_1753689831.jpg'),
(20, 15, 'DP00008', 6, '2025-07-11', 60000, 'Selesai', 'Bukti-Transfer_1753689905.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id_cart`);

--
-- Indexes for table `keripik`
--
ALTER TABLE `keripik`
  ADD PRIMARY KEY (`id_keripik`);

--
-- Indexes for table `ongkir`
--
ALTER TABLE `ongkir`
  ADD PRIMARY KEY (`id_ongkir`);

--
-- Indexes for table `pembeli`
--
ALTER TABLE `pembeli`
  ADD PRIMARY KEY (`id_pembeli`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id_cart` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `keripik`
--
ALTER TABLE `keripik`
  MODIFY `id_keripik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `ongkir`
--
ALTER TABLE `ongkir`
  MODIFY `id_ongkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `pembeli`
--
ALTER TABLE `pembeli`
  MODIFY `id_pembeli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
