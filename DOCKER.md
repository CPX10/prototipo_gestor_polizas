# Gestor de Pólizas de Seguro - Docker Configuration
# =====================================================

## 📦 Instalación de Docker

### Windows:
1. Descargar Docker Desktop desde: https://www.docker.com/products/docker-desktop/
2. Instalar y reiniciar el sistema
3. Verificar instalación: `docker --version`

### Linux (Ubuntu/Debian):
```bash
# Actualizar paquetes
sudo apt update

# Instalar Docker
sudo apt install docker.io docker-compose

# Agregar usuario al grupo docker
sudo usermod -aG docker $USER

# Reiniciar sesión o ejecutar:
newgrp docker
```

### macOS:
1. Descargar Docker Desktop desde: https://www.docker.com/products/docker-desktop/
2. Instalar y reiniciar
3. Verificar: `docker --version`

## 🚀 Uso del Proyecto con Docker

### Opción 1: Solo la Aplicación (SQLite)
```bash
# Construir y ejecutar solo la aplicación
docker-compose up --build

# En segundo plano
docker-compose up -d --build
```

**Acceso:** http://localhost:8080

### Opción 2: Con MySQL
```bash
# Ejecutar con MySQL
docker-compose --profile mysql up --build

# En segundo plano
docker-compose --profile mysql up -d --build
```

### Opción 3: Con MySQL y Redis
```bash
# Ejecutar con todos los servicios
docker-compose --profile mysql --profile redis up --build

# En segundo plano
docker-compose --profile mysql --profile redis up -d --build
```

## 🛠️ Comandos Útiles

### Gestión de Contenedores
```bash
# Ver contenedores en ejecución
docker-compose ps

# Ver logs
docker-compose logs app

# Detener servicios
docker-compose down

# Detener y eliminar volúmenes
docker-compose down -v

# Reconstruir sin cache
docker-compose build --no-cache
```

### Acceso al Contenedor
```bash
# Acceder al contenedor de la aplicación
docker-compose exec app bash

# Ejecutar comandos de Laravel
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
docker-compose exec app php artisan cache:clear
```

### Backup de Base de Datos
```bash
# Backup de SQLite
docker-compose exec app cp /var/www/html/database/database.sqlite /var/www/html/storage/backup-$(date +%Y%m%d).sqlite

# Backup de MySQL
docker-compose exec mysql mysqldump -u root -proot_password gestor_polizas > backup.sql
```

## 🔧 Configuración Avanzada

### Variables de Entorno
Crear archivo `.env.docker`:
```env
APP_NAME="Gestor de Pólizas"
APP_ENV=production
APP_KEY=base64:your-app-key-here
APP_DEBUG=false
APP_URL=http://localhost:8080

DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite

# Para MySQL (cuando uses el perfil mysql)
# DB_CONNECTION=mysql
# DB_HOST=mysql
# DB_PORT=3306
# DB_DATABASE=gestor_polizas
# DB_USERNAME=gestor_user
# DB_PASSWORD=gestor_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

### Personalización del Puerto
Cambiar el puerto en `docker-compose.yml`:
```yaml
ports:
  - "3000:80"  # Cambiar 8080 por el puerto deseado
```

## 📊 Monitoreo y Logs

### Ver Logs en Tiempo Real
```bash
# Logs de la aplicación
docker-compose logs -f app

# Logs de MySQL
docker-compose logs -f mysql

# Todos los logs
docker-compose logs -f
```

### Estadísticas de Contenedores
```bash
# Uso de recursos
docker stats

# Información detallada
docker-compose exec app php artisan about
```

## 🐛 Solución de Problemas

### Problema: Puerto ya en uso
```bash
# Cambiar puerto en docker-compose.yml
ports:
  - "8081:80"  # Usar puerto diferente
```

### Problema: Permisos de archivos
```bash
# Reconstruir con permisos correctos
docker-compose down
docker-compose build --no-cache
docker-compose up
```

### Problema: Base de datos corrupta
```bash
# Eliminar volúmenes y reconstruir
docker-compose down -v
docker-compose up --build
```

## 🔒 Seguridad en Producción

### Configuración Segura
1. Cambiar contraseñas por defecto
2. Usar variables de entorno para secretos
3. Configurar HTTPS con certificados SSL
4. Limitar acceso a puertos sensibles

### Ejemplo de .env para Producción
```env
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:your-secure-key-here

DB_CONNECTION=mysql
DB_HOST=mysql
DB_DATABASE=gestor_polizas_prod
DB_USERNAME=secure_user
DB_PASSWORD=very-secure-password

CACHE_DRIVER=redis
SESSION_DRIVER=redis
```

## 📝 Notas Importantes

- **SQLite**: Por defecto usa SQLite para simplicidad
- **MySQL**: Opcional, usar perfil `mysql` para habilitar
- **Redis**: Opcional, usar perfil `redis` para habilitar
- **Volúmenes**: Los datos se persisten en volúmenes Docker
- **Logs**: Accesibles via `docker-compose logs`

## 🆘 Soporte

Si tienes problemas:
1. Verificar que Docker esté instalado y funcionando
2. Revisar logs: `docker-compose logs app`
3. Verificar puertos disponibles
4. Reconstruir contenedores: `docker-compose build --no-cache`
