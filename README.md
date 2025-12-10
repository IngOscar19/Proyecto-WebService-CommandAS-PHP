# 🍔 Backend - Sistema de Gestión de Restaurante

API RESTful desarrollada en **PHP Nativo (Vanilla)** con arquitectura **MVC**, encargada de gestionar la lógica de negocio, autenticación, base de datos y comunicación en tiempo real para el sistema de pedidos del restaurante.

## 🚀 Características Principales

* **Arquitectura MVC:** Separación clara entre Modelos, Vistas (JSON) y Controladores.
* **Autenticación JWT:** Seguridad mediante JSON Web Tokens para protección de rutas.
* **Roles de Usuario:**
    * `0`: Administrador (Acceso total)
    * `1`: Cajero (Gestión de cobros y estatus)
    * `2`: Cocinero (Visualización de comandas)
    * `3`: Cliente (Realizar pedidos)
* **WebSockets (Tiempo Real):** Sincronización instantánea entre la app del cliente y la vista de cocina/admin.
* **Gestión de Menú:** CRUD de productos, categorías e ingredientes.
* **Gestión de Pedidos:** Flujo completo de estados (Pendiente → En Preparación → Listo → Entregado).

## 🛠️ Tecnologías

* **Lenguaje:** PHP 8.x
* **Base de Datos:** MySQL / MariaDB
* **Dependencias (Composer):**
    * `vlucas/phpdotenv`: Variables de entorno.
    * `firebase/php-jwt`: Manejo de Tokens.
    * `cboden/ratchet`: Servidor de WebSockets.
    * `phpmailer/phpmailer`: Envío de correos (si aplica).

## 📋 Requisitos Previos

Asegúrate de tener instalado:
* PHP >= 8.0
* Composer
* MySQL
* Git
* Docker (Opcional, para despliegue rápido)

---

## 🐳 Despliegue Rápido con Docker

Si dispones de Docker instalado y quieres evitar la configuración manual, puedes levantar todo el entorno utilizando el archivo `docker-compose.yml` incluido en la raíz.

### 1. Levantar servicios
Ejecuta el siguiente comando para construir y levantar los contenedores en segundo plano:

```bash
docker-compose up -d --build
````

### 2\. Verificar estado

Comprueba que los contenedores (API y Base de Datos) estén corriendo:

```bash
docker ps
```

### 3\. Detener servicios

Para apagar el entorno y remover los contenedores:

```bash
docker-compose down
```

-----

## ⚙️ Instalación Manual

Si prefieres configurar el entorno manualmente sin Docker, sigue estos pasos:

### 1\. Clonar el repositorio

```bash
git clone https://github.com/IngOscar19/Proyecto-WebService-CommandAS-PHP.git
cd ws-php
```

### 2\. Instalar dependencias

```bash
composer install
```

### 3\. Configurar variables de entorno

Renombra el archivo `.env.example` a `.env` y configura tus credenciales:

```ini
# Base de Datos
DB_HOST=localhost
DB_NAME=nombre_de_tu_base_de_datos
DB_USER=root
DB_PASS=

# JWT
JWT_SECRET=tu_clave_secreta_super_segura
JWT_EXP=86400

# Configuración General
URL_BASE=http://localhost:8000
```

### 4\. Base de Datos

Importa el archivo SQL para generar las tablas necesarias:

1.  Crea una base de datos vacía en MySQL.
2.  Importa el script ubicado en `/database/db_script.sql` (o la ruta donde tengas tu backup).

### 5\. Iniciar el Servidor API

Puedes usar el servidor interno de PHP para desarrollo:

```bash
php -S localhost:8000 -t public
```

*La API estará disponible en `http://localhost:8000`*

### 6\. Iniciar el Servidor de WebSockets

Para que las comandas lleguen en tiempo real a la cocina, debes mantener este script corriendo en una terminal aparte:

```bash
php server.php
# Nota: Verifica la ruta de tu archivo, a veces puede estar en bin/server.php
```

-----

## 📂 Estructura del Proyecto

```text
/
├── App/
│   ├── controllers/   # Lógica de entrada (AuthController, OrderController)
│   ├── models/        # Acceso a datos (OrderModel, UserModel)
│   └── services/      # Lógica de negocio compleja
├── Config/
│   ├── database/      # Conexión a BD
│   ├── Jwt/           # Configuración de Token
│   └── utils/         # Funciones auxiliares (UUID, Hash, etc.)
├── vendor/            # Librerías de Composer
├── index.php          # Punto de entrada (Router)
├── server.php         # Script de ejecución de WebSockets
└── .env               # Variables de entorno
```

## 🔌 Endpoints Principales

### Autenticación (`auth/`)

  * `POST /auth/sign_up`: Registro de nuevos clientes (Rol 3 por defecto).
  * `POST /auth/sign_in`: Inicio de sesión (Retorna Token).
  * `POST /auth/create_user`: Creación interna de empleados (Requiere Token Admin).

### Pedidos (`order/`)

  * `POST /order/createOrder`: Crear una nueva comanda.
  * `GET /order/viewOrders`: Ver todas las órdenes (Admin/Cocina).
  * `GET /order/viewOrdersByUser`: Ver historial de un cliente específico.
  * `PUT /order/updateStatus`: Cambiar estado (Notifica vía WebSocket).

### Menú (`menu/`)

  * `GET /menu/viewIngredients`: Obtener lista de productos e ingredientes.

## 🐛 Solución de Problemas Comunes

**Error CORS:**
Si tienes problemas de conexión desde Angular, asegúrate de que los headers en `index.php` o en tu router permitan el origen:

```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type");
```

**WebSocket no conecta:**

1.  Verifica que el puerto (ej. 8080) esté libre.
2.  Asegúrate de que el script `php server.php` esté corriendo sin errores.
3.  Revisa que Angular apunte a la IP correcta (`ws://localhost:8080` o la ip de tu red local).

-----

## ✒️ Autor

Desarrollado por **Oscar Martin Espinosa Romero** - 2025.

```
```