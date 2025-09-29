CREATE DATABASE IF NOT EXISTS peluqueria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE peluqueria;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellidos VARCHAR(150) NOT NULL,
  telefono VARCHAR(30),
  email VARCHAR(150),
  direccion VARCHAR(255),
  fecha_nacimiento DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE UNIQUE INDEX ux_clientes_email ON clientes (email);
CREATE UNIQUE INDEX ux_clientes_telefono ON clientes (telefono);