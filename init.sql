-- ============================================
--  Este archivo se ejecuta automáticamente
--  cuando Docker levanta el contenedor MySQL
--  por primera vez
-- ============================================

USE viajes;

-- Tabla clientes
CREATE TABLE IF NOT EXISTS clientes (
    id           INT          NOT NULL,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20),
    address      VARCHAR(200),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla viajes
CREATE TABLE IF NOT EXISTS viajes (
    id          INT           NOT NULL,
    client_id   INT           NOT NULL,
    destination VARCHAR(150)  NOT NULL,
    date        DATE          NOT NULL,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    state       ENUM('Activo','Pendiente','Cancelado') NOT NULL DEFAULT 'Pendiente',
    PRIMARY KEY (id),
    FOREIGN KEY (client_id) REFERENCES clientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de ejemplo
INSERT IGNORE INTO clientes (id, name, email, phone_number, address) VALUES
(1, 'Juan Pérez',    'juan@email.com',   '3001234567', 'Calle 1 #2-3, Pasto'),
(2, 'María López',   'maria@email.com',  '3109876543', 'Carrera 5 #10-20, Pasto'),
(3, 'Pedro Gómez',   'pedro@email.com',  '3205555555', 'Av. Los Andes #15, Pasto'),
(4, 'Ana Martínez',  'ana@email.com',    '3154444444', 'Calle 8 #3-5, Pasto');

INSERT IGNORE INTO viajes (id, client_id, destination, date, price, state) VALUES
(1, 1, 'Cartagena, Colombia',     '2025-03-15', 850000,  'Activo'),
(2, 2, 'Medellín, Colombia',      '2025-04-01', 620000,  'Pendiente'),
(3, 3, 'San Andrés, Colombia',    '2025-05-10', 1200000, 'Activo'),
(4, 1, 'Bogotá, Colombia',        '2025-02-20', 430000,  'Cancelado'),
(5, 4, 'Santa Marta, Colombia',   '2025-06-05', 750000,  'Pendiente');