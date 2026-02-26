-- =============================================
-- Ecommerce PHP - Schema PostgreSQL
-- =============================================

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'cliente', -- 'cliente' o 'admin'
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio NUMERIC(10,2) NOT NULL DEFAULT 0,
    stock INTEGER NOT NULL DEFAULT 0,
    imagen VARCHAR(255) DEFAULT 'default.jpg',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla relación producto-categoría (muchos a muchos)
CREATE TABLE IF NOT EXISTS producto_categoria (
    producto_id INTEGER REFERENCES productos(id) ON DELETE CASCADE,
    categoria_id INTEGER REFERENCES categorias(id) ON DELETE CASCADE,
    PRIMARY KEY (producto_id, categoria_id)
);

-- Tabla de carrito
CREATE TABLE IF NOT EXISTS carrito (
    id SERIAL PRIMARY KEY,
    usuario_id INTEGER REFERENCES usuarios(id) ON DELETE CASCADE,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de items del carrito
CREATE TABLE IF NOT EXISTS carrito_items (
    id SERIAL PRIMARY KEY,
    carrito_id INTEGER REFERENCES carrito(id) ON DELETE CASCADE,
    producto_id INTEGER REFERENCES productos(id) ON DELETE CASCADE,
    cantidad INTEGER NOT NULL DEFAULT 1
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id SERIAL PRIMARY KEY,
    usuario_id INTEGER REFERENCES usuarios(id) ON DELETE SET NULL,
    total NUMERIC(10,2) NOT NULL DEFAULT 0,
    estado VARCHAR(30) DEFAULT 'pendiente', -- pendiente, procesando, enviado, entregado, cancelado
    direccion TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de items del pedido
CREATE TABLE IF NOT EXISTS pedido_items (
    id SERIAL PRIMARY KEY,
    pedido_id INTEGER REFERENCES pedidos(id) ON DELETE CASCADE,
    producto_id INTEGER REFERENCES productos(id) ON DELETE SET NULL,
    cantidad INTEGER NOT NULL DEFAULT 1,
    precio NUMERIC(10,2) NOT NULL DEFAULT 0
);

-- =============================================
-- Índices para rendimiento
-- =============================================
CREATE INDEX IF NOT EXISTS idx_productos_activo ON productos(activo);
CREATE INDEX IF NOT EXISTS idx_productos_nombre ON productos(nombre);
CREATE INDEX IF NOT EXISTS idx_pedidos_usuario ON pedidos(usuario_id);
CREATE INDEX IF NOT EXISTS idx_carrito_usuario ON carrito(usuario_id);

-- =============================================
-- Datos de ejemplo
-- =============================================

-- Admin por defecto (password: admin123)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin', 'admin@ecommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON CONFLICT (email) DO NOTHING;

-- Categorías de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES
('Electrónica', 'Dispositivos electrónicos y gadgets'),
('Ropa', 'Moda y vestimenta'),
('Hogar', 'Artículos para el hogar'),
('Deportes', 'Equipamiento deportivo'),
('Libros', 'Libros y publicaciones')
ON CONFLICT DO NOTHING;

-- Productos de ejemplo
INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES
('Laptop Pro 15"', 'Laptop de alto rendimiento con 16GB RAM y 512GB SSD', 1299.99, 25, 'laptop.jpg'),
('Auriculares Bluetooth', 'Auriculares inalámbricos con cancelación de ruido', 89.99, 100, 'auriculares.jpg'),
('Camiseta Premium', 'Camiseta de algodón orgánico 100%', 29.99, 200, 'camiseta.jpg'),
('Zapatillas Running', 'Zapatillas deportivas ultraligeras', 119.99, 75, 'zapatillas.jpg'),
('Lámpara LED Smart', 'Lámpara inteligente RGB con WiFi', 45.99, 150, 'lampara.jpg'),
('Mochila Urban', 'Mochila resistente al agua 30L', 59.99, 80, 'mochila.jpg'),
('Smartwatch X1', 'Reloj inteligente con monitor cardíaco', 199.99, 40, 'smartwatch.jpg'),
('Libro: PHP Avanzado', 'Guía completa de PHP moderno', 34.99, 300, 'libro-php.jpg'),
('Teclado Mecánico', 'Teclado mecánico RGB switches blue', 79.99, 60, 'teclado.jpg'),
('Monitor 27" 4K', 'Monitor IPS 4K HDR para profesionales', 449.99, 30, 'monitor.jpg')
ON CONFLICT DO NOTHING;

-- Relaciones producto-categoría
INSERT INTO producto_categoria (producto_id, categoria_id) VALUES
(1, 1), (2, 1), (3, 2), (4, 4), (5, 3),
(6, 4), (7, 1), (8, 5), (9, 1), (10, 1)
ON CONFLICT DO NOTHING;
