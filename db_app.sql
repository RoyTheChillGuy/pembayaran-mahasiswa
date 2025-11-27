-- Membuat database db_app
CREATE DATABASE IF NOT EXISTS db_app;
USE db_app;

-- Tabel tb_mahasiswa
CREATE TABLE tb_mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL UNIQUE,
    semester INT NOT NULL
);

-- Tabel tb_pembayaran
CREATE TABLE tb_pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL,
    pembayaran INT NOT NULL,
    keterangan VARCHAR(255),
    tgl_bayar DATE NOT NULL,
    FOREIGN KEY (nim) REFERENCES tb_mahasiswa(nim) ON DELETE CASCADE
);

-- Tabel tb_users
CREATE TABLE tb_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    level VARCHAR(20) NOT NULL
);

-- Insert data contoh untuk tb_users (password dalam plain text, sebaiknya hash di aplikasi)
INSERT INTO tb_users (username, password, nama, level) VALUES
('admin', 'admin123', 'Administrator', 'superadmin'),
('operator', 'op123', 'Operator', 'operator');

-- Insert data contoh untuk tb_mahasiswa
INSERT INTO tb_mahasiswa (nama, nim, semester) VALUES
('John Doe', '12345678', 1),
('Jane Smith', '87654321', 2);
