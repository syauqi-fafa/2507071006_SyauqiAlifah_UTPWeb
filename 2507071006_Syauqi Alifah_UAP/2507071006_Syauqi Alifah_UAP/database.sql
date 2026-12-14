CREATE DATABASE IF NOT EXISTS db_uap_simevent;
USE db_uap_simevent;

DROP TABLE IF EXISTS peserta_event;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id       INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama     VARCHAR(50)  NOT NULL UNIQUE,
    email    VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE peserta_event (
    id             INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kode_tiket     VARCHAR(20)  NOT NULL,
    nama_peserta   VARCHAR(100) NOT NULL,
    instansi       VARCHAR(100) NOT NULL,
    jumlah_tiket   INT          NOT NULL,
    jenis_peserta  VARCHAR(30)  NOT NULL,
    fasilitas      VARCHAR(150) DEFAULT NULL,
    tanggal_daftar DATE         NOT NULL,
    jam_sesi       TIME         NOT NULL,
    created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES
('EVT-VIP-01', 'Andi Saputra',   'Universitas Lampung',            1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop', '2026-12-10', '08:00:00'),
('EVT-REG-02', 'Siti Rahmawati', 'Institut Teknologi Sumatera',    2, 'Mahasiswa', 'Modul Workshop, Makan Siang',      '2026-12-10', '09:30:00'),
('EVT-REG-03', 'Budi Santoso',   'Umum / Non-Kampus',              1, 'Umum',      'Sertifikat Cetak',                 '2026-12-11', '13:00:00'),
('EVT-VIP-04', 'Dewi Lestari',   'Universitas Bandar Lampung',     3, 'Umum',      'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-11', '13:30:00');
