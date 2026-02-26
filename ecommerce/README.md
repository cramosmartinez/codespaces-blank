# 🛒 Ecommerce PHP - Tienda Online

Ecommerce completo desarrollado en PHP puro (sin frameworks) con PostgreSQL.

## Características

- **PHP 8+** sin frameworks
- **PostgreSQL** como base de datos
- **Arquitectura MVC** simple y modular
- **API REST** con endpoints JSON
- **Seguridad**: password_hash(), prepared statements, validación
- **Responsive**: diseño adaptable a móviles
- **Panel Admin**: gestión completa de productos, categorías y pedidos

## Estructura del Proyecto

```
/ecommerce
├── app/
│   ├── controllers/     # Controladores MVC
│   ├── models/          # Modelos de datos (PDO)
│   └── views/           # Vistas PHP (templates)
│       ├── layouts/     # Layouts (main, admin)
│       ├── productos/   # Vistas de productos
│       ├── carrito/     # Vistas del carrito
│       ├── usuarios/    # Login, registro, perfil
│       ├── pedidos/     # Checkout, historial
│       └── admin/       # Panel de administración
├── api/                 # API REST (JSON)
│   ├── productos.php
│   ├── pedidos.php
│   └── clientes.php
├── config/
│   ├── app.php          # Configuración general
│   └── database.php     # Conexión PostgreSQL (PDO)
├── public/              # Document root
│   ├── index.php        # Front controller + router
│   ├── css/
│   ├── js/
│   └── uploads/
├── sql/
│   └── schema.sql       # Schema + datos de ejemplo
└── README.md
```

## Instalación en GitHub Codespaces

### 1. Instalar PostgreSQL

```bash
sudo apt-get update
sudo apt-get install -y postgresql postgresql-client
sudo service postgresql start
```

### 2. Configurar la base de datos

```bash
sudo -u postgres psql -c "ALTER USER postgres PASSWORD 'postgres';"
sudo -u postgres createdb ecommerce
sudo -u postgres psql ecommerce < sql/schema.sql
```

### 3. Instalar PHP y extensión PostgreSQL

```bash
sudo apt-get install -y php php-pgsql php-mbstring
```

### 4. Iniciar el servidor

```bash
cd ecommerce
php -S localhost:8000 -t public
```

### 5. Abrir en el navegador

Ir a: `http://localhost:8000`

## Credenciales por defecto

### Admin
- **Email:** admin@ecommerce.com
- **Password:** admin123

## API REST

### Productos

```bash
# Listar productos
GET /api/productos

# Producto por ID
GET /api/productos/1

# Buscar
GET /api/productos?q=laptop

# Filtrar por categoría
GET /api/productos?categoria=1

# Paginación
GET /api/productos?page=1&per_page=12
```

### Pedidos

```bash
# Obtener pedido
GET /api/pedidos/1

# Crear pedido
POST /api/pedidos
Content-Type: application/json

{
  "usuario_id": 1,
  "direccion": "Calle 123, Ciudad",
  "items": [
    {"producto_id": 1, "cantidad": 2},
    {"producto_id": 3, "cantidad": 1}
  ]
}
```

### Clientes

```bash
# Obtener cliente
GET /api/clientes/1

# Registrar cliente
POST /api/clientes
Content-Type: application/json

{
  "nombre": "Juan Pérez",
  "email": "juan@email.com",
  "password": "miPassword123"
}
```

## Funcionalidades

### Tienda
- Listado de productos con paginación
- Detalle de producto
- Búsqueda por nombre/descripción
- Filtro por categorías

### Carrito
- Agregar productos
- Actualizar cantidades
- Eliminar productos
- Ver total en tiempo real

### Usuarios
- Registro con validación
- Login/Logout
- Perfil editable

### Pedidos
- Checkout completo
- Historial de pedidos
- Detalle de cada pedido

### Admin (`/admin/dashboard`)
- Dashboard con estadísticas
- CRUD completo de productos
- CRUD de categorías
- Gestión de pedidos (cambiar estado)

## Seguridad

- Contraseñas hasheadas con `password_hash()` (bcrypt)
- Verificación con `password_verify()`
- Prepared statements en todas las queries (PDO)
- Sanitización de inputs con `htmlspecialchars()` y `filter_var()`
- Control de acceso por roles (cliente/admin)

## Integración con APIs Externas

El proyecto está preparado para integrarse con cualquier backend mediante la API REST.
Los endpoints devuelven JSON estándar con CORS habilitado.

### Ejemplo con WordPress

```php
// Desde WordPress, consumir la API:
$response = wp_remote_get('https://tu-ecommerce.com/api/productos');
$productos = json_decode(wp_remote_retrieve_body($response), true);
```

## Tecnologías

- PHP 8+
- PostgreSQL
- PDO
- HTML5 / CSS3
- JavaScript vanilla
- Arquitectura MVC

## Licencia

MIT
