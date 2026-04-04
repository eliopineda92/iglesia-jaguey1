# 🚀 INSTRUCCIONES PARA LARAGON - SIN DOCKER

Ya que estás usando **Laragon directamente** (no Docker), aquí está la forma correcta:

## ✅ Paso 1: Verificar que Laragon está corriendo

1. Abre **Laragon**
2. Haz clic en **Start All** o verifica que Apache/Nginx y MySQL están verdes

---

## ✅ Paso 2: Abrir Terminal en Laragon

1. En Laragon, haz clic derecho → **Terminal** (o **PowerShell/CMD**)
2. Te abrirá una terminal en `C:\laragon\www`
3. Navega: `cd iglesia-jaguey`

---

## ✅ Paso 3: Ejecutar Migraciones

Desde la terminal abierta en paso 2:

```bash
# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders (esto crea los usuarios)
php artisan db:seed
```

**Esto creará:**
- ✅ Todas las tablas
- ✅ Usuario Admin: `admin@iglesia.local` / `password`
- ✅ Usuario Tesorero: `tesorero@iglesia.local` / `password`
- ✅ Datos de ejemplo (ingresos, gastos, ofrendas, diezmos)

---

## ✅ Paso 4: Compilar Assets

Desde la misma terminal:

```bash
npm run build
```

---

## ✅ Paso 5: Acceder a la App

Abre en navegador:
- **http://localhost:8000**

Credenciales para login:
- Email: `admin@iglesia.local`
- Password: `password`

---

## 📌 TU PROBLEMA ACTUAL

Estabas intentando loguear con:
- ❌ Email: `admin@iglesia.com` (incorrecto)
- ❌ Password: `12345678` (incorrecto)

**Debes usar:**
- ✅ Email: `admin@iglesia.local`
- ✅ Password: `password`

---

## 🔄 Si Necesitas Crear tu Propio Usuario

Si prefieres crear un usuario con tus propias credenciales, desde la terminal:

```bash
php artisan tinker

# Dentro de tinker, ejecuta:
User::create([
    'name' => 'Tu Nombre',
    'email' => 'admin@iglesia.com',
    'password' => Hash::make('12345678'),
    'rol' => 'admin',
    'activo' => true
])

exit
```

---

## 📋 Resumen de Comandos

```bash
# 1. Migraciones
php artisan migrate

# 2. Seeders (crea datos)
php artisan db:seed

# 3. Compilar CSS/JS
npm run build

# 4. Acceder
# http://localhost:8000
# Login: admin@iglesia.local / password
```

---

## ✨ Después de Loguear

Deberías ver:
- ✅ Dashboard con gráficos
- ✅ Menú lateral con: Ingresos, Gastos, Ofrendas, Diezmos
- ✅ Reportes
- ✅ Administración de usuarios

Si no ves las vistas, significa que **las migraciones aún no se ejecutaron**.

---

## 🆘 Si Aún Tienes Problemas

### Verificar que BD está conectada
```bash
php artisan migrate:status
```

Debe mostrar un listado de migraciones con "Yes" en la columna Batch

### Verificar que seeders funcionan
```bash
php artisan tinker
User::all()  # Debe mostrar los usuarios creados
exit
```

### Limpiar caché
```bash
php artisan cache:clear
php artisan config:clear
```

---

**¡Listo! Sigue estos pasos y todo funcionará!** 🎉
