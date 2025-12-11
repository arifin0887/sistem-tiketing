-- Migration: 001_create_events.sql
-- Buat tabel `events` untuk aplikasi tiket-uk
-- Charset utf8mb4, engine InnoDB

CREATE TABLE IF NOT EXISTS `events` (
  `id_event` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_event` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL DEFAULT 'Umum',
  `lokasi` VARCHAR(255) NOT NULL,
  `alamat` TEXT DEFAULT NULL,
  `tanggal_event` DATE NOT NULL,
  `waktu_event` TIME DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `harga` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  `penyelenggara` VARCHAR(150) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_event`),
  INDEX `idx_status` (`status`),
  INDEX `idx_tanggal` (`tanggal_event`),
  INDEX `idx_penyelenggara` (`penyelenggara`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contoh: jalankan di PowerShell (sesuaikan user/password dan database)
-- mysql -u root -p event_tiket < migrations/001_create_events.sql
