# Sistema de Contabilidad - Iglesia El Jaguey

## Instrucciones de Instalación

Este es un **proyecto Laravel 10** completo para gestionar las finanzas de la iglesia.

### Requisitos
- PHP 8.1+
- MySQL 8.0+
- Composer
- Node.js (para TailwindCSS)

### Pasos de Instalación

1. **Clonar/descargar el proyecto:**
   ```bash
   git clone <repo> iglesia-jaguey
   cd iglesia-jaguey
   ```

2. **Instalar dependencias:**
   ```bash
   composer install
   npm install
   ```

3. **Configurar .env:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   
   Editar `.env` y configurar la base de datos:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=iglesia_jaguey
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Crear la base de datos:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE iglesia_jaguey;"
   ```

5. **Ejecutar migraciones y seeders:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Compilar assets (TailwindCSS):**
   ```bash
   npm run build
   ```

7. **Iniciar servidor:**
   ```bash
   php artisan serve
   ```

   La aplicación estará disponible en: http://localhost:8000

### Credenciales de Prueba

**Usuario Admin:**
- Email: `admin@iglesia.local`
- Contraseña: `password`

**Usuario Tesorero:**
- Email: `tesorero@iglesia.local`
- Contraseña: `password`

### Módulos Disponibles

- ✅ Autenticación (Admin, Tesorero)
- ✅ Gestión de Usuarios (solo Admin)
- ✅ CRUD Ingresos
- ✅ CRUD Gastos
- ✅ CRUD Ofrendas
- ✅ CRUD Diezmos
- ✅ CRUD Departamentos
- ✅ Dashboard con gráficos
- ✅ Reportes Mensuales
- ✅ Reportes Imprimibles (A4)
- ✅ Exportación a PDF
- ✅ Exportación a Excel

### Estructura del Proyecto

```
iglesia-jaguey/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── ingresos/
│   │   ├── gastos/
│   │   ├── ofrendas/
│   │   ├── diezmos/
│   │   ├── print/
│   │   └── layouts/
│   └── css/
├── routes/
│   ├── web.php
│   └── api.php
└── tests/
```

### Soporte

Para reportar errores o sugerencias, contactar al equipo técnico.

---

**Versión:** 1.0.0  
**Última actualización:** 2025-01-01
