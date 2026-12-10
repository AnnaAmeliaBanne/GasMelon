-- Peran admin dipisah menjadi dua: admin (pengguna) dan admin2 (stok & laporan)
ALTER TABLE users MODIFY role ENUM('admin','admin2','pangkalan','instansi') NOT NULL;

-- Pengiriman tabung yang harus dikonfirmasi pangkalan
CREATE TABLE IF NOT EXISTS pasokan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pangkalan_id INT NOT NULL,
  jumlah INT NOT NULL,
  jumlah_diterima INT NULL,
  status ENUM('menunggu','diterima','selisih') NOT NULL DEFAULT 'menunggu',
  tanggal_kirim DATE NOT NULL,
  tanggal_terima DATETIME NULL,
  catatan VARCHAR(255) NULL,
  dibuat_oleh INT NULL,
  INDEX idx_pasokan_status (pangkalan_id, status),
  FOREIGN KEY (pangkalan_id) REFERENCES pangkalan(id)
) ENGINE=InnoDB;