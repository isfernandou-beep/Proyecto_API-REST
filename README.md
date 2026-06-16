# API REST Segura con JWT en PHP

Laboratorio de Desarrollo de Software VII — I Semestre 2026

## Descripción

API REST desarrollada en PHP puro sin frameworks, que permite administrar productos mediante operaciones CRUD, protegida con autenticación JWT.

## Tecnologías

- PHP 8+
- MySQL
- Composer
- firebase/php-jwt
- WAMP64
- Postman

## Estructura del Proyecto

Proyecto_API/
├── src/
│   ├── AuthInterface.php     # Interfaz de seguridad para contraseñas
│   ├── AuthService.php       # Generación y validación de JWT
│   ├── Database.php          # Conexión a MySQL con PDO
│   └── ProductController.php # Lógica CRUD de productos
├── vendor/                   # Dependencias de Composer
├── config.php                # Configuración (no incluido en Git)
├── composer.json             # Dependencias del proyecto
├── index.php                 # Front Controller
├── login.php                 # Endpoint de autenticación
├── setup_usuario.php         # Script para crear usuario admin
└── database.sql              # Script de base de datos

## Instalación

1. Clonar el repositorio en wamp64/www/
2. Ejecutar composer install
3. Crear la base de datos con database.sql
4. Crear config.php con las credenciales
5. Ejecutar setup_usuario.php para crear el usuario admin

## Endpoints

| Método | URL | Descripción |
|--------|-----|-------------|
| POST | /login.php | Obtener token JWT |
| GET | /index.php | Listar productos |
| POST | /index.php | Crear producto |
| PUT | /index.php?id=X | Actualizar producto |
| DELETE | /index.php?id=X | Eliminar producto |

## Seguridad

- Contraseñas hasheadas con password_hash() y PASSWORD_BCRYPT
- Autenticación mediante JWT firmado con HS256
- Clave secreta protegida fuera del repositorio
- Consultas con PDO y prepared statements

## Autor

Kevyn Reyes & Aaron Lopez — Desarrollo de Software VII