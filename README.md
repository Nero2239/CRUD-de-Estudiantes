# 📚 CRUD de Estudiantes - Guía de Instalación y Uso

## Descripción del Proyecto

Sistema completo de gestión de estudiantes y carreras desarrollado con **Laravel 12** y **Tailwind CSS**. Implementa un CRUD funcional con validaciones, relaciones de base de datos y una interfaz responsiva.

---

## ⚙️ Requisitos Previos

- **PHP** >= 8.2
- **Composer** (gestor de paquetes de PHP)
- **Node.js** >= 16 (para herramientas de frontend)
- **MySQL** >= 5.7 o **MariaDB**
- **Git** (recomendado)

---

## 📦 Instalación

### 1. Clonar o descargar el proyecto

```bash
cd "c:\Users\elchi\Documents\Actividades\6° semestre\Web\Unidad 3\CRUD de estudiantes"
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Instalar dependencias de Node.js (Frontend)

```bash
npm install
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

Usando PHPMyAdmin o línea de comandos MySQL:

```sql
CREATE DATABASE crud_estudiantes;
```

### 6. Configurar el archivo `.env`

Edita el archivo `.env` en la raíz del proyecto:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_estudiantes
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Ejecutar las migraciones

```bash
php artisan migrate
```

Esto creará las tablas `carreras` y `estudiantes` en tu base de datos.

### 8. (Opcional) Llenar la base de datos con datos de prueba

Si lo deseas, puedes crear seeders. Por ahora ejecuta manualmente las migraciones.

---

## 🚀 Ejecutar la Aplicación

### Opción 1: Servidor integrado de PHP

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

La aplicación estará disponible en: **http://127.0.0.1:8000**

> Nota: el servidor local ya se ha iniciado y respondía correctamente en esa dirección.

### Opción 1b: Usar el archivo de inicio incluido

```bash
iniciar-servidor.bat
```

### Opción 2: Usando Valet (Laravel Valet)

Si tienes Valet instalado:

```bash
valet link
valet open
```

### Opción 3: Servidor web local (Apache/Nginx)

Configura el virtual host para apuntar a la carpeta `public` del proyecto.

---

## 📁 Estructura del Proyecto

```
CRUD de estudiantes/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── EstudianteController.php    # CRUD de estudiantes
│   │       └── CarreraController.php        # CRUD de carreras
│   └── Models/
│       ├── Estudiante.php                   # Modelo de estudiante
│       └── Carrera.php                      # Modelo de carrera
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_carreras_table.php
│       └── 2024_01_01_000002_create_estudiantes_table.php
├── resources/
│   └── views/
│       ├── layout/
│       │   └── app.blade.php               # Layout principal
│       ├── estudiantes/
│       │   ├── index.blade.php             # Listar estudiantes
│       │   ├── create.blade.php            # Crear estudiante
│       │   ├── edit.blade.php              # Editar estudiante
│       │   └── show.blade.php              # Detalles del estudiante
│       ├── carreras/
│       │   ├── index.blade.php             # Listar carreras
│       │   ├── create.blade.php            # Crear carrera
│       │   └── edit.blade.php              # Editar carrera
│       └── welcome.blade.php               # Página de inicio
├── routes/
│   └── web.php                             # Rutas de la aplicación
├── config/
│   └── database.php                        # Configuración de BD
├── .env                                    # Variables de entorno
├── composer.json                           # Dependencias PHP
└── package.json                            # Dependencias NPM
```

---

## 🔑 Funcionalidades Principales

### 👥 Gestión de Estudiantes

- **Crear**: Registrar nuevo estudiante (nombre, correo, carrera, semestre)
- **Leer**: Listar todos los estudiantes con paginación
- **Actualizar**: Editar datos de un estudiante existente
- **Eliminar**: Borrar un estudiante de la base de datos
- **Ver detalles**: Consultar información completa de un estudiante

**Ruta base**: `/estudiantes`

**Métodos HTTP**:
- `GET /estudiantes` - Listar todos
- `GET /estudiantes/create` - Formulario crear
- `POST /estudiantes` - Guardar nuevo
- `GET /estudiantes/{id}/edit` - Formulario editar
- `PUT /estudiantes/{id}` - Actualizar
- `DELETE /estudiantes/{id}` - Eliminar
- `GET /estudiantes/{id}` - Ver detalles

### 🎓 Gestión de Carreras

- **Crear**: Registrar nueva carrera (nombre, código, descripción)
- **Leer**: Listar todas las carreras con contador de estudiantes
- **Actualizar**: Editar datos de una carrera
- **Eliminar**: Borrar carrera (con validación: no puede tener estudiantes)

**Ruta base**: `/carreras`

**Métodos HTTP**:
- `GET /carreras` - Listar todas
- `GET /carreras/create` - Formulario crear
- `POST /carreras` - Guardar nueva
- `GET /carreras/{id}/edit` - Formulario editar
- `PUT /carreras/{id}` - Actualizar
- `DELETE /carreras/{id}` - Eliminar (validación)

---

## 🗄️ Esquema de Base de Datos

### Tabla: `carreras`

```sql
CREATE TABLE carreras (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) UNIQUE NOT NULL,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Tabla: `estudiantes`

```sql
CREATE TABLE estudiantes (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    correo VARCHAR(255) UNIQUE NOT NULL,
    carrera_id BIGINT UNSIGNED NOT NULL,
    semestre INT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE CASCADE
);
```

---

## ✅ Validaciones Implementadas

### Para Estudiantes:
- ✓ Nombre: requerido, máximo 255 caracteres
- ✓ Correo: requerido, formato válido, único en la BD
- ✓ Carrera: requerida, debe existir en la BD
- ✓ Semestre: requerido, número entre 1 y 10

### Para Carreras:
- ✓ Nombre: requerido, máximo 255 caracteres, único
- ✓ Código: requerido, máximo 50 caracteres, único
- ✓ Descripción: opcional

---

## 🎨 Estilos y Diseño

- **Framework CSS**: Tailwind CSS (incluido vía CDN)
- **Estilo**: Tema Stellar Blade con aspecto futurista, neón y paneles espaciales
- **Responsividad**: Diseño adaptativo para móviles, tablets y desktop
- **Componentes**: Botones, cards, badges, tablas y formularios estilizados

---

## 🧪 Pruebas Manuales

### 1. Crear una Carrera

1. Ir a `/carreras`
2. Hacer clic en "➕ Nueva Carrera"
3. Llenar el formulario:
   - Nombre: "Ingeniería en Sistemas"
   - Código: "INF01"
   - Descripción: "Descripción..."
4. Guardar

### 2. Crear un Estudiante

1. Ir a `/estudiantes`
2. Hacer clic en "➕ Nuevo Estudiante"
3. Llenar el formulario:
   - Nombre: "Juan Pérez"
   - Correo: "juan@example.com"
   - Carrera: Seleccionar la creada
   - Semestre: 3
4. Guardar

### 3. Editar

1. En la tabla, hacer clic en "✏️ Editar"
2. Modificar los datos
3. Guardar cambios

### 4. Eliminar

1. En la tabla, hacer clic en "🗑️ Eliminar"
2. Confirmar en el cuadro de diálogo

---

## 🐛 Solución de Problemas

### Error: "Class 'App\Models\Estudiante' not found"

**Solución**: Verifica que los archivos estén en las carpetas correctas:
- `app/Models/Estudiante.php`
- `app/Models/Carrera.php`

### Error: "SQLSTATE[HY000]: General error: 1030"

**Solución**: La tabla no existe. Ejecuta:
```bash
php artisan migrate
```

### Error: "SQLSTATE[42S02]: Table not found"

**Solución**: La base de datos no existe o no está configurada. Verifica `.env`:
```bash
php artisan migrate:fresh
```

### La página no carga estilos CSS

**Solución**: Tailwind CSS se carga desde CDN. Verifica tu conexión a internet.

---

## 📋 Checklist de Evaluación

- ✅ Migraciones correctamente definidas
- ✅ Modelos con relaciones configuradas
- ✅ Controladores con métodos CRUD
- ✅ Validaciones funcionales
- ✅ Vistas coherentes y responsivas
- ✅ Layout base organizado
- ✅ Mensajes de éxito/error
- ✅ Rutas RESTful
- ✅ Código limpio y comentado
- ✅ Relación uno-a-muchos (Carrera → Estudiantes)

---

## 📚 Recursos Útiles

- [Documentación Laravel](https://laravel.com/docs)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [Laravel Blade Templating](https://laravel.com/docs/blade)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

---

## 👨‍💻 Autor

-Nombre completo: Ruiz Diaz Miguel Angel
-Carrera: Ing. Tics
-Correo institucional: 23151228@aguascalientes.tecnm.mx

---

## Notas Importantes

1. **Clave de Aplicación**: Genera una nueva con `php artisan key:generate`
2. **Seguridad**: En producción, usa variables de entorno seguras
3. **Base de Datos**: No olvides crear la BD antes de ejecutar migraciones
4. **CSRF**: Laravel incluye protección CSRF en formularios automáticamente
5. **Relaciones**: Las migraciones incluyen `ON DELETE CASCADE` para integridad referencial

### ✨ Reflexión final

Comparte brevemente tu experiencia durante el desarrollo del proyecto.  
Puedes responder a preguntas como:

- ¿Qué fue lo más fácil o lo más difícil de realizar?  
    Lo más difícil para mí fue la vinculación del proyecto con la base de datos de Laragon, ya que asegurar que la configuración fuera correcta me tomó bastante tiempo. También se me complicó mucho la parte del diseño, especialmente el manejo de las imágenes y su centrado; aunque solo era un enlace, tuve muchos problemas con el fondo y la alineación para que se viera como yo quería.
    
- ¿Qué parte disfrutaste más del desarrollo?  
   La parte que más disfruté fue experimentar con los colores y modificarlos, aunque a veces fue estresante, fue divertido, admito que use IA para el diseño, ya que la paleta de colores era
   dificil de consegui debido a que me estaba basando al diseño de un juego, y no sabia bien 
   los colores a utilizar.

- ¿Qué conceptos nuevos aprendiste?  
    La integración de Laragon con la BD: Aprendi a vincular el entorno de desarrollo local con el gestor de bases de datos, permitiendo que la aplicación se comunique correctamente con el servidor MySQL.

    Gestión de Entornos (.env): Comprendi la importancia de configurar las variables de entorno para establecer la conexión entre el código de Laravel y la base de datos de manera segura y eficiente.

    Automatización con Migraciones: Aprendi a utilizar php artisan migrate para crear y estructurar las tablas (carreras y estudiantes) directamente desde el código, sin necesidad de crearlas manualmente en PHPMyAdmin.

    Implementación de Lógica PHP en Frameworks: Comprendi el uso de PHP como lenguaje de backend, integrándolo dentro de la arquitectura de Laravel para procesar la información del CRUD.

- ¿Cómo aplicarías lo aprendido en proyectos futuros?
   Esta practica sera util para proximos trabajos en los que involucren el desarrollo de una
   pagina web, ya que aqui se vio el como implementar una base de datos, como utilizar otra de las
   herramientas (PHP) para trabajar.
