# GUÍA SIMPLE: SUBIR A GITHUB

## 🚀 MÉTODO MANUAL (SÚPER FÁCIL)

### Paso 1: Instalar Git
1. Ve a: **https://git-scm.com/download/win**
2. Descarga e instala Git
3. **Reinicia** PowerShell/CMD

### Paso 2: Verificar Git
Abre PowerShell y ejecuta:
```bash
git --version
```
Si aparece la versión, Git está instalado correctamente.

### Paso 3: Configurar Git (Solo la primera vez)
```bash
git config --global user.name "Tu Nombre Completo"
git config --global user.email "tu-email@github.com"
```

### Paso 4: Subir el Proyecto
Ejecuta estos comandos uno por uno:

```bash
# 1. Ir al directorio del proyecto
cd C:\laragon\www\gestor-polizas

# 2. Inicializar Git
git init

# 3. Agregar todos los archivos
git add .

# 4. Crear primer commit
git commit -m "Initial commit: Prototipo Gestor de Polizas completo"

# 5. Conectar con GitHub
git remote add origin https://github.com/CPX10/prototipo_gestor_polizas.git

# 6. Configurar rama principal
git branch -M main

# 7. Subir a GitHub
git push -u origin main
```

---

## 🔐 CONFIGURAR TOKEN DE GITHUB

### Crear Personal Access Token:
1. Ve a GitHub → **Settings** → **Developer settings**
2. **Personal access tokens** → **Tokens (classic)**
3. **Generate new token (classic)**
4. **Selecciona scopes**: ✅ `repo`, ✅ `workflow`
5. **Copia el token** (lo necesitarás como contraseña)

### Usar el Token:
Cuando Git te pida credenciales:
- **Usuario**: Tu nombre de usuario de GitHub
- **Contraseña**: El token que copiaste (NO tu contraseña real)

---

## 🎯 ALTERNATIVA: GITHUB DESKTOP

Si prefieres interfaz gráfica:

1. **Descargar**: https://desktop.github.com/
2. **Instalar** GitHub Desktop
3. **Iniciar sesión** con tu cuenta GitHub
4. **File** → **Add Local Repository**
5. **Seleccionar**: `C:\laragon\www\gestor-polizas`
6. **Publish repository** → Conectar con tu repo

---

## ✅ VERIFICAR SUBIDA

Una vez subido, verifica en:
**https://github.com/CPX10/prototipo_gestor_polizas**

Deberías ver todos estos archivos:
- ✅ `README.md`
- ✅ `GUIA_DEL_PROTOTIPO.md`
- ✅ `DIAGRAMAS_BD.md`
- ✅ `GUIA_INSTALACION_COMPAÑEROS.md`
- ✅ `DOCKER.md`
- ✅ `DEVELOPMENT.md`
- ✅ `Dockerfile`
- ✅ `docker-compose.yml`
- ✅ Carpeta `app/`
- ✅ Carpeta `database/`
- ✅ Carpeta `resources/`
- ✅ Y todos los demás archivos del proyecto

---

## 👥 COMPARTIR CON COMPAÑEROS

Una vez subido, tus compañeros pueden:

### Clonar el Repositorio:
```bash
git clone https://github.com/CPX10/prototipo_gestor_polizas.git
cd prototipo_gestor_polizas
```

### Seguir la Guía de Instalación:
```bash
# Leer la guía:
cat GUIA_INSTALACION_COMPAÑEROS.md

# O seguir los pasos:
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

---

## 🆘 SOLUCIÓN DE PROBLEMAS

### Error: "Git no encontrado"
- Instala Git desde: https://git-scm.com/download/win
- Reinicia PowerShell/CMD

### Error: "Authentication failed"
- Usa Personal Access Token como contraseña
- NO uses tu contraseña real de GitHub

### Error: "Repository already exists"
- El repo ya tiene contenido
- Usa: `git pull origin main` primero
- Luego: `git push origin main`

### Error: "Permission denied"
- Verifica que tengas permisos en el repo
- Usa el token correcto

---

## 📋 CHECKLIST FINAL

- [ ] Git instalado y funcionando
- [ ] Git configurado con nombre y email
- [ ] Token de GitHub creado
- [ ] Comandos ejecutados uno por uno
- [ ] Repositorio subido a GitHub
- [ ] Archivos visibles en GitHub
- [ ] Compañeros pueden clonar el repo
- [ ] Guía de instalación disponible

---

**¡Con estos comandos simples, subir tu proyecto será súper fácil! 🚀**
