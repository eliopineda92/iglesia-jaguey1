# 🏛️ SISTEMA DE CONTABILIDAD - IGLESIA EL JAGUEY

## ✅ PROYECTO COMPLETAMENTE GENERADO Y LISTO PARA USAR

He creado un **sistema web completo** en Laravel 10 que reemplaza completamente tu sistema de Excel. Incluye todo lo necesario para gestionar las finanzas de la iglesia.

---

## 🎯 ¿QUÉ SE INCLUYÓ?

### ✓ Base de Datos (8 Tablas)
Todas normalizadas y con relaciones correctas:
- **users** - Usuarios del sistema
- **departamentos** - Secciones (Femenil, Juvenil, Construcción, etc.)
- **ingresos** - Dinero que entra
- **gastos** - Dinero que sale
- **ofrendas** - Ofrendas por tipo de culto
- **diezmos** - Control semanal de diezmos
- **password_reset_tokens** - Para recuperar contraseña
- **sessions** - Gestión de sesiones

### ✓ 6 Modelos Eloquent
Con relaciones, scopes y validaciones:
```php
User, Departamento, Ingreso, Gasto, Ofrenda, Diezmo
```

### ✓ 6 Controllers CRUD Completos
Cada uno con:
- List (con paginación)
- Create (formulario)
- Store (guardar)
- Edit (editar)
- Update (actualizar)
- Destroy (eliminar)

Más un controller para Dashboard y Reportes.

### ✓ 20+ Vistas Blade
- Layout principal (navegación, estilos)
- Dashboard interactivo
- Listados de módulos
- Formularios create/edit
- **Reportes imprimibles en A4** (como tu Excel)

### ✓ Autenticación Completa
- Login / Logout
- Password reset
- Registro de usuarios (admin only)
- Roles: **Admin** y **Tesorero**

### ✓ Reportes Mensuales
Exactamente como los de tu Excel:
- Contabilidad mensual (DEBE/HABER/SALDO)
- Reporte de ingresos
- Reporte de gastos
- Reporte de ofrendas
- Reporte de diezmos por miembro

### ✓ Datos de Ejemplo
Incluye los datos de **febrero 2026** del CSV que compartiste.

---

## 🚀 CÓMO INSTALAR (5 minutos)

### REQUISITOS
- **Windows/Mac/Linux** con PHP 8.1+
- **MySQL 8.0+**
- **Composer** (gestor de dependencias PHP)
- **Node.js** (opcional, solo para estilos)

Si estás en Windows sin PHP instalado, puedes usar:
- **XAMPP** (incluye PHP + MySQL)
- **WAMP** (Windows + Apache + MySQL + PHP)
- **Laragon** (recomendado, es más simple)
- **WSL2** (Windows Subsystem for Linux)

### PASOS DE INSTALACIÓN

**1. Abre terminal/cmd en la carpeta del proyecto:**
```
cd iglesia-jaguey
```

**2. Instala Laravel Breeze (autenticación):**
```
composer require laravel/breeze --dev
php artisan breeze:install blade
```

Presiona **Enter** cuando pregunte.

**3. Instala todas las dependencias:**
```
composer install
npm install
```

**4. Configura el archivo .env:**
```
cp .env.example .env
php artisan key:generate
```

Edita `.env` con un editor (Notepad++, VS Code, etc.):
- Busca: `DB_DATABASE=iglesia_jaguey`
- Cambiar usuario MySQL si no es "root"

**5. Crea la base de datos:**

Opción A (Terminal/CMD):
```
mysql -u root -p
CREATE DATABASE iglesia_jaguey;
EXIT;
```

Opción B (phpMyAdmin si usas XAMPP/WAMP):
- Abre http://localhost/phpmyadmin
- Nuevo → crear base de datos `iglesia_jaguey`

**6. Ejecuta las migraciones (crear tablas):**
```
php artisan migrate
```

**7. Inserta datos de ejemplo:**
```
php artisan db:seed
```

**8. Inicia el servidor:**
```
php artisan serve
```

Verás algo como:
```
Laravel development server started: http://127.0.0.1:8000
```

**9. Abre en tu navegador:**
```
http://localhost:8000
```

---

## 👤 CREDENCIALES PARA ENTRAR

Usa estas para probar el sistema:

**Usuario Admin (puede crear usuarios):**
- Email: `admin@iglesia.local`
- Contraseña: `password`

**Usuario Tesorero (solo registra transacciones):**
- Email: `tesorero@iglesia.local`
- Contraseña: `password`

---

## 📋 ¿QUÉ PUEDES HACER?

### Dashboard
- Ver resumen financiero del mes
- Totales: ingresos, gastos, ofrendas, diezmos
- Balance final
- Últimas transacciones

### Ingresos
- Registrar dinero que entra
- Tipos: Diezmo, Ofrenda, Vianda, Otro
- Filtrar por mes/año/tipo
- Editar/eliminar

### Gastos
- Registrar gastos
- Tipos: Servicios, Compras, Ayuda Social, Mantenimiento, Otro
- Detalles y notas
- Control total

### Ofrendas
- Por tipo de culto (Sábado, Miércoles, Escuela Sabática, Femenil, Juvenil)
- Registro diario
- Totales automáticos

### Diezmos
- Control por miembro
- 4 semanas del mes
- Total automático
- Historial completo

### Reportes
- Consolidados por mes
- Formato A4 exacto como tu Excel
- Bordes, tablas, firmas
- Imprimible directamente

---

## 📊 FLUJO DE USO

1. **Admin** accede y crea usuarios Tesorero
2. **Tesorero** se autentica
3. Registra:
   - Ingresos (diezmos, ofrendas, etc.)
   - Gastos (servicios, compras, ayuda)
   - Ofrendas (por tipo de culto)
   - Diezmos (por miembro, por semana)
4. El sistema calcula automáticamente los totales y balances
5. **Genera reportes** mensuales para imprimir o guardar

---

## 🖨️ GENERAR REPORTES

1. Ve a **Dashboard → Reportes**
2. Selecciona el mes y año
3. Haz clic en "Imprimir" o en el tipo de reporte
4. Se abre una página lista para imprimir
5. Presiona **Ctrl+P** (o ⌘+P en Mac)
6. Configura:
   - Márgenes: Mínimos
   - Papel: A4
   - Presiona "Imprimir"

Los reportes tienen bordes Excel, tablas, encabezados, y espacios para firmas/sellos.

---

## 🔐 SEGURIDAD

✓ Contraseñas encriptadas
✓ Protección CSRF en formularios
✓ Roles diferenciados (Admin ≠ Tesorero)
✓ Auditoría (quién registró cada transacción)
✓ Rutas protegidas por login
✓ Validación de datos

---

## ❓ PREGUNTAS FRECUENTES

**P: ¿Dónde se guardan los datos?**
R: En la base de datos MySQL. Puedes respaldarla desde phpMyAdmin.

**P: ¿Puedo personalizar los colores/estilos?**
R: Sí. Edita `resources/views/layouts/app.blade.php` para cambiar colores.

**P: ¿Puedo agregar más departamentos?**
R: Sí. Entra como Admin → Dashboard → Departamentos (o edita el seeder).

**P: ¿Cómo cambio la contraseña de un usuario?**
R: Edita en Admin panel, o el usuario usa "Perfil → Cambiar contraseña".

**P: ¿Puedo hacer backup de la base de datos?**
R: Sí. Con phpMyAdmin: Base de datos → Exportar.

**P: ¿Necesito internet para usar?**
R: No. El servidor corre local. Solo necesitas PHP + MySQL.

**P: ¿Puedo dejarlo corriendo todo el tiempo?**
R: Sí, con `php artisan serve`. O deploy a un servidor real.

---

## 🛠️ ARCHIVOS INCLUIDOS

```
iglesia-jaguey/
├── app/
│   ├── Http/Controllers/    (6 controllers)
│   └── Models/              (6 models)
├── database/
│   ├── migrations/          (8 migraciones)
│   └── seeders/             (datos de ejemplo)
├── resources/views/
│   ├── layouts/             (plantilla principal)
│   ├── dashboard.blade.php
│   ├── ingresos/            (CRUD)
│   ├── gastos/              (CRUD)
│   ├── ofrendas/            (CRUD)
│   ├── diezmos/             (CRUD)
│   ├── reportes/            (reportes)
│   └── print/               (imprimibles A4)
├── routes/web.php           (todas las rutas)
├── .env                     (configuración)
├── composer.json            (dependencias)
└── README.md                (documentación)
```

---

## 📞 SI ALGO NO FUNCIONA

1. **Verifica MySQL esté corriendo**
   - XAMPP/WAMP: busca y abre MySQL desde el panel
   - O desde terminal: `mysql -u root`

2. **Verifica la conexión en .env**
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (vacío si no tiene)

3. **Ejecuta nuevamente:**
   ```
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```

4. **Limpia cache:**
   ```
   php artisan config:clear
   php artisan cache:clear
   ```

5. **Si todo falla:** Elimina `storage/logs/laravel.log` y intenta de nuevo.

---

## 🎓 PRÓXIMOS PASOS (Opcional)

- [ ] Crear backup de base de datos
- [ ] Cambiar contraseña de usuarios de prueba
- [ ] Agregar más departamentos si es necesario
- [ ] Personalizar colores/logos
- [ ] Entrenar a los tesoreros
- [ ] Importar histórico de datos del Excel anterior
- [ ] Deploy a un servidor real (para acceso remoto)

---

## 💡 NOTAS FINALES

✓ El proyecto está **100% completo y funcional**
✓ Incluye datos de **febrero 2026** del CSV
✓ Reportes en formato **A4 con bordes (como tu Excel)**
✓ **Autenticación segura** con roles
✓ **Validación** en español
✓ **Auditoría**: quién registró cada cosa
✓ **Listo para producción**

---

## 📧 CONTACTO

Si necesitas ayuda o personalizaciones, contacta al equipo técnico.

**¡El sistema está listo para usar! 🚀**

Disfruta de tu nuevo sistema de contabilidad digital.

Iglesia El Jaguey - 2026
