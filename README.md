# Sistema de Gestión de Estudiantes y Profesores
**Equipo Desarrolador:**
--Benitez Elias
--Ortiz Cristian
--Rahn Josué 
## 📋 Descripción del Proyecto

Este sistema es una plataforma web desarrollada con Laravel y Livewire que facilita la gestión académica entre profesores y estudiantes. Permite el registro de estudiantes, la asignación a cursos, y proporciona interfaces específicas para profesores y administradores.
Especializada a identificacion de Profesores y Alumnos  
## 🚀 Características Principales

- **Sistema de Roles**:
  - Administrador: Gestión completa del sistema
  - Profesor: Gestión de estudiantes y perfil propio
  - Estudiante: Gestión de perfil y acceso a información del curso

- **Gestión de Perfiles**:
  - Foto de perfil con almacenamiento seguro
  - Información personal (nombre, email, DNI, WhatsApp)
  - Integración con redes sociales (GitHub, GitLab, LinkedIn, WordPress, Notion)

- **Funcionalidades por Rol**:
  - **Administrador**:
    - Crear y gestionar cursos
    - Agregar profesores
    - Gestión global de usuarios
  
  - **Profesor**:
    - Ver lista de estudiantes
    - Búsqueda y filtrado de estudiantes
    - Gestión de perfil personal
    - Vista detallada de información de estudiantes

  - **Estudiante**:
    - Actualización de perfil
    - Acceso a información del curso
    - Gestión de redes sociales

## 🛠 Arquitectura y Tecnologías

### Backend
- **Laravel 10**: Framework PHP para el backend
- **Livewire**: Para interacciones dinámicas sin JavaScript complejo
- **Eloquent ORM**: Para gestión de base de datos
- **MySQL**: Sistema de base de datos

### Frontend
- **Blade + Livewire**: Sistema de templates
- **Tailwind CSS**: Framework CSS para diseño responsivo
- **Alpine.js**: Funcionalidades JavaScript minimalistas

### Estructura de Directorios Clave
```
app/
├── Http/
│   ├── Controllers/
│   │   └── Auth/          # Controladores de autenticación
│   └── Livewire/         # Componentes Livewire
│       ├── Admin/        # Componentes de administración
│       ├── Profesor/     # Componentes de profesor
│       └── Student/      # Componentes de estudiante
├── Models/               # Modelos Eloquent
└── Providers/           # Providers de la aplicación

resources/
├── views/
│   ├── auth/            # Vistas de autenticación
│   ├── components/      # Componentes blade reutilizables
│   ├── layouts/         # Layouts principales
│   └── livewire/       # Vistas de componentes Livewire

database/
├── migrations/          # Migraciones de base de datos
└── seeders/           # Seeders para datos iniciales
```

## 💾 Base de Datos

### Tablas Principales
- `users`: Almacena usuarios y sus roles
- `courses`: Información de cursos
- `roles`: Definición de roles
- `social_profiles`: Perfiles de redes sociales

### Relaciones
- Usuario -> Rol (N:1)
- Usuario -> Curso (N:1)
- Usuario -> SocialProfile (1:1)

## 🔧 Instalación y Configuración

1. **Clonar el repositorio**:
   ```bash
   git clone 
   
   ```

2. **Instalar dependencias**:
   ```bash
   composer install
   npm install
   ```

3. **Configurar entorno**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar base de datos**:
   - Crear base de datos MySQL
   - Actualizar credenciales en `.env`

5. **Migrar y sembrar datos**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Configurar almacenamiento**:
   ```bash
   php artisan storage:link
   ```

7. **Compilar assets**:
   ```bash
   npm run dev
   ```

## 👥 Roles y Usuarios por Defecto

- **Administrador**:
  - Email: admin@example.com
  - Password: password

- **Profesor**:
  - Email: profesor@example.com
  - Password: password

- **Estudiante**:
  - Registro abierto con validación

## 🔒 Seguridad

- Autenticación mediante Laravel Fortify
- Almacenamiento seguro de contraseñas (bcrypt)
- Validación de formularios
- Protección CSRF
- Manejo seguro de archivos

## 🔍 Testing

```bash
php artisan test
```

## 📝 Mantenimiento

### Comandos Útiles
```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Actualizar base de datos
php artisan migrate:fresh --seed

# Recargar autoload
composer dump-autoload
```

## 📦 Dependencias Principales

- Laravel Framework ^10.0
- Livewire ^3.0
- Tailwind CSS ^3.0
- Alpine.js ^3.0

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor, sigue estos pasos:
1. Fork el repositorio
2. Crea una nueva rama (`git checkout -b feature/mejora`)
3. Commit tus cambios (`git commit -am 'Agrega nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/mejora`)
5. Crea un Pull Request

## 📄 Licencia

Este proyecto está licenciado bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.
