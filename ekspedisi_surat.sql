USE ekspedisi_surat;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin','user') NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('user1', MD5('user123'), 'user'),
('user2', MD5('user123'), 'user'),
('user3', MD5('user123'), 'user');

CREATE TABLE surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pengirim VARCHAR(20),
    id_penerima VARCHAR(20),
    jenis_surat VARCHAR(50),
    deskripsi TEXT,
    tanggal_kirim DATE,
    tanggal_diterima DATE,
    ttd VARCHAR(100),
    status ENUM('Pending','Sudah Ditandatangani') DEFAULT 'Pending'
);

INSERT INTO surat 
(id_pengirim,id_penerima,jenis_surat,deskripsi,tanggal_kirim,tanggal_diterima,ttd,status)
VALUES
('220170133','220170125','aaaaa','bbbbbbb','2025-10-14','2025-10-15','ttd.png','Sudah Ditandatangani'),
('220170133','220170125','aaaaa','bbbbbbb','2025-10-14',NULL,NULL,'Pending');
