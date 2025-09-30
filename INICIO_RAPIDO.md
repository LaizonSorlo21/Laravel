# 🚀 Inicio Rápido - Colegio Santa María de Jesús

## Pasos para iniciar el proyecto en 5 minutos

### 1️⃣ Abrir XAMPP
- Inicia **Apache** y **MySQL**

### 2️⃣ Crear Base de Datos
- Ve a http://localhost/phpmyadmin
- Crea una base de datos llamada: `iep_colegio`

### 3️⃣ Configurar .env
Crea un archivo `.env` en la raíz del proyecto con este contenido:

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

### 4️⃣ Ejecutar Comandos
Abre una terminal en la carpeta del proyecto:

```bash
# Instalar dependencias
composer install

# Generar clave
php artisan key:generate

# Crear tablas
php artisan migrate

# Crear enlace para archivos
php artisan storage:link

# Iniciar servidor
php artisan serve
```

### 5️⃣ ¡Listo! 🎉
Abre tu navegador en: **http://localhost:8000**

---

## 📍 Rutas Principales

| URL | Descripción |
|-----|-------------|
| http://localhost:8000 | Página de Inicio |
| http://localhost:8000/admin | Panel de Administrador |
| http://localhost:8000/teacher | Panel de Docente |
| http://localhost:8000/student | Panel de Alumno |
| http://localhost:8000/parent | Panel de Padre de Familia |
| http://localhost:8000/matricula | Formulario de Matrícula |

---

## ❗ Problemas Comunes

**Error: "Base table or view not found"**
```bash
php artisan migrate
```

**Error: "No encryption key"**
```bash
php artisan key:generate
```

**Error: "Access denied for user 'root'"**
- Verifica que MySQL esté corriendo en XAMPP
- Verifica las credenciales en `.env`

---

## 📚 Más Información

- **Documentación completa**: [README_PROYECTO.md](./README_PROYECTO.md)
- **Configuración de BD**: [CONFIGURACION_BASE_DE_DATOS.md](./CONFIGURACION_BASE_DE_DATOS.md)
- **Resumen del proyecto**: [RESUMEN_COMPLETADO.md](./RESUMEN_COMPLETADO.md)
