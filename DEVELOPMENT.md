# Gestor de Pólizas - Scripts de Desarrollo

## 🚀 Scripts Rápidos

### Instalación Completa
```bash
# Instalar dependencias y configurar proyecto
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

### Docker - Desarrollo
```bash
# Ejecutar con Docker (SQLite)
docker-compose up --build

# Ejecutar con MySQL
docker-compose --profile mysql up --build
```

### Limpieza y Reset
```bash
# Limpiar todo y empezar de nuevo
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan migrate:fresh --seed
```

## 📊 Comandos de Base de Datos

### SQLite (Desarrollo)
```bash
# Ver estructura de tablas
sqlite3 database/database.sqlite ".schema"

# Ejecutar consulta
sqlite3 database/database.sqlite "SELECT * FROM clientes LIMIT 5;"

# Backup
cp database/database.sqlite database/backup-$(date +%Y%m%d).sqlite
```

### MySQL (Producción)
```bash
# Conectar a MySQL
mysql -u root -p gestor_polizas

# Backup
mysqldump -u root -p gestor_polizas > backup.sql

# Restaurar
mysql -u root -p gestor_polizas < backup.sql
```

## 🔧 Comandos Laravel Útiles

### Desarrollo
```bash
# Crear nuevo modelo con migración
php artisan make:model NombreModelo -m

# Crear controlador con recursos
php artisan make:controller NombreController --resource

# Crear seeder
php artisan make:seeder NombreSeeder

# Ejecutar seeders específicos
php artisan db:seed --class=NombreSeeder
```

### Cache y Optimización
```bash
# Limpiar todos los caches
php artisan optimize:clear

# Optimizar para producción
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Debugging
```bash
# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Ejecutar Tinker
php artisan tinker

# Ver rutas
php artisan route:list

# Ver configuración
php artisan config:show database
```

## 🐳 Comandos Docker

### Gestión de Contenedores
```bash
# Ver estado
docker-compose ps

# Ver logs
docker-compose logs -f app

# Detener
docker-compose down

# Reconstruir
docker-compose build --no-cache
docker-compose up
```

### Acceso al Contenedor
```bash
# Bash en el contenedor
docker-compose exec app bash

# Ejecutar comandos Laravel
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
docker-compose exec app composer install
```

## 📱 Testing

### Pruebas Manuales
```bash
# Iniciar servidor de desarrollo
php artisan serve

# URLs de prueba:
# http://localhost:8000 - Dashboard
# http://localhost:8000/clientes - Clientes
# http://localhost:8000/polizas - Pólizas
# http://localhost:8000/reportes - Reportes
```

### Datos de Prueba
```bash
# Generar más datos de prueba
php artisan tinker

# En Tinker:
$cliente = new App\Models\Cliente();
$cliente->nombre_razon_social = 'Cliente Prueba';
$cliente->dni_ruc = '12345678';
$cliente->tipo = 'persona';
$cliente->save();
```

## 🔍 Troubleshooting

### Problemas Comunes

#### Error de permisos
```bash
# Linux/Mac
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Windows (PowerShell como Admin)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T
```

#### Error de base de datos
```bash
# Recrear base de datos
rm database/database.sqlite
touch database/database.sqlite
php artisan migrate:fresh --seed
```

#### Error de cache
```bash
# Limpiar todo
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

#### Error de Docker
```bash
# Limpiar Docker
docker-compose down -v
docker system prune -a
docker-compose up --build
```

## 📈 Monitoreo

### Logs
```bash
# Ver logs de Laravel
tail -f storage/logs/laravel.log

# Ver logs de Apache (Docker)
docker-compose logs -f app

# Ver logs de MySQL (Docker)
docker-compose logs -f mysql
```

### Performance
```bash
# Ver uso de memoria
php artisan about

# Ver rutas lentas
php artisan route:list --sort=time

# Ver queries lentas (con debugbar)
# Instalar: composer require barryvdh/laravel-debugbar --dev
```

## 🚀 Deploy

### Producción Local
```bash
# Optimizar
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Configurar servidor web (Apache/Nginx)
# DocumentRoot: /path/to/project/public
```

### Docker Producción
```bash
# Build para producción
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up --build

# Con variables de entorno
docker-compose --env-file .env.production up --build
```

## 📝 Notas de Desarrollo

### Estructura de Archivos
- **Modelos**: `app/Models/` - Lógica de negocio
- **Controladores**: `app/Http/Controllers/` - Lógica de presentación
- **Vistas**: `resources/views/` - Templates Blade
- **Rutas**: `routes/web.php` - Definición de rutas
- **Migraciones**: `database/migrations/` - Estructura de BD
- **Seeders**: `database/seeders/` - Datos de prueba

### Convenciones
- **Nombres de tablas**: Plural (clientes, polizas, aseguradoras)
- **Nombres de modelos**: Singular (Cliente, Poliza, Aseguradora)
- **Rutas**: RESTful (clientes.index, clientes.create, etc.)
- **Vistas**: Por módulo (clientes/index.blade.php)

### Mejores Prácticas
- Usar validaciones en controladores
- Implementar relaciones en modelos
- Usar scopes para consultas comunes
- Mantener vistas organizadas por módulo
- Documentar funciones complejas
