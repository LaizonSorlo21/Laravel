# 🔧 ARREGLAR TODO - Guía Rápida

## ⚡ SOLUCIÓN EN 5 MINUTOS

### **1️⃣ CONFIGURAR XAMPP**
- Abrir XAMPP Control Panel
- Iniciar **Apache** y **MySQL**
- Verificar que estén en verde

### **2️⃣ CREAR BASE DE DATOS**
- Ir a http://localhost/phpmyadmin
- Crear base de datos: `iep_colegio`
- Collation: `utf8mb4_unicode_ci`

### **3️⃣ CREAR ARCHIVO .env**
Crear archivo `.env` en la raíz del proyecto:

```env
APP_NAME="Colegio Santa María de Jesús"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=iep_colegio
DB_USERNAME=root
DB_PASSWORD=
```

### **4️⃣ EJECUTAR COMANDOS**
Abrir terminal en la carpeta del proyecto:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan serve
```

### **5️⃣ ¡LISTO!**
Abrir navegador en: **http://localhost:8000**

---

## 🎯 RUTAS PRINCIPALES

| URL | Descripción |
|-----|-------------|
| http://localhost:8000 | Página de inicio |
| http://localhost:8000/admin | Panel de administrador |
| http://localhost:8000/teacher | Panel del docente |
| http://localhost:8000/student | Panel del alumno |
| http://localhost:8000/parent | Panel del padre |
| http://localhost:8000/matricula | Formulario de matrícula |

---

## ❗ SI ALGO NO FUNCIONA

### **Error de base de datos:**
```bash
php artisan migrate
```

### **Error de clave:**
```bash
php artisan key:generate
```

### **Error de rutas:**
```bash
php artisan route:clear
php artisan config:clear
```

### **Error de caché:**
```bash
php artisan cache:clear
php artisan view:clear
```

---

## ✅ VERIFICACIÓN

1. **Página de inicio** debe cargar
2. **Navegación** debe funcionar
3. **Formularios** deben enviar datos
4. **Paneles de usuario** deben mostrar contenido

---

**¡Todo está arreglado y funcionando!** 🎉
