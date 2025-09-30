# Configuración de Base de Datos - Colegio Santa María de Jesús

## 📋 Pasos para configurar la base de datos con XAMPP

### 1. Configurar el archivo .env

Copia el archivo `.env.example` a `.env` (si no existe, créalo) y configura las siguientes variables:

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

### 2. Crear la base de datos en XAMPP

1. Abre XAMPP Control Panel
2. Inicia los servicios **Apache** y **MySQL**
3. Haz clic en el botón **Admin** de MySQL (o ve a http://localhost/phpmyadmin)
4. Crea una nueva base de datos:
   - Nombre: `iep_colegio`
   - Collation: `utf8mb4_unicode_ci`

### 3. Ejecutar las migraciones

Abre una terminal en la carpeta del proyecto y ejecuta:

```bash
# Generar la clave de aplicación
php artisan key:generate

# Ejecutar las migraciones para crear las tablas
php artisan migrate
```

## 📊 Estructura de la Base de Datos

El sistema creará las siguientes tablas:

### **teachers** (Docentes)
- id
- name (nombre completo)
- dni (8 caracteres, único)
- course (curso a cargo)
- grade (grado: inicial, primaria, secundaria)
- email
- phone
- timestamps

### **parents** (Padres de Familia)
- id
- name
- dni (8 caracteres, único)
- email
- phone
- address
- timestamps

### **students** (Alumnos)
- id
- name
- dni (8 caracteres, único)
- grade
- level
- teacher_id (relación con teachers)
- parent_id (relación con parents)
- timestamps

### **attendances** (Asistencias de Docentes)
- id
- teacher_id
- date
- status (presente, ausente, tardanza)
- timestamps

### **student_attendances** (Asistencias de Alumnos)
- id
- student_id
- date
- status (presente, ausente, tardanza)
- timestamps

### **materials** (Materiales Educativos)
- id
- teacher_id
- title
- description
- file_path
- grade
- timestamps

### **tasks** (Tareas)
- id
- student_id
- title
- description
- due_date
- status (pendiente, completada, retrasada)
- timestamps

### **enrollments** (Matrículas)
- id
- fullname
- birthdate
- level
- grade
- parent_name
- phone
- email
- address
- status (pendiente, aprobada, rechazada)
- timestamps

## 🚀 Rutas Disponibles

### Rutas Públicas
- `/` - Página de inicio
- `/historia` - Historia del colegio
- `/noticias` - Noticias
- `/ubicacion` - Ubicación del colegio
- `/matricula` - Formulario de matrícula

### Rutas de Administrador
- `/admin` - Panel de administrador
- POST `/admin/teachers` - Registrar docente
- POST `/admin/attendance` - Registrar asistencia de docente

### Rutas de Docente
- `/teacher` - Panel del docente
- POST `/teacher/students` - Registrar alumno
- POST `/teacher/materials` - Subir material

### Rutas de Alumno
- `/student` - Panel del alumno
- `/student/attendance` - Ver asistencias
- `/student/materials` - Ver materiales

### Rutas de Padre de Familia
- `/parent` - Panel del padre
- `/parent/child-attendance` - Asistencias del hijo
- `/parent/child-tasks` - Tareas del hijo

## 🔧 Comandos Útiles

```bash
# Ejecutar el servidor de desarrollo
php artisan serve

# Ver las rutas disponibles
php artisan route:list

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Revertir migraciones (eliminar todas las tablas)
php artisan migrate:rollback

# Revertir y volver a ejecutar migraciones
php artisan migrate:refresh

# Ejecutar migraciones con datos de prueba (si existen seeders)
php artisan migrate:fresh --seed
```

## ✅ Verificación

Para verificar que todo está funcionando correctamente:

1. Ejecuta `php artisan serve`
2. Abre tu navegador en `http://localhost:8000`
3. Deberías ver la página de inicio del Colegio Santa María de Jesús
4. Navega a las diferentes secciones para verificar que todo funciona

## 📝 Notas Importantes

- Asegúrate de que XAMPP esté corriendo antes de ejecutar las migraciones
- El usuario por defecto de MySQL en XAMPP es `root` sin contraseña
- Si cambias la contraseña de MySQL, actualiza el archivo `.env`
- Los archivos subidos se guardarán en `storage/app/public`
- Para acceder a los archivos públicos, ejecuta: `php artisan storage:link`

## 🆘 Problemas Comunes

### Error: "Access denied for user 'root'@'localhost'"
- Verifica que MySQL esté corriendo en XAMPP
- Verifica las credenciales en el archivo `.env`

### Error: "Base table or view not found"
- Ejecuta las migraciones: `php artisan migrate`

### Error: "No application encryption key has been specified"
- Ejecuta: `php artisan key:generate`

## 📧 Contacto

Para soporte técnico, contacta al equipo de desarrollo.
