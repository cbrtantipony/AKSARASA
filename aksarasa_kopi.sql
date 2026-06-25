CREATE TABLE IF NOT EXISTS `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `ukuran` varchar(50) NOT NULL,
  `harga` varchar(50) NOT NULL,
  `gambar` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=4;

-- Data Awal untuk Aksarasa Kopi
INSERT INTO `produk` (`id`, `nama`, `kategori`, `ukuran`, `harga`, `gambar`) VALUES
(1, 'Biji Kopi Arabika Gayo (Beans)', 'Biji Kopi / Beans', '250gr', 'Rp 85.000', 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=400'),
(2, 'Kopi Bubuk Robusta Temanggung', 'Kopi Bubuk', '500gr', 'Rp 45.000', 'https://images.unsplash.com/photo-1606791422814-a3417941db99?q=80&w=400'),
(3, 'Gula Aren Latte (Literan)', 'Kopi Literan', '1 Liter', 'Rp 75.000', 'https://images.unsplash.com/photo-1513530534585-c7b1394c6d51?q=80&w=400');