CREATE DATABASE ujian_nama;
USE ujian_nama;

CREATE TABLE jenis_barang (
    id_jenis_barang INT PRIMARY KEY,
    nama_jenis_barang VARCHAR(20)
);

CREATE TABLE barang (
    id_barang VARCHAR(10) PRIMARY KEY,
    nama_barang VARCHAR(30),
    harga_barang FLOAT,
    stok FLOAT,
    id_jenis_barang INT,

    FOREIGN KEY (id_jenis_barang) REFERENCES jenis_barang(id_jenis_barang)
);

INSERT INTO jenis_barang (id_jenis_barang, nama_jenis_barang) VALUES
(1, 'Elektronik'),
(2, 'Pakaian'),
(3, 'Makanan');

INSERT INTO barang (id_barang, nama_barang, harga_barang, stok, id_jenis_barang) VALUES
('B001', 'Laptop Asus', 8500000, 10, 1),
('B002', 'Kaos Polos', 75000, 50, 2),
('B003', 'Keripik Singkong', 15000, 100, 3);