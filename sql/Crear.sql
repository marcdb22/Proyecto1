-- 1. Borrar y crear la base de datos
IF EXISTS (SELECT * FROM sys.databases WHERE name = 'reservasdeportivas')
BEGIN
    DROP DATABASE reservasdeportivas;
END
CREATE DATABASE reservasdeportivas;
GO

USE reservasdeportivas;
GO

-- 2. Tabla Usuarios
CREATE TABLE Usuarios (
    id_usuario INT IDENTITY(1,1) PRIMARY KEY, -- Se cambia AUTO_INCREMENT por IDENTITY
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    fecha_registro DATETIME DEFAULT GETDATE() -- Se cambia TIMESTAMP por DATETIME
);

-- 3. Tabla pistas
CREATE TABLE pistas (
    id_pista INT IDENTITY(1,1) PRIMARY KEY,
    nombre_pista VARCHAR(50) NOT NULL,
    tipo_deporte VARCHAR(30),
    precio_hora DECIMAL(10, 2) NOT NULL,
    esta_activa BIT DEFAULT 1 -- En SQL Server se usa BIT en lugar de BOOLEAN
);

CREATE TABLE Reservas (
        id INT PRIMARY KEY IDENTITY(1,1),
        username VARCHAR(50),
        pista_code VARCHAR(20),
        fecha_reserva DATETIME DEFAULT GETDATE()
    );
GO
