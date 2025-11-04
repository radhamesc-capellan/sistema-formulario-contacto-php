-- Base de datos: formulario_contacto
-- Este script inicializa las tablas necesarias para el sistema de contacto

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

USE formulario_contacto;

-- Tabla de mensajes de contacto
CREATE TABLE IF NOT EXISTS mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fecha (fecha_envio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de usuarios administradores
CREATE TABLE IF NOT EXISTS usuarios_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuario administrador por defecto
-- Usuario: admin, Contraseña: 1234
INSERT INTO usuarios_admin (usuario, contrasena) 
VALUES ('admin', '$2y$10$2vROCtPqcMDkvIlOjgYqEumJAuLhS2otU8PdXkR5dmtssCUZhEHP.')
ON DUPLICATE KEY UPDATE usuario = usuario;

-- Insertar algunos mensajes de ejemplo (opcional)
INSERT INTO mensajes (nombre, correo, mensaje) VALUES
('Juan Pérez', 'juan@ejemplo.com', 'Hola, me gustaría obtener más información sobre sus servicios.'),
('María García', 'maria@ejemplo.com', '¿Tienen disponibilidad para una consulta el próximo mes?'),
('Carlos Rodríguez', 'carlos@ejemplo.com', 'Excelente servicio, muchas gracias por su atención.')
ON DUPLICATE KEY UPDATE id = id;
