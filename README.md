# Gestor de Pólizas de Seguro

Sistema web para la administración y consulta centralizada de la cartera de clientes de una Correduría de Seguros.

## 🚀 Características Principales

- **Dashboard Inteligente**: Estadísticas en tiempo real y alertas importantes
- **Gestión de Clientes**: CRUD completo para personas naturales y empresas
- **Gestión de Pólizas**: Administración completa de pólizas de seguros
- **Sistema de Reportes**: 6 tipos de reportes con filtros avanzados
- **Exportación**: PDF y Excel para todos los reportes
- **Interfaz Moderna**: Diseño responsive con Bootstrap 5

## 📋 Requisitos del Sistema

### Opción 1: Desarrollo Local (Recomendado)
- PHP 8.3+
- Composer
- SQLite (incluido con PHP)
- Servidor web (Apache/Nginx) o `php artisan serve`

### Opción 2: Docker (Para producción o aislamiento)
- Docker Desktop
- Docker Compose

## 🛠️ Instalación

### Método 1: Instalación Local

1. **Clonar el repositorio**
```bash
git clone <repository-url>
cd gestor-polizas
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos**
```bash
# Para SQLite (recomendado para desarrollo)
# Asegúrate de que .env tenga:
# DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite

# Crear base de datos y ejecutar migraciones
php artisan migrate --seed
```

5. **Iniciar servidor**
```bash
php artisan serve
```

**Acceso:** http://localhost:8000

### Método 2: Docker

1. **Instalar Docker Desktop**
   - Windows: https://www.docker.com/products/docker-desktop/
   - macOS: https://www.docker.com/products/docker-desktop/
   - Linux: `sudo apt install docker.io docker-compose`

2. **Ejecutar con Docker**
```bash
# Solo aplicación (SQLite)
docker-compose up --build

# Con MySQL
docker-compose --profile mysql up --build

# Con MySQL y Redis
docker-compose --profile mysql --profile redis up --build
```

**Acceso:** http://localhost:8080

## 📊 Datos de Prueba

El sistema incluye datos de prueba:
- **5 Estados de Pago**: Pagado, Pendiente, Vencido, Cancelado, En Proceso
- **8 Aseguradoras**: Rimac, Pacífico, La Positiva, Interseguro, Mapfre, HDI, Chubb, Sura
- **8 Ramos**: Vehículo, Gasto Médico, Incendio, Vida, Accidente Personal, RC, Transporte, Robo
- **10 Clientes**: 5 personas naturales y 5 empresas
- **10 Pólizas**: Con diferentes estados y fechas de vencimiento

## 🎯 Funcionalidades

### Dashboard
- Estadísticas generales de la cartera
- Alertas de pólizas vencidas y próximas a vencer
- Top aseguradoras y ramos
- Pólizas recientes

### Gestión de Clientes
- Listado con filtros por tipo y búsqueda
- Crear/editar clientes (personas y empresas)
- Ver perfil completo con estadísticas
- Gestión de pólizas asociadas

### Gestión de Pólizas
- Listado con filtros avanzados
- Crear/editar pólizas
- Asociar con clientes existentes
- Seguimiento de vencimientos

### Sistema de Reportes
1. **Reporte General**: Vista completa de la cartera
2. **Por Aseguradora**: Análisis por aseguradora
3. **Renovaciones**: Pólizas próximas a vencer
4. **Cantidad por Cliente**: Análisis de pólizas por cliente
5. **Colectivos**: Pólizas empresariales
6. **Saldos**: Pólizas con pagos pendientes

## 🔧 Comandos Útiles

### Desarrollo
```bash
# Limpiar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Recrear base de datos
php artisan migrate:fresh --seed

# Generar datos de prueba adicionales
php artisan tinker
```

### Docker
```bash
# Ver logs
docker-compose logs -f app

# Acceder al contenedor
docker-compose exec app bash

# Ejecutar comandos Laravel
docker-compose exec app php artisan migrate
```

## 📱 Responsive Design

El sistema está optimizado para:
- ✅ Desktop (pantallas grandes)
- ✅ Tablet (pantallas medianas)  
- ✅ Móvil (pantallas pequeñas)

## 🎨 Tecnologías

- **Backend**: Laravel 11 (PHP 8.3)
- **Frontend**: Bootstrap 5 + Bootstrap Icons
- **Base de Datos**: SQLite (desarrollo) / MySQL (producción)
- **Estilos**: CSS personalizado con gradientes modernos

## 📁 Estructura del Proyecto

```
gestor-polizas/
├── app/
│   ├── Http/Controllers/     # Controladores
│   └── Models/              # Modelos Eloquent
├── database/
│   ├── migrations/          # Migraciones de BD
│   └── seeders/            # Datos de prueba
├── resources/views/         # Vistas Blade
├── routes/                  # Rutas web
├── docker/                  # Configuración Docker
├── Dockerfile              # Imagen Docker
├── docker-compose.yml      # Orquestación Docker
└── DOCKER.md              # Documentación Docker
```

## 🔒 Seguridad

- Validaciones de formularios
- Protección CSRF
- Sanitización de datos
- Rutas protegidas

## 📞 Soporte

Para problemas o dudas:
1. Revisar logs: `php artisan log:show` o `docker-compose logs app`
2. Verificar configuración de base de datos
3. Limpiar cache: `php artisan cache:clear`
4. Recrear base de datos: `php artisan migrate:fresh --seed`

## 📄 Licencia

Este proyecto es desarrollado para uso interno de la Correduría de Seguros.

---

**Desarrollado con ❤️ para la gestión eficiente de pólizas de seguros**