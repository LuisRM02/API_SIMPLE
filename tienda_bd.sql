CREATE DATABASE tienda_bd;
USE tienda_bd;
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO productos (nombre, descripcion, precio, cantidad)
VALUES 
('Camiseta', 'Camiseta de algodón, talla M', 19.99, 100),
('Pantalón', 'Pantalón de mezclilla, talla L', 39.99, 50),
('Zapatos', 'Zapatos deportivos, talla 42', 59.99, 75),
('Gorra', 'Gorra de béisbol', 14.99, 200);
