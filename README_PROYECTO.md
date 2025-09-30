# 🎓 Sistema de Gestión Escolar - Colegio Santa María de Jesús

Sistema web completo para la gestión del Colegio Santa María de Jesús, desarrollado con Laravel y diseñado para facilitar la administración educativa.

## 📋 Descripción

Sistema integral que permite la gestión de:
- **Administradores**: Gestión de docentes y asistencias
- **Docentes**: Gestión de alumnos, materiales y comunicados
- **Alumnos**: Visualización de asistencias y materiales
- **Padres de Familia**: Seguimiento de asistencias y tareas de sus hijos
- **Matrículas**: Sistema de inscripción para nuevos alumnos

## 🚀 Características

### Para Administradores
- ✅ Registro de docentes
- ✅ Control de asistencias de docentes
- ✅ Gestión de datos del personal

### Para Docentes
- ✅ Gestión de lista de alumnos
- ✅ Subida de materiales educativos
- ✅ Publicación de notificaciones y comunicados
- ✅ Registro de tareas

### Para Alumnos
- ✅ Visualización de asistencias
- ✅ Acceso a materiales de clase
- ✅ Consulta de tareas

### Para Padres de Familia
- ✅ Seguimiento de asistencias del hijo(a)
- ✅ Visualización de tareas y actividades
- ✅ Acceso a información del colegio

### Público General
- ✅ Información del colegio (historia, misión, visión)
- ✅ Noticias y eventos
- ✅ Ubicación y contacto
- ✅ Sistema de matrícula en línea

## 🛠️ Tecnologías Utilizadas

- **Backend**: Laravel 11
- **Frontend**: Blade Templates, CSS3, JavaScript
- **Base de Datos**: MySQL
- **Iconos**: Font Awesome
- **Fuentes**: Google Fonts (Montserrat, Open Sans)

## 📦 Estructura del Proyecto

```
IEP/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php
│   │   ├── TeacherController.php
│   │   ├── StudentController.php
│   │   ├── ParentController.php
│   │   └── HomeController.php
│   └── Models/
│       ├── Teacher.php
│       ├── Student.php
│       ├── ParentModel.php
│       ├── Attendance.php
│       ├── StudentAttendance.php
│       ├── Material.php
│       ├── Task.php
│       └── Enrollment.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_teachers_table.php
│       ├── 2024_01_01_000002_create_parents_table.php
│       ├── 2024_01_01_000003_create_students_table.php
│       ├── 2024_01_01_000004_create_attendances_table.php
│       ├── 2024_01_01_000005_create_student_attendances_table.php
│       ├── 2024_01_01_000006_create_materials_table.php
│       ├── 2024_01_01_000007_create_tasks_table.php
│       └── 2024_01_01_000008_create_enrollments_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── home/
│       │   ├── index.blade.php
│       │   ├── historia.blade.php
│       │   ├── noticias.blade.php
│       │   ├── ubicacion.blade.php
│       │   └── matricula.blade.php
│       ├── admin/
│       │   └── index.blade.php
│       ├── teacher/
│       │   └── index.blade.php
│       ├── student/
│       │   └── index.blade.php
│       └── parent/
│           └── index.blade.php
├── routes/
│   └── web.php
└── public/
    ├── css/
    │   └── app.css
    └── js/
        └── app.js
```

## ⚙️ Instalación

### Requisitos Previos
- PHP >= 8.1
- Composer
- MySQL (XAMPP recomendado)
- Node.js y NPM (opcional, para compilar assets)

### Pasos de Instalación

1. **Clonar o ubicar el proyecto**
   ```bash
   cd IEP
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Configurar el archivo .env**
   ```bash
   # Copia el archivo de ejemplo (si existe)
   cp .env.example .env
   
   # O crea uno nuevo con estas configuraciones:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=iep_colegio
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generar la clave de aplicación**
   ```bash
   php artisan key:generate
   ```

5. **Crear la base de datos en MySQL**
   - Abre phpMyAdmin (http://localhost/phpmyadmin)
   - Crea una base de datos llamada `iep_colegio`

6. **Ejecutar las migraciones**
   ```bash
   php artisan migrate
   ```

7. **Crear enlace simbólico para archivos públicos**
   ```bash
   php artisan storage:link
   ```

8. **Iniciar el servidor de desarrollo**
   ```bash
   php artisan serve
   ```

9. **Acceder a la aplicación**
   - Abre tu navegador en: `http://localhost:8000`

## 📚 Documentación Adicional

- **[CONFIGURACION_BASE_DE_DATOS.md](./CONFIGURACION_BASE_DE_DATOS.md)**: Guía detallada para configurar la base de datos

## 🔐 Modelos y Relaciones

### Teachers (Docentes)
- Tiene muchas asistencias (Attendance)
- Tiene muchos alumnos (Student)
- Tiene muchos materiales (Material)

### Students (Alumnos)
- Pertenece a un docente (Teacher)
- Pertenece a un padre (ParentModel)
- Tiene muchas asistencias (StudentAttendance)
- Tiene muchas tareas (Task)

### Parents (Padres de Familia)
- Tiene muchos hijos (Student)

## 🌐 Rutas Principales

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/` | Página de inicio |
| GET | `/admin` | Panel de administrador |
| GET | `/teacher` | Panel del docente |
| GET | `/student` | Panel del alumno |
| GET | `/parent` | Panel del padre de familia |
| GET | `/matricula` | Formulario de matrícula |
| POST | `/admin/teachers` | Registrar docente |
| POST | `/admin/attendance` | Registrar asistencia |
| POST | `/teacher/materials` | Subir material |

Para ver todas las rutas disponibles:
```bash
php artisan route:list
```

## 🎨 Personalización

### Estilos
Los estilos están en `public/css/app.css`. Puedes modificarlos según tus necesidades.

### Scripts
Los scripts de JavaScript están en `public/js/app.js`.

### Vistas
Las vistas están en `resources/views/` y utilizan el motor de plantillas Blade de Laravel.

## 📝 Datos de Contacto del Colegio

- **Dirección**: Mz K Lt 7 Asc. San Carlos – Distrito de Santa Anita, Lima
- **Teléfono**: (01) 356-7890
- **Email**: info@santamariadejesus.edu.pe

## 🤝 Contribución

Si deseas contribuir al proyecto:
1. Crea una rama para tu funcionalidad
2. Realiza tus cambios
3. Asegúrate de que todo funcione correctamente
4. Crea un pull request

## 📄 Licencia

Este proyecto es de uso educativo para el Colegio Santa María de Jesús.

## 🆘 Soporte

Si encuentras algún problema:
1. Revisa la documentación de [CONFIGURACION_BASE_DE_DATOS.md](./CONFIGURACION_BASE_DE_DATOS.md)
2. Verifica los logs de Laravel en `storage/logs/laravel.log`
3. Contacta al equipo de desarrollo

---

**Desarrollado con ❤️ para el Colegio Santa María de Jesús**
