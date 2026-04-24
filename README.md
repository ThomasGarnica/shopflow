# Shopflow — Sistema de Punto de Venta y Flujo de Caja

Sistema ERP orientado a pequeños negocios y tiendas de barrio. Permite gestionar ventas, compras, ingresos, egresos y el flujo de caja diario desde una interfaz web centralizada.

Desarrollado como proyecto de titulación de la carrera Programador y Analista de Sistemas.

---

## Características

- **Ventas** — Registro de ventas con detalle de productos, tipo de pago y comprobante
- **Compras** — Control de compras a proveedores con detalle de productos
- **Flujo de caja diario** — Saldo inicial, ingresos, egresos, ventas y compras del día en tiempo real
- **Gestión de productos** — Catálogo con categorías, bodega y stock
- **Clientes y proveedores** — ABM completo con datos de contacto
- **Trabajadores y usuarios** — Control de acceso por roles
- **Autenticación** — Sistema de login con filtro de rutas protegidas

---

## Stack tecnológico

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.1+ / CodeIgniter 4 |
| Base de datos | MySQL (utf8_spanish2_ci) |
| Frontend | Bootstrap 5, HTML, CSS, JavaScript |
| Arquitectura | MVC |

---

## Requisitos

- PHP >= 8.1
- Extensiones PHP: `intl`, `mbstring`, `mysqli`
- MySQL >= 5.7 o MariaDB >= 10.3
- Composer
- Servidor web: Apache con `mod_rewrite` habilitado (o XAMPP / Laragon)

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/shopflow.git
cd shopflow
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el entorno

Copiar el archivo de entorno de ejemplo:

```bash
cp env .env
```

Editar `.env` con tus datos locales:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost/shopflow/public/'

database.default.hostname = localhost
database.default.database = proyectofinaldb
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

### 4. Crear la base de datos

Crear la base de datos en MySQL:

```sql
CREATE DATABASE proyectofinaldb CHARACTER SET utf8 COLLATE utf8_spanish2_ci;
```

Luego importar el archivo SQL del proyecto:

```bash
mysql -u root -p proyectofinaldb < shopflow.sql
```

> Si no tienes el archivo `.sql`, ejecuta las migraciones si están disponibles:
> ```bash
> php spark migrate
> ```

### 5. Permisos de escritura

```bash
chmod -R 777 writable/
```

### 6. Levantar el servidor

Con el servidor integrado de CodeIgniter:

```bash
php spark serve
```

O accediendo desde XAMPP en: `http://localhost/shopflow/public/`

---

## Estructura del proyecto

```
shopflow/
├── app/
│   ├── Config/
│   │   ├── Routes.php          # Definición de todas las rutas
│   │   ├── AuthFilter.php      # Filtro de autenticación
│   │   └── Database.php        # Configuración de base de datos
│   ├── Controllers/            # 20 controladores (uno por módulo)
│   │   ├── VentaController.php
│   │   ├── CompraController.php
│   │   ├── FlujoController.php
│   │   ├── IngresoController.php
│   │   ├── EgresoController.php
│   │   └── ...
│   ├── Models/                 # 25 modelos
│   │   ├── VentaModel.php
│   │   ├── ProductoModel.php
│   │   ├── FlujoModel.php
│   │   └── ...
│   └── Views/                  # 45 vistas organizadas por módulo
│       ├── flujo/
│       ├── venta/
│       ├── compra/
│       ├── productos/
│       ├── cliente/
│       ├── trabajador/
│       ├── usuario/
│       ├── proveedor/
│       ├── bodega/
│       └── ...
├── public/                     # Punto de entrada público
├── writable/                   # Logs, caché y uploads
├── .env                        # Variables de entorno (no subir a Git)
└── composer.json
```

---

## Módulos

### Flujo de caja
El módulo central del sistema. Calcula automáticamente el saldo del día sumando ingresos y ventas, y restando egresos y compras. Se actualiza en cada carga de la vista.

```
saldo_actual = saldo_inicial + totalIngresos - totalEgresos + totalVentas - totalCompras
```

### Ventas
Registro de ventas con selección de cliente, trabajador, tipo de pago y tipo de comprobante. Calcula IVA (19%) automáticamente sobre el subtotal.

### Productos
Catálogo de productos con campos: nombre, precio, cantidad, stock, descripción, tipo de producto y bodega asignada.

---

## Seguridad

Las rutas del sistema están protegidas por el filtro `auth`. Solo la ruta `/login` es pública. Las sesiones se gestionan con el sistema nativo de CodeIgniter 4.

> **Nota:** El archivo `.env` contiene credenciales sensibles. Está incluido en `.gitignore` y **no debe subirse al repositorio**.

---

## Capturas de pantalla

> *(Agregar imágenes del sistema en funcionamiento)*

---

## Autor

**Thomas Garnica**  
Programador y Analista de Sistemas  
[LinkedIn](https://linkedin.com/in/tu-perfil) · [GitHub](https://github.com/tu-usuario)

---

## Licencia

Este proyecto fue desarrollado con fines académicos.
