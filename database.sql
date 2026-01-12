CREATE DATABASE arsip;
USE arsip;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi_kategori TEXT
);

CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul_buku VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun_terbit INT NOT NULL,
    id_kategori INT,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

INSERT INTO kategori (nama_kategori, deskripsi_kategori)
VALUES 
('Teknologi', 'Buku teknologi dan komputer'),
('Pendidikan', 'Buku pendidikan'),
('Umum', 'Buku umum');