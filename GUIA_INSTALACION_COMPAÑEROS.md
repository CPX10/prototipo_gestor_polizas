# GUÍA DE INSTALACIÓN PARA COMPAÑEROS
## Gestor de Pólizas de Seguro - Setup Rápido

---

## 🚀 INSTALACIÓN RÁPIDA (5 MINUTOS)

### Opción 1: Con Laragon (Recomendado para Windows)

#### Paso 1: Instalar Laragon
1. Descargar Laragon desde: https://laragon.org/download/
2. Instalar y ejecutar como Administrador
3. Verificar que Apache y MySQL estén funcionando

#### Paso 2: Clonar el Proyecto
```bash
# Abrir terminal en Laragon
cd C:\laragon\www
git clone [URL_DEL_REPOSITORIO] gestor-polizas
cd gestor-polizas
```

#### Paso 3: Instalar Dependencias
```bash
# Instalar Composer si no está instalado
# Descargar desde: https://getcomposer.org/download/

# Instalar dependencias PHP
composer install
```

#### Paso 4: Configurar Base de Datos
```bash
# Generar clave de aplicación
php artisan key:generate

# Crear y poblar base de datos
php artisan migrate:fresh --seed
```

#### Paso 5: Ejecutar
```bash
# Iniciar servidor de desarrollo
php artisan serve
```

**✅ ¡Listo! Acceder en: http://localhost:8000**

---

### Opción 2: Con Docker (Cualquier Sistema)

#### Paso 1: Instalar Docker
- **Windows**: https://www.docker.com/products/docker-desktop/
- **macOS**: https://www.docker.com/products/docker-desktop/
- **Linux**: `sudo apt install docker.io docker-compose`

#### Paso 2: Clonar y Ejecutar
```bash
# Clonar proyecto
git clone [URL_DEL_REPOSITORIO] gestor-polizas
cd gestor-polizas

# Ejecutar con Docker
docker-compose up --build
```

**✅ ¡Listo! Acceder en: http://localhost:8080**

---

## 🔧 REQUISITOS DEL SISTEMA

### Mínimos
- **PHP**: 8.3 o superior
- **Composer**: Última versión
- **Memoria**: 512MB RAM
- **Espacio**: 100MB libres

### Recomendados
- **PHP**: 8.3+
- **Composer**: 2.x
- **Memoria**: 1GB RAM
- **Espacio**: 500MB libres
- **Navegador**: Chrome, Firefox, Safari, Edge

---

## 📋 DATOS DE PRUEBA INCLUIDOS

El sistema viene con datos de prueba listos para usar:

### Usuarios de Prueba
- **Email**: admin@gestor-polizas.com
- **Contraseña**: password (si implementas autenticación)

### Datos de Ejemplo
- **5 Estados de Pago**: Pagado, Pendiente, Vencido, etc.
- **8 Aseguradoras**: Rimac, Pacífico, La Positiva, etc.
- **8 Ramos**: Vehículo, Gasto Médico, Incendio, etc.
- **10 Clientes**: 5 personas + 5 empresas
- **10 Pólizas**: Con diferentes estados y fechas

---

## 🎯 FUNCIONALIDADES DISPONIBLES

### Dashboard Principal
- Estadísticas generales de la cartera
- Alertas de pólizas vencidas
- Top aseguradoras y ramos
- Pólizas recientes

### Gestión de Clientes
- Listar clientes con filtros
- Crear nuevos clientes (personas/empresas)
- Ver perfil completo
- Editar información
- Eliminar clientes

### Gestión de Pólizas
- Listar pólizas con filtros avanzados
- Crear nuevas pólizas
- Ver detalles completos
- Editar información
- Eliminar pólizas

### Sistema de Reportes
1. **Reporte General**: Vista completa de la cartera
2. **Por Aseguradora**: Análisis por compañía
3. **Renovaciones**: Pólizas próximas a vencer
4. **Cantidad por Cliente**: Análisis de pólizas por cliente
5. **Colectivos**: Pólizas empresariales
6. **Saldos**: Pólizas con pagos pendientes

---

## 🛠️ COMANDOS ÚTILES

### Desarrollo
```bash
# Ver estado del servidor
php artisan serve

# Limpiar cache
php artisan cache:clear

# Recrear base de datos
php artisan migrate:fresh --seed

# Ver logs
tail -f storage/logs/laravel.log
```

### Docker
```bash
# Ver logs
docker-compose logs -f app

# Acceder al contenedor
docker-compose exec app bash

# Detener servicios
docker-compose down
```

---

## 🔍 NAVEGACIÓN DEL SISTEMA

### URLs Principales
- **Dashboard**: http://localhost:8000
- **Clientes**: http://localhost:8000/clientes
- **Pólizas**: http://localhost:8000/polizas
- **Reportes**: http://localhost:8000/reportes

### Flujo de Trabajo Típico
1. **Dashboard** → Ver estadísticas generales
2. **Clientes** → Gestionar cartera de clientes
3. **Pólizas** → Administrar pólizas de seguros
4. **Reportes** → Generar análisis específicos

---

## 🐛 SOLUCIÓN DE PROBLEMAS

### Error: "Class not found"
```bash
# Reinstalar dependencias
composer install --no-dev --optimize-autoloader
```

### Error: "Table doesn't exist"
```bash
# Recrear base de datos
php artisan migrate:fresh --seed
```

### Error: "Permission denied"
```bash
# Linux/Mac
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Windows (PowerShell como Admin)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T
```

### Error: "Port already in use"
```bash
# Cambiar puerto
php artisan serve --port=8001

# O matar proceso
# Windows: taskkill /f /im php.exe
# Linux/Mac: pkill -f "php artisan serve"
```

### Error de Docker: "Port already in use"
```bash
# Cambiar puerto en docker-compose.yml
ports:
  - "8081:80"  # Cambiar 8080 por 8081
```

---

## 📱 CARACTERÍSTICAS DEL SISTEMA

### Responsive Design
- ✅ **Desktop**: Pantallas grandes (>1200px)
- ✅ **Tablet**: Pantallas medianas (768-1199px)
- ✅ **Móvil**: Pantallas pequeñas (<768px)

### Navegación
- **Sidebar**: Menú lateral con iconos
- **Breadcrumbs**: Navegación clara
- **Filtros**: Búsqueda avanzada en listados
- **Paginación**: 15 registros por página

### Validaciones
- **Formularios**: Validación en tiempo real
- **Base de Datos**: Restricciones de integridad
- **Frontend**: Mensajes de error claros
- **Backend**: Validaciones robustas

---

## 🎨 PERSONALIZACIÓN

### Cambiar Colores
Editar archivo `resources/views/layouts/app.blade.php`:
```css
:root {
    --primary-color: #2c3e50;    /* Cambiar color principal */
    --secondary-color: #3498db;  /* Cambiar color secundario */
}
```

### Agregar Nuevos Campos
1. Crear migración: `php artisan make:migration add_campo_to_tabla`
2. Actualizar modelo: Agregar campo a `$fillable`
3. Actualizar vista: Modificar formulario
4. Actualizar controlador: Agregar validación

### Agregar Nuevos Reportes
1. Crear método en `ReporteController`
2. Crear vista en `resources/views/reportes/`
3. Agregar ruta en `routes/web.php`
4. Actualizar menú de reportes

---

## 📊 MÉTRICAS DEL PROYECTO

- **Líneas de Código**: ~4,700 líneas
- **Archivos PHP**: 25+ archivos
- **Vistas Blade**: 12+ templates
- **Modelos**: 5 modelos Eloquent
- **Controladores**: 4 controladores
- **Migraciones**: 5 migraciones
- **Seeders**: 4 seeders

---

## 🚀 PRÓXIMOS PASOS

### Para Desarrollo
1. **Fork** del repositorio
2. **Clone** local
3. **Branch** para nuevas funcionalidades
4. **Commit** cambios
5. **Pull Request** para revisión

### Para Producción
1. Configurar servidor web (Apache/Nginx)
2. Configurar base de datos MySQL
3. Configurar SSL/HTTPS
4. Configurar backup automático
5. Configurar monitoreo

---

## 📞 SOPORTE

### Documentación
- **README.md**: Documentación general
- **GUIA_DEL_PROTOTIPO.md**: Guía técnica completa
- **DIAGRAMAS_BD.md**: Diagramas de base de datos
- **DOCKER.md**: Configuración Docker
- **DEVELOPMENT.md**: Scripts de desarrollo

### Contacto
- **Desarrollador**: [Tu nombre]
- **Email**: [Tu email]
- **GitHub**: [Tu repositorio]

---

## ✅ CHECKLIST DE INSTALACIÓN

- [ ] PHP 8.3+ instalado
- [ ] Composer instalado
- [ ] Proyecto clonado
- [ ] Dependencias instaladas (`composer install`)
- [ ] Clave generada (`php artisan key:generate`)
- [ ] Base de datos creada (`php artisan migrate:fresh --seed`)
- [ ] Servidor ejecutándose (`php artisan serve`)
- [ ] Acceso a http://localhost:8000
- [ ] Dashboard cargando correctamente
- [ ] Datos de prueba visibles

---

**¡El sistema está listo para usar! 🎉**

*Desarrollado con ❤️ para la gestión eficiente de pólizas de seguros*
