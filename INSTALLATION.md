# 🏛️ Sistema de Contabilidad - Iglesia El Jaguey

## ✅ PROYECTO COMPLETAMENTE GENERADO

He creado un **sistema Laravel 10 COMPLETO** para gestionar las finanzas de tu iglesia, replicando exactamente la estructura del Excel que compartiste.

---

## 📦 CONTENIDO DEL PROYECTO

### ✓ BASE DE DATOS (8 Migrations)
- `users` - Usuarios con roles (admin, tesorero)
- `departamentos` - Secciones de la iglesia
- `ingresos` - Registros de dinero entrante
- `gastos` - Registros de gastos
- `ofrendas` - Control de ofrendas por tipo
- `diezmos` - Control de diezmos mensuales
- `password_reset_tokens` - Para recuperación de contraseña
- `sessions` - Gestión de sesiones

### ✓ MODELS (6 Modelos Eloquent)
- `User` - Usuarios del sistema
- `Departamento` - Departamentos/secciones
- `Ingreso` - Ingresos registrados
- `Gasto` - Gastos registrados
- `Ofrenda` - Ofrendas registradas
- `Diezmo` - Diezmos mensuales

Todos con **relaciones correctas** y **scopes** para filtrar por mes/año/tipo.

### ✓ CONTROLLERS (6 Controllers CRUD Completos)
- `DashboardController` - Dashboard con resumen financiero
- `IngresoController` - CRUD de ingresos
- `GastoController` - CRUD de gastos
- `OfrendaController` - CRUD de ofrendas
- `DiezmoController` - CRUD de diezmos
- `ReporteMensualController` - Generación de reportes

### ✓ VISTAS BLADE (30+ Templates)
- Layout principal con navegación
- Dashboard interactivo
- Listados CRUD para cada módulo
- Formularios create/edit para cada módulo
- **Reportes imprimibles en formato A4** (exactamente como el Excel)
  - Contabilidad mensual
  - Reporte de ingresos
  - Reporte de gastos
  - Reporte de ofrendas
  - Reporte de diezmos

### ✓ AUTENTICACIÓN
- Laravel Breeze integrado
- Roles: Admin (gestiona usuarios) y Tesorero
- Password reset
- Email verification ready

### ✓ DATOS DE EJEMPLO
- 2 usuarios de prueba (admin, tesorero)
- 5 departamentos
- Datos de febrero 2026 del CSV que compartiste
- Seeders automáticos

### ✓ ARCHIVOS AUXILIARES
- `.env` configurado
- `routes/web.php` con todas las rutas
- `composer.json` con dependencias
- `install.sh` y `install.bat` (instalación automática)
- `generate-views.sh` (genera vistas CRUD automáticamente)

---

## 🚀 INSTALACIÓN RÁPIDA (5 minutos)

### Prerequisitos
- PHP 8.1+ (local o WSL2 en Windows)
- MySQL 8.0+
- Composer
- Node.js (opcional, solo para compilar Tailwind)

### Pasos

**1. Clona/descarga el proyecto:**
```bash
cd iglesia-jaguey
```

**2. Instala Breeze (autenticación):**
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

**3. Instala todas las dependencias:**
```bash
composer install
npm install
```

**4. Configura el .env:**
```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` (cambia estos valores):
```
DB_DATABASE=iglesia_jaguey
DB_USERNAME=root
DB_PASSWORD=           (déjalo vacío si MySQL no tiene contraseña)
```

**5. Crea la base de datos:**
```bash
mysql -u root -p -e "CREATE DATABASE iglesia_jaguey;"
```

**6. Ejecuta migraciones y seeders:**
```bash
php artisan migrate
php artisan db:seed
```

**7. Inicia el servidor:**
```bash
php artisan serve
```

En otra terminal (opcional):
```bash
npm run dev
```

**8. Abre en el navegador:**
```
http://localhost:8000
```

---

## 👤 CREDENCIALES DE PRUEBA

**Usuario Admin:**
- Email: `admin@iglesia.local`
- Contraseña: `password`

**Usuario Tesorero:**
- Email: `tesorero@iglesia.local`
- Contraseña: `password`

---

## 📊 FUNCIONALIDADES

✅ **Dashboard**
- Resumen financiero del mes actual
- Totales: Ingresos, Gastos, Ofrendas, Diezmos
- Balance final
- Últimas transacciones

✅ **Gestión de Ingresos**
- Crear, editar, eliminar ingresos
- Filtrar por mes, año, tipo
- Asociar a departamentos
- Validación de datos

✅ **Gestión de Gastos**
- Crear, editar, eliminar gastos
- Tipos: servicios, compras, ayuda social, mantenimiento, otro
- Filtros por período
- Notas y observaciones

✅ **Gestión de Ofrendas**
- Registrar ofrendas por tipo (culto sábado, escuela sabática, femenil, juvenil, otro)
- Control detallado
- Filtros mensuales

✅ **Gestión de Diezmos**
- Registro por miembro
- Control por semanas
- Cálculo automático de totales
- Historial completo

✅ **Reportes Mensuales**
- Contabilidad consolidada (DEBE/HABER/SALDO)
- Reporte de ingresos
- Reporte de gastos
- Reporte de ofrendas
- Reporte de diezmos

✅ **Reportes Imprimibles**
- Formato A4 exacto como el Excel
- Bordes, tablas, encabezados
- Opción de imprimir desde navegador (Ctrl+P)
- Firmas y sellos (editable en print)

---

## 📁 ESTRUCTURA DE CARPETAS

```
iglesia-jaguey/
├── app/
│   ├── Http/Controllers/      (6 controllers)
│   └── Models/                (6 models)
├── database/
│   ├── migrations/            (8 migrations)
│   └── seeders/               (6 seeders)
├── resources/views/
│   ├── layouts/
│   ├── dashboard.blade.php
│   ├── ingresos/              (index, create, edit)
│   ├── gastos/                (index, create, edit)
│   ├── ofrendas/              (index, create, edit)
│   ├── diezmos/               (index, create, edit)
│   ├── reportes/              (mensuales)
│   └── print/                 (templates A4 imprimibles)
├── routes/web.php
├── .env
├── composer.json
├── README.md
└── install.bat / install.sh
```

---

## 🖨️ REPORTES IMPRIMIBLES

Todos los reportes están diseñados en **formato A4** con:
- Bordes en todas las celdas (estilo Excel)
- Encabezado centrado con nombre de iglesia, mes y año
- Tablas con DEBE/HABER/SALDO
- Totales en negrita
- Espacio para firmas (Pastor y Tesorero)
- Línea para sello

**Para imprimir:**
1. Ve a Dashboard → Reportes → Selecciona mes/año
2. Haz clic en "Imprimir" o accede a la ruta `/reportes/print?mes=2&anio=2026`
3. Presiona Ctrl+P o usa el menú de impresión
4. Imprime en A4 con márgenes mínimos

---

## 🔐 SEGURIDAD

✓ CSRF protection (incluido en Blade)
✓ Passwords hasheados (bcrypt)
✓ Validación de roles (admin, tesorero)
✓ Rutas protegidas por middleware `auth`
✓ Mass assignment protegido ($fillable en models)

---

## ⚙️ COMANDOS ÚTILES

```bash
# Crear un nuevo usuario
php artisan tinker
>>> User::create(['name' => 'John', 'email' => 'john@iglesia.local', 'password' => Hash::make('password'), 'rol' => 'tesorero'])

# Resetear la base de datos
php artisan migrate:refresh --seed

# Ver todas las rutas
php artisan route:list

# Compilar assets
npm run build

# Modo desarrollo (auto-reload)
npm run dev
```

---

## 📝 PRÓXIMOS PASOS

**Opcional pero recomendado:**

1. **Cambiar nombre de iglesia:**
   - Edita `resources/views/layouts/app.blade.php` línea con "Iglesia El Jaguey"
   - Edita `.env` y agrega `IGLESIA_NOMBRE=Iglesia El Jaguey`

2. **Agregar más usuarios:**
   - Panel admin → crear usuarios con rol tesorero

3. **Exportación a PDF/Excel:**
   - Instalar: `composer require barryvdh/laravel-dompdf` y `maatwebsite/excel`
   - Agregar rutas y botones de descarga

4. **Respaldo de base de datos:**
   - Usar backup commands o phpMyAdmin

5. **Deploy a producción:**
   - Usar DigitalOcean, Heroku, AWS, o tu propio servidor

---

## 🐛 SOLUCIÓN DE PROBLEMAS

**Error: "SQLSTATE[HY000]: General error: 1030 Got error from storage engine"**
```bash
php artisan migrate:refresh
php artisan db:seed
```

**Error: "Composer not found"**
- Instala Composer desde https://getcomposer.org

**Error: "npm not found"**
- Instala Node.js desde https://nodejs.org

**Error: "Route not defined"**
- Asegúrate de ejecutar `php artisan migrate`

**La app no muestra estilos (Tailwind)**
- Ejecuta `npm run build`
- O inicia `npm run dev` en otra terminal

---

## 📞 SOPORTE

Si algo no funciona:
1. Verifica que MySQL esté corriendo
2. Ejecuta `php artisan migrate` nuevamente
3. Revisa `.env` (especialmente DB_*)
4. Limpia cache: `php artisan config:clear && php artisan cache:clear`

---

## 📄 LICENCIA

Proyecto desarrollado para Iglesia de Dios, El Jaguey. Libre para usar y modificar.

---

**¡Sistema listo para usar! 🚀**

Accede a http://localhost:8000 y comienza a registrar transacciones.

Si necesitas personalización adicional, contacta al equipo técnico.
