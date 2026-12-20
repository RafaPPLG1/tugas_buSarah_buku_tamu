CREATE DATABASE IF NOT EXISTS app_bukutamu;
USE app_bukutamu;

CREATE TABLE buku_tamu (id_tamu varchar(5) PRIMARY KEY, tanggal date NOT NULL, nama_tamu varchar(255) NOT NULL, alamat text NOT NULL, no_hp varchar(13) NOT NULL, bertemu varchar(255) NOT NULL, kepentingan varchar(255) NOT NULL, gambar varchar(255) NOT NULL);
CREATE TABLE users (id_user varchar(5) PRIMARY KEY, username varchar(255) NOT NULL, password varchar(255) NOT NULL, user_role enum('admin','operator') NOT NULL);
