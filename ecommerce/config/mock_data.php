<?php
/**
 * Datos Mock para modo sin base de datos
 * Estos datos permiten ver la interfaz completa sin PostgreSQL
 */

class MockData
{
    /**
     * Productos de ejemplo
     */
    public static function productos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Laptop Pro 15"', 'descripcion' => 'Laptop de alto rendimiento con 16GB RAM y 512GB SSD. Procesador de última generación, pantalla retina.', 'precio' => 1299.99, 'stock' => 25, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-15 10:00:00'],
            ['id' => 2, 'nombre' => 'Auriculares Bluetooth', 'descripcion' => 'Auriculares inalámbricos con cancelación de ruido activa. Batería de 30 horas.', 'precio' => 89.99, 'stock' => 100, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-16 11:00:00'],
            ['id' => 3, 'nombre' => 'Camiseta Premium', 'descripcion' => 'Camiseta de algodón orgánico 100%. Disponible en varios colores.', 'precio' => 29.99, 'stock' => 200, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-17 12:00:00'],
            ['id' => 4, 'nombre' => 'Zapatillas Running', 'descripcion' => 'Zapatillas deportivas ultraligeras con amortiguación avanzada.', 'precio' => 119.99, 'stock' => 75, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-18 09:00:00'],
            ['id' => 5, 'nombre' => 'Lámpara LED Smart', 'descripcion' => 'Lámpara inteligente RGB con WiFi. Compatible con Alexa y Google Home.', 'precio' => 45.99, 'stock' => 150, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-19 14:00:00'],
            ['id' => 6, 'nombre' => 'Mochila Urban', 'descripcion' => 'Mochila resistente al agua 30L. Compartimento para laptop de 15".', 'precio' => 59.99, 'stock' => 80, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-20 10:30:00'],
            ['id' => 7, 'nombre' => 'Smartwatch X1', 'descripcion' => 'Reloj inteligente con monitor cardíaco, GPS y resistencia al agua.', 'precio' => 199.99, 'stock' => 40, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-21 08:00:00'],
            ['id' => 8, 'nombre' => 'Libro: PHP Avanzado', 'descripcion' => 'Guía completa de PHP moderno. Incluye patrones de diseño y mejores prácticas.', 'precio' => 34.99, 'stock' => 300, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-22 15:00:00'],
            ['id' => 9, 'nombre' => 'Teclado Mecánico', 'descripcion' => 'Teclado mecánico RGB con switches blue. N-key rollover.', 'precio' => 79.99, 'stock' => 60, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-23 11:30:00'],
            ['id' => 10, 'nombre' => 'Monitor 27" 4K', 'descripcion' => 'Monitor IPS 4K HDR para profesionales. 99% sRGB, USB-C.', 'precio' => 449.99, 'stock' => 30, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-24 09:00:00'],
            ['id' => 11, 'nombre' => 'Silla Ergonómica', 'descripcion' => 'Silla de oficina ergonómica con soporte lumbar ajustable.', 'precio' => 349.99, 'stock' => 20, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-25 13:00:00'],
            ['id' => 12, 'nombre' => 'Cargador Solar 20W', 'descripcion' => 'Cargador portátil con panel solar plegable. Ideal para senderismo.', 'precio' => 55.99, 'stock' => 90, 'imagen' => 'default.jpg', 'activo' => true, 'fecha_creacion' => '2026-01-26 16:00:00'],
        ];
    }

    /**
     * Categorías de ejemplo
     */
    public static function categorias(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Electrónica', 'descripcion' => 'Dispositivos electrónicos y gadgets', 'activo' => true],
            ['id' => 2, 'nombre' => 'Ropa', 'descripcion' => 'Moda y vestimenta', 'activo' => true],
            ['id' => 3, 'nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar', 'activo' => true],
            ['id' => 4, 'nombre' => 'Deportes', 'descripcion' => 'Equipamiento deportivo', 'activo' => true],
            ['id' => 5, 'nombre' => 'Libros', 'descripcion' => 'Libros y publicaciones', 'activo' => true],
        ];
    }

    /**
     * Relación producto-categoría
     */
    public static function productoCategorias(): array
    {
        return [
            1 => [1],      // Laptop -> Electrónica
            2 => [1],      // Auriculares -> Electrónica
            3 => [2],      // Camiseta -> Ropa
            4 => [4],      // Zapatillas -> Deportes
            5 => [3],      // Lámpara -> Hogar
            6 => [4],      // Mochila -> Deportes
            7 => [1],      // Smartwatch -> Electrónica
            8 => [5],      // Libro -> Libros
            9 => [1],      // Teclado -> Electrónica
            10 => [1],     // Monitor -> Electrónica
            11 => [3],     // Silla -> Hogar
            12 => [1, 4],  // Cargador -> Electrónica, Deportes
        ];
    }

    /**
     * Usuarios de ejemplo
     */
    public static function usuarios(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Admin', 'email' => 'admin@ecommerce.com', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'rol' => 'admin', 'fecha_registro' => '2026-01-01 00:00:00'],
            ['id' => 2, 'nombre' => 'Juan Pérez', 'email' => 'juan@email.com', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'rol' => 'cliente', 'fecha_registro' => '2026-01-10 10:00:00'],
            ['id' => 3, 'nombre' => 'María López', 'email' => 'maria@email.com', 'password' => password_hash('123456', PASSWORD_DEFAULT), 'rol' => 'cliente', 'fecha_registro' => '2026-02-05 14:00:00'],
        ];
    }

    /**
     * Pedidos de ejemplo
     */
    public static function pedidos(): array
    {
        return [
            ['id' => 1, 'usuario_id' => 2, 'total' => 1389.98, 'estado' => 'entregado', 'direccion' => 'Calle Principal 123, Ciudad', 'fecha' => '2026-02-10 10:00:00', 'usuario_nombre' => 'Juan Pérez', 'usuario_email' => 'juan@email.com'],
            ['id' => 2, 'usuario_id' => 3, 'total' => 149.98, 'estado' => 'enviado', 'direccion' => 'Av. Reforma 456, Ciudad', 'fecha' => '2026-02-15 14:30:00', 'usuario_nombre' => 'María López', 'usuario_email' => 'maria@email.com'],
            ['id' => 3, 'usuario_id' => 2, 'total' => 279.98, 'estado' => 'pendiente', 'direccion' => 'Calle Principal 123, Ciudad', 'fecha' => '2026-02-20 09:15:00', 'usuario_nombre' => 'Juan Pérez', 'usuario_email' => 'juan@email.com'],
            ['id' => 4, 'usuario_id' => 3, 'total' => 449.99, 'estado' => 'procesando', 'direccion' => 'Av. Reforma 456, Ciudad', 'fecha' => '2026-02-22 16:00:00', 'usuario_nombre' => 'María López', 'usuario_email' => 'maria@email.com'],
        ];
    }

    /**
     * Items de pedido de ejemplo
     */
    public static function pedidoItems(): array
    {
        return [
            1 => [
                ['id' => 1, 'pedido_id' => 1, 'producto_id' => 1, 'cantidad' => 1, 'precio' => 1299.99, 'nombre' => 'Laptop Pro 15"', 'imagen' => 'default.jpg'],
                ['id' => 2, 'pedido_id' => 1, 'producto_id' => 2, 'cantidad' => 1, 'precio' => 89.99, 'nombre' => 'Auriculares Bluetooth', 'imagen' => 'default.jpg'],
            ],
            2 => [
                ['id' => 3, 'pedido_id' => 2, 'producto_id' => 3, 'cantidad' => 2, 'precio' => 29.99, 'nombre' => 'Camiseta Premium', 'imagen' => 'default.jpg'],
                ['id' => 4, 'pedido_id' => 2, 'producto_id' => 2, 'cantidad' => 1, 'precio' => 89.99, 'nombre' => 'Auriculares Bluetooth', 'imagen' => 'default.jpg'],
            ],
            3 => [
                ['id' => 5, 'pedido_id' => 3, 'producto_id' => 7, 'cantidad' => 1, 'precio' => 199.99, 'nombre' => 'Smartwatch X1', 'imagen' => 'default.jpg'],
                ['id' => 6, 'pedido_id' => 3, 'producto_id' => 9, 'cantidad' => 1, 'precio' => 79.99, 'nombre' => 'Teclado Mecánico', 'imagen' => 'default.jpg'],
            ],
            4 => [
                ['id' => 7, 'pedido_id' => 4, 'producto_id' => 10, 'cantidad' => 1, 'precio' => 449.99, 'nombre' => 'Monitor 27" 4K', 'imagen' => 'default.jpg'],
            ],
        ];
    }

    /**
     * Carrito de ejemplo (simulado en sesión)
     */
    public static function carritoItems(): array
    {
        return [
            ['id' => 1, 'carrito_id' => 1, 'producto_id' => 2, 'cantidad' => 2, 'nombre' => 'Auriculares Bluetooth', 'precio' => 89.99, 'imagen' => 'default.jpg', 'stock' => 100, 'subtotal' => 179.98],
            ['id' => 2, 'carrito_id' => 1, 'producto_id' => 5, 'cantidad' => 1, 'nombre' => 'Lámpara LED Smart', 'precio' => 45.99, 'imagen' => 'default.jpg', 'stock' => 150, 'subtotal' => 45.99],
            ['id' => 3, 'carrito_id' => 1, 'producto_id' => 9, 'cantidad' => 1, 'nombre' => 'Teclado Mecánico', 'precio' => 79.99, 'imagen' => 'default.jpg', 'stock' => 60, 'subtotal' => 79.99],
        ];
    }
}
