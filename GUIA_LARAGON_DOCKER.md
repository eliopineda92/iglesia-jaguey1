# 🏃 CÓMO EJECUTAR CON LARAGON + DOCKER

## 🎯 Objetivo
Ejecutar tu proyecto Laravel en Docker mientras lo desarrollas en Laragon.

---

## 📋 Requisitos Previos

1. **Laragon instalado** en `C:\laragon`
2. **Docker Desktop** instalado y ejecutándose
3. **Git** (opcional, pero recomendado)

---

## 🚀 Paso 1: Verificar Docker está Activo

Abre PowerShell o CMD y verifica:

```bash
docker --version
docker compose --version
```

Debes ver:
```
Docker version 20.10+
Docker Compose version 2.0+
```

Si no funciona, inicia Docker Desktop.

---

## 🚀 Paso 2: Preparar Variables de Entorno

En PowerShell/CMD:

```bash
# Navegas a tu proyecto
cd C:\laragon\www\iglesia-jaguey

# Copias el archivo de ejemplo
copy .env.example .env
```

Abre `.env` con un editor de texto y verifica:
```env
DB_HOST=mysql          # ✅ Importante (docker)
APP_URL=http://localhost:8000
```

---

## 🚀 Paso 3: Iniciar Contenedores Docker

En PowerShell/CMD en `C:\laragon\www\iglesia-jaguey`:

```bash
# Construir imagenes e iniciar servicios
docker compose up --build -d
```

Esperarás ver:
```
[+] Running 4/4
 ✔ Container iglesia-mysql  Running
 ✔ Container iglesia-app    Running
 ✔ Container iglesia-phpmyadmin Running
 ✔ Container iglesia-mailpit Running
```

---

## 🚀 Paso 4: Ejecutar Migraciones

```bash
# Ejecutar migraciones con datos de prueba
docker exec iglesia-app php artisan migrate --seed
```

Verás:
```
Migrating: 2025_01_01_000001_create_users_table
Migrating: 2025_01_01_000002_create_password_reset_tokens_table
...
Database seeding completed successfully.
```

---

## 🚀 Paso 5: Compilar Assets (CSS + JS)

```bash
# Compilar Vite + TailwindCSS
docker exec iglesia-app npm run build
```

Verás:
```
packages/css modules 2.43 ms
✓ 45 modules transformed

build complete in 1.23s.
```

---

## ✅ ¡Listo! Abre tu Navegador

### 🌐 Aplicación Principal
**http://localhost:8000**

Credenciales:
- Email: `admin@iglesia.local`
- Password: `password`

### 🗄️ Gestor de Base de Datos
**http://localhost:8001**

- Usuario: `root`
- Password: `root_password`

### 📧 Gestor de Correos (Mailpit)
**http://localhost:8025**

(Sin contraseña, solo ver correos enviados)

---

## 🔄 Desarrollo Diario

### Editar Código
1. **Abre tu editor** (VS Code, PHPStorm, etc.)
2. **Edita archivos en** `C:\laragon\www\iglesia-jaguey`
3. **Actualiza navegador** para ver cambios
4. Los cambios se sincronizan automáticamente con Docker

### Ver Logs en Vivo
```bash
docker compose logs -f app
```

Cancela con `Ctrl+C`

### Crear Usuario de Prueba
```bash
docker exec -it iglesia-app php artisan tinker

# Dentro de tinker:
User::create([
    'name' => 'Juan Perez',
    'email' => 'juan@iglesia.local',
    'password' => Hash::make('password'),
    'role' => 'user'
])

exit
```

### Ejecutar Seeders
```bash
docker exec iglesia-app php artisan db:seed
```

### Migrar Solamente
```bash
docker exec iglesia-app php artisan migrate
```

---

## 🛑 Detener y Limpiar

### Pausar Contenedores (sin eliminar datos)
```bash
docker compose stop
```

### Reanudar
```bash
docker compose start
```

### Detener Completamente (sin eliminar volúmenes)
```bash
docker compose down
```

### Eliminarlo Todo (incluyendo BD)
```bash
docker compose down -v
```

---

## 🐛 Problemas Comunes en Laragon

### ❌ Error: "Port 8000 already in use"

**Causa:** Otro servicio usa puerto 8000

**Solución:**
```bash
# Editar docker-compose.yml
```

Encuentra esta sección:
```yaml
ports:
  - "8000:8000"
```

Cambia a:
```yaml
ports:
  - "8002:8000"  # Usa 8002 en lugar de 8000
```

Luego reinicia:
```bash
docker compose down
docker compose up -d
```

Accede a: **http://localhost:8002**

---

### ❌ Error: "Cannot connect to MySQL"

**Causa:** MySQL tardó en iniciar

**Solución:**
```bash
# Ver estado de MySQL
docker compose logs mysql

# Esperar 30 segundos y reintentar
docker exec iglesia-app php artisan migrate
```

---

### ❌ Error: "Assets not loading" (CSS/JS en blanco)

**Causa:** npm no compiló

**Solución:**
```bash
# Limpiar caché de navegador (F12 -> Cache -> Clear)

# Recompilar assets
docker exec iglesia-app npm run build

# Limpiar caché Laravel
docker exec iglesia-app php artisan cache:clear
```

---

### ❌ Error: "Permission denied" en storage

**Solución:**
```bash
docker exec iglesia-app chmod -R 755 storage bootstrap/cache
```

---

## 📱 Workflow Recomendado

### 1. Iniciar Día
```bash
# Asegurar que Docker está corriendo
docker compose up -d

# Ver si hubo cambios en BD
docker exec iglesia-app php artisan migrate
```

### 2. Desarrollo
- Edita archivos en VS Code
- Actualiza navegador
- Ve cambios en vivo

### 3. Compilar Assets
```bash
docker exec iglesia-app npm run build
```

### 4. Ver Logs si hay Errores
```bash
docker compose logs -f app
```

### 5. Terminar Día
```bash
docker compose down
```

---

## 🎯 Usando con Laragon UI

Laragon tiene UI para gestionar servicios. Si prefieres línea de comandos:

1. Abre **Laragon**
2. Click derecho → **Terminal**
3. Ejecuta comandos Docker desde ahí

Esto es lo mismo que PowerShell, pero desde la carpeta de Laragon.

---

## 🔄 Cómo Actualizar Código

Si haces cambios en migraciones:

```bash
# Reset de BD (CUIDADO: elimina datos)
docker exec iglesia-app php artisan migrate:reset
docker exec iglesia-app php artisan migrate --seed
```

Si cambias rutas:

```bash
# Cachear rutas
docker exec iglesia-app php artisan route:cache
```

Si cambias config:

```bash
# Cachear config
docker exec iglesia-app php artisan config:cache
```

---

## 📚 Archivos Importantes

En tu proyecto encontrarás:

| Archivo | Propósito |
|---------|-----------|
| `docker-compose.yml` | Desarrollo |
| `docker-compose.prod.yml` | Producción |
| `Dockerfile` | Imagen desarrollo |
| `docker/Dockerfile.prod` | Imagen producción |
| `.env.example` | Variables públicas |
| `.env` | Variables privadas (no compartir) |
| `DOCKER_GUIDE.md` | Guía completa Docker |

---

## ✨ Tips Profesionales

### Ejecutar Comando en Contenedor
```bash
docker exec iglesia-app <comando>
docker exec -it iglesia-app <comando-interactivo>
```

### Acceder al Shell del Contenedor
```bash
docker exec -it iglesia-app sh
```

### Ver Todas las Variables de Entorno
```bash
docker exec iglesia-app env
```

### Hacer Backup de BD
```bash
docker exec iglesia-mysql mysqldump -u iglesia_user -p iglesia_jaguey > backup.sql
```

(Te pedirá contraseña: `iglesia_password`)

### Restaurar BD
```bash
docker exec -i iglesia-mysql mysql -u iglesia_user -p iglesia_jaguey < backup.sql
```

---

## 🎓 Próximos Pasos

1. **Lee** `README_MEJORADO.md` - Documentación completa
2. **Explora** módulos: Ingresos, Gastos, Ofrendas, Diezmos
3. **Crea** registros de prueba
4. **Genera** reportes en PDF/Excel
5. **Configura** credenciales reales

---

## 📞 Ayuda Rápida

Problema | Comando
---------|--------
Ver logs | `docker compose logs -f app`
Reiniciar app | `docker compose restart app`
Reiniciar todo | `docker compose restart`
Estado servicios | `docker compose ps`
Entrar al shell | `docker exec -it iglesia-app sh`
Consola PHP | `docker exec -it iglesia-app php artisan tinker`

---

## ✅ Checklist Inicial

- [ ] Docker Desktop instalado y ejecutando
- [ ] Laragon instalado en C:\laragon
- [ ] Proyecto en C:\laragon\www\iglesia-jaguey
- [ ] Ejecutaste `docker compose up --build -d`
- [ ] Ejecutaste `docker exec iglesia-app php artisan migrate --seed`
- [ ] Ejecutaste `docker exec iglesia-app npm run build`
- [ ] Accediste a http://localhost:8000
- [ ] Iniciaste sesión con admin@iglesia.local

---

## 🎉 ¡Listo!

Tu proyecto está corriendo con Docker en Laragon.

**Cualquier duda, revisa:**
- `COMIENZA_AQUI.md` - Inicio rápido
- `DOCKER_GUIDE.md` - Guía completa
- `README_MEJORADO.md` - Documentación oficial

---

**Última actualización:** 2025-01-01
**Versión:** 1.0.0
**Status:** ✅ Listo para Laragon + Docker

🚀 **¡A programar!**
