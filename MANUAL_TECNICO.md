# Manual Técnico - FishPanel

## Sistema de Gestión de Piscicultura

### Versión 1.0
### Fecha: Diciembre 2025

---

## Índice

1. [Introducción](#introducción)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Requisitos del Sistema](#requisitos-del-sistema)
4. [Instalación](#instalación)
5. [Configuración](#configuración)
6. [Estructura del Proyecto](#estructura-del-proyecto)
7. [Base de Datos](#base-de-datos)
8. [API REST](#api-rest)
9. [Despliegue](#despliegue)
10. [Mantenimiento](#mantenimiento)
11. [Solución de Problemas](#solución-de-problemas)
12. [Seguridad](#seguridad)

---

## Introducción

FishPanel es una aplicación web desarrollada en Laravel 12 para la gestión integral de operaciones de piscicultura. Utiliza una arquitectura MVC con API REST y proporciona una interfaz web responsive.

### Tecnologías Utilizadas

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates, Bootstrap 5, JavaScript
- **Base de Datos**: SQLite (desarrollo), MySQL/MariaDB (producción)
- **API**: Laravel Sanctum para autenticación
- **Reportes**: DomPDF, Laravel Excel
- **Documentación API**: Swagger/OpenAPI

### Características Técnicas

- Autenticación con roles (admin/user)
- API RESTful completa
- Sistema de reportes PDF/Excel
- Gestión de archivos (fotos de estanques)
- Logging de operaciones
- Validaciones de seguridad

---

## Arquitectura del Sistema

### Arquitectura General

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Navegador     │────│   Servidor Web  │────│   Base de Datos │
│   (Frontend)    │    │   (Laravel)     │    │   (MySQL/SQLite)│
└─────────────────┘    └─────────────────┘    └─────────────────┘
                              │
                              ▼
                       ┌─────────────────┐
                       │   API REST      │
                       │   (Sanctum)     │
                       └─────────────────┘
```

### Componentes Principales

1. **Controladores Web**: Manejan las vistas Blade
2. **Controladores API**: Proporcionan endpoints REST
3. **Modelos Eloquent**: Interacción con base de datos
4. **Middleware**: Autenticación, roles, CSRF
5. **Vistas Blade**: Interfaz de usuario
6. **Migraciones**: Estructura de base de datos
7. **Seeders**: Datos iniciales

---

## Requisitos del Sistema

### Servidor

- **PHP**: 8.2 o superior
- **Servidor Web**: Apache/Nginx con mod_rewrite
- **Base de Datos**: MySQL 8.0+ / MariaDB 10.6+ / PostgreSQL 13+ / SQLite 3.8.8+
- **Node.js**: 18+ (para compilación de assets)

### Extensiones PHP Requeridas

```
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- GD (para manipulación de imágenes)
- ZIP (para exportación Excel)
```

### Recursos del Sistema

- **RAM**: Mínimo 512MB, Recomendado 1GB+
- **Disco**: 500MB para aplicación + espacio para archivos
- **CPU**: 1 núcleo mínimo, 2+ recomendado

---

## Instalación

### Instalación Automática

1. **Clonar el repositorio**
   ```bash
   git clone <repository-url>
   cd piscicultura
   ```

2. **Instalar dependencias PHP**
   ```bash
   composer install
   ```

3. **Configurar entorno**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar base de datos en .env**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=piscicultura
   DB_USERNAME=usuario
   DB_PASSWORD=password
   ```

5. **Ejecutar setup**
   ```bash
   composer run setup
   ```

### Instalación Manual

1. **Crear base de datos**
   ```sql
   CREATE DATABASE piscicultura CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Ejecutar migraciones**
   ```bash
   php artisan migrate
   ```

3. **Crear usuario administrador**
   ```bash
   php artisan tinker
   ```
   ```php
   User::create([
       'name' => 'Administrador',
       'email' => 'admin@piscicultura.com',
       'password' => Hash::make('password'),
       'role' => 'admin'
   ]);
   ```

4. **Instalar dependencias frontend**
   ```bash
   npm install
   npm run build
   ```

5. **Generar documentación API**
   ```bash
   php artisan l5-swagger:generate
   ```

---

## Configuración

### Archivo .env

```env
APP_NAME="FishPanel"
APP_ENV=production
APP_KEY=base64:key
APP_DEBUG=false
APP_URL=https://piscicultura.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=piscicultura
DB_USERNAME=user
DB_PASSWORD=password

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@piscicultura.com"
MAIL_FROM_NAME="${APP_NAME}"

SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
```

### Configuración de Almacenamiento

```bash
php artisan storage:link
```

### Configuración de Cache

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Estructura del Proyecto

```
piscicultura/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/           # Controladores API
│   │   │   └── Web/           # Controladores Web
│   │   └── Middleware/
│   ├── Models/                # Modelos Eloquent
│   └── Providers/
├── database/
│   ├── migrations/            # Migraciones
│   ├── seeders/              # Seeders
│   └── factories/            # Factories
├── public/
│   ├── storage/              # Archivos públicos
│   └── docs/                 # Documentación API
├── resources/
│   ├── views/                # Vistas Blade
│   ├── css/                  # Estilos
│   └── js/                   # JavaScript
├── routes/
│   ├── api.php               # Rutas API
│   └── web.php               # Rutas Web
├── storage/
│   ├── app/                  # Archivos privados
│   ├── framework/            # Cache, sesiones
│   └── logs/                 # Logs de aplicación
├── tests/                    # Tests
├── config/                   # Configuraciones
├── bootstrap/                # Inicialización
├── vendor/                   # Dependencias Composer
└── node_modules/            # Dependencias NPM
```

---

## Base de Datos

### Tablas Principales

#### users
```sql
- id (bigint, PK)
- name (varchar)
- email (varchar, unique)
- email_verified_at (timestamp, nullable)
- password (varchar)
- role (enum: admin, user)
- remember_token (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### estanques
```sql
- id (bigint, PK)
- nombre (varchar)
- ubicacion (varchar)
- capacidad (decimal)
- descripcion (text, nullable)
- photo (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### especies
```sql
- id (bigint, PK)
- nombre_cientifico (varchar)
- nombre_comun (varchar)
- tipo_agua (enum: dulce, salada)
- temperatura_optima (varchar)
- ph_optimo (varchar)
- descripcion (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### lotes
```sql
- id (bigint, PK)
- especie_id (bigint, FK)
- estanque_id (bigint, FK)
- fecha_siembra (date)
- cantidad_inicial (integer)
- peso_promedio_inicial (decimal)
- estado (enum: activo, finalizado)
- notas (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### alimentaciones
```sql
- id (bigint, PK)
- lote_id (bigint, FK)
- fecha (date)
- tipo_alimento (varchar)
- cantidad (decimal)
- observaciones (text, nullable)
- user_id (bigint, FK)
- created_at (timestamp)
- updated_at (timestamp)
```

### Relaciones

- **User** hasMany **Alimentacion**
- **Especie** hasMany **Lote**
- **Estanque** hasMany **Lote**
- **Lote** hasMany **Alimentacion**

---

## API REST

### Autenticación

La API utiliza Laravel Sanctum para autenticación. Los endpoints requieren token Bearer.

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

#### Response
```json
{
    "user": {...},
    "token": "bearer_token"
}
```

### Endpoints Principales

#### Estanques
- `GET /api/estanques` - Listar estanques
- `POST /api/estanques` - Crear estanque
- `GET /api/estanques/{id}` - Ver estanque
- `PUT /api/estanques/{id}` - Actualizar estanque
- `DELETE /api/estanques/{id}` - Eliminar estanque

#### Especies
- `GET /api/especies` - Listar especies
- `POST /api/especies` - Crear especie
- `GET /api/especies/{id}` - Ver especie
- `PUT /api/especies/{id}` - Actualizar especie
- `DELETE /api/especies/{id}` - Eliminar especie

#### Lotes
- `GET /api/lotes` - Listar lotes
- `POST /api/lotes` - Crear lote
- `GET /api/lotes/{id}` - Ver lote
- `PUT /api/lotes/{id}` - Actualizar lote
- `DELETE /api/lotes/{id}` - Eliminar lote

#### Alimentaciones
- `GET /api/alimentaciones` - Listar alimentaciones
- `POST /api/alimentaciones` - Crear alimentación
- `GET /api/alimentaciones/{id}` - Ver alimentación
- `PUT /api/alimentaciones/{id}` - Actualizar alimentación
- `DELETE /api/alimentaciones/{id}` - Eliminar alimentación

### Documentación API

Acceder a `/docs` para ver la documentación Swagger completa.

---

## Despliegue

### Preparación para Producción

1. **Configurar variables de entorno**
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://piscicultura.com
   ```

2. **Optimizar aplicación**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```

3. **Instalar dependencias optimizadas**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm run build
   ```

4. **Configurar servidor web**

   **Apache (.htaccess ya incluido)**
   ```apache
   <VirtualHost *:80>
       ServerName piscicultura.com
       DocumentRoot /var/www/piscicultura/public

       <Directory /var/www/piscicultura/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

   **Nginx**
   ```nginx
   server {
       listen 80;
       server_name piscicultura.com;
       root /var/www/piscicultura/public;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include fastcgi_params;
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
       }
   }
   ```

### SSL/TLS

```bash
# Usando Certbot para Let's Encrypt
certbot --apache -d piscicultura.com
```

### Monitoreo

```bash
# Configurar logrotate para logs de Laravel
/var/log/piscicultura/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

---

## Mantenimiento

### Tareas Diarias

1. **Backup de base de datos**
   ```bash
   mysqldump piscicultura > backup_$(date +%Y%m%d).sql
   ```

2. **Limpiar cache**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

3. **Verificar logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

### Tareas Semanales

1. **Actualizar dependencias**
   ```bash
   composer update
   npm update
   ```

2. **Optimizar base de datos**
   ```bash
   php artisan migrate:status
   ```

3. **Generar nueva documentación API**
   ```bash
   php artisan l5-swagger:generate
   ```

### Tareas Mensuales

1. **Revisar permisos de archivos**
   ```bash
   chown -R www-data:www-data /var/www/piscicultura
   chmod -R 755 /var/www/piscicultura
   chmod -R 775 storage bootstrap/cache
   ```

2. **Monitorear rendimiento**
   ```bash
   php artisan tinker
   ```
   ```php
   // Ver consultas lentas
   DB::listen(function ($query) {
       if ($query->time > 1000) {
           Log::warning('Slow query: ' . $query->sql);
       }
   });
   ```

---

## Solución de Problemas

### Problemas Comunes

#### Error 500 - Internal Server Error

**Causas posibles:**
- Permisos incorrectos en archivos
- Variables de entorno mal configuradas
- Dependencias faltantes

**Solución:**
```bash
# Verificar permisos
ls -la storage/ bootstrap/cache/

# Verificar configuración
php artisan config:show

# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Error de Conexión a Base de Datos

**Verificar configuración:**
```bash
php artisan tinker
```
```php
config('database.connections.mysql');
DB::connection()->getPdo();
```

#### Errores de Memoria

**Aumentar límites PHP:**
```ini
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

#### Problemas de Assets

**Reconstruir assets:**
```bash
npm install
npm run build
php artisan storage:link
```

### Logs de Depuración

```bash
# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Buscar errores específicos
grep "ERROR" storage/logs/laravel.log

# Ver consultas SQL
php artisan tinker
```
```php
DB::listen(function ($query) {
    Log::info($query->sql, $query->bindings);
});
```

---

## Seguridad

### Configuración de Seguridad

1. **Variables de entorno**
   - Nunca commitear `.env` al repositorio
   - Usar variables de entorno del servidor

2. **Permisos de archivos**
   ```bash
   chown -R www-data:www-data /var/www/piscicultura
   chmod 600 .env
   chmod 644 storage/logs/*.log
   ```

3. **Configuración de CORS**
   ```php
   // config/cors.php
   'allowed_origins' => ['https://piscicultura.com'],
   'allowed_headers' => ['*'],
   'allowed_methods' => ['*'],
   'supports_credentials' => true,
   ```

### Validaciones de Seguridad

- **CSRF Protection**: Habilitado en todas las rutas web
- **Input Validation**: Validaciones en todos los controladores
- **SQL Injection**: Prevención mediante Eloquent ORM
- **XSS Protection**: Sanitización automática en Blade
- **Rate Limiting**: Configurado en API routes

### Auditoría

El sistema registra todas las operaciones importantes:
- Creación/edición/eliminación de usuarios
- Cambios en estanques, especies, lotes
- Registros de alimentación
- Intentos de acceso no autorizado

**Ubicación de logs:** `storage/logs/laravel.log`

---

## Glosario Técnico

- **MVC**: Model-View-Controller, patrón de arquitectura
- **Eloquent**: ORM de Laravel para base de datos
- **Blade**: Motor de plantillas de Laravel
- **Sanctum**: Sistema de autenticación API de Laravel
- **Middleware**: Capa intermedia para procesamiento de requests
- **Migration**: Sistema de control de versiones de base de datos
- **Seeder**: Clases para poblar base de datos con datos iniciales
- **Factory**: Clases para generar datos de prueba
- **Tinker**: REPL para Laravel

---

## Soporte

Para soporte técnico adicional, consulte:
- **Documentación oficial de Laravel**: https://laravel.com/docs
- **Repositorio del proyecto**: [URL del repositorio]
- **Equipo de desarrollo**: [contacto]

---

*Este manual técnico está diseñado para administradores y desarrolladores del sistema FishPanel.*