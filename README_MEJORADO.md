# 🏛️ Sistema de Contabilidad - Iglesia El Jaguey

Sistema completo de gestión de finanzas para iglesias, desarrollado con **Laravel 11**, **TailwindCSS**, **MySQL** y **Docker**.

## ✨ Características

- ✅ **Autenticación** (Admin, Tesorero, Usuario)
- ✅ **CRUD Completo** para Ingresos, Gastos, Ofrendas y Diezmos
- ✅ **Dashboard** con gráficos y estadísticas
- ✅ **Reportes Mensuales** imprimibles en PDF
- ✅ **Exportación** a Excel
- ✅ **Filtros** por fecha, tipo, categoría
- ✅ **Departamentos** para organizar ingresos/gastos
- ✅ **Sistema de Permisos** basado en roles
- ✅ **Dockerizado** con docker-compose
- ✅ **Base de datos** con seeders predefinidos

---

## 🚀 Inicio Rápido (Docker)

### 1. Clonar el Repositorio
```bash
git clone <repo> iglesia-jaguey
cd iglesia-jaguey
```

### 2. Configurar Variables de Entorno
```bash
# Copiar archivo de configuración
copy .env.example .env
```

### 3. Iniciar Contenedores
```bash
# Construir e iniciar servicios
docker compose up --build -d
```

### 4. Ejecutar Migraciones y Seeders
```bash
# Ejecutar todas las migraciones con datos de prueba
docker exec iglesia-app php artisan migrate --seed
```

### 5. Compilar Assets
```bash
# Compilar Vite + TailwindCSS
docker exec iglesia-app npm run build
```

### 6. Acceder a la Aplicación

| Servicio   | URL                         |
|-----------|---------------------------|
| **Aplicación** | http://localhost:8000 |
| **PhpMyAdmin** | http://localhost:8001 |
| **Mailpit**    | http://localhost:8025 |

---

## 👤 Credenciales de Prueba

| Rol      | Email                  | Contraseña |
|----------|------------------------|-----------|
| **Admin**    | admin@iglesia.local    | password  |
| **Tesorero** | tesorero@iglesia.local | password  |

---

## 📁 Estructura del Proyecto

```
iglesia-jaguey/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── IngresoController.php
│   │   ├── GastoController.php
│   │   ├── OfrendaController.php
│   │   ├── DiezmoController.php
│   │   └── ReporteMensualController.php
│   └── Models/
│       ├── Ingreso.php
│       ├── Gasto.php
│       ├── Ofrenda.php
│       ├── Diezmo.php
│       └── Departamento.php
├── database/
│   ├── migrations/      # Estructura de BD
│   └── seeders/         # Datos iniciales
├── resources/views/
│   ├── ingresos/        # Vistas CRUD Ingresos
│   ├── gastos/          # Vistas CRUD Gastos
│   ├── ofrendas/        # Vistas CRUD Ofrendas
│   ├── diezmos/         # Vistas CRUD Diezmos
│   ├── dashboard.blade.php
│   └── layouts/
├── docker/              # Configuraciones Docker
│   ├── php.ini
│   ├── www.conf
│   ├── nginx.conf
│   ├── entrypoint.sh
│   └── Dockerfile.prod
├── docker-compose.yml   # Desarrollo
├── docker-compose.prod.yml # Producción
└── README.md
```

---

## 🐳 Docker Compose - Servicios

### Desarrollo (docker-compose.yml)

```yaml
services:
  app          # Laravel + PHP-FPM (puerto 8000)
  mysql        # Base de datos MySQL 8.0 (puerto 3306)
  phpmyadmin   # Gestor visual de BD (puerto 8001)
  mailpit      # Sistema de correo local (puerto 8025)
```

### Producción (docker-compose.prod.yml)

```yaml
services:
  app          # Laravel optimizado con Nginx
  mysql        # MySQL con backups automáticos
  redis        # Cache y sesiones
  backup       # Backups diarios de BD
```

---

## ⚙️ Configuración

### Variables de Entorno Principales

```env
# Aplicación
APP_ENV=local           # local, production
APP_DEBUG=true          # Cambiar a false en producción
APP_URL=http://localhost:8000

# Base de datos
DB_HOST=mysql
DB_DATABASE=iglesia_jaguey
DB_USERNAME=iglesia_user
DB_PASSWORD=iglesia_password

# Cache y Sesiones
CACHE_DRIVER=file       # file, redis
SESSION_DRIVER=file     # file, redis

# Correo
MAIL_MAILER=log         # log, smtp
MAIL_HOST=mailpit       # mailpit, smtp.gmail.com, etc.
```

---

## 🛠️ Comandos Útiles

### Laravel Artisan

```bash
# Migraciones
docker exec iglesia-app php artisan migrate         # Ejecutar migraciones
docker exec iglesia-app php artisan migrate:reset   # Rollback completo
docker exec iglesia-app php artisan db:seed         # Cargar seeders

# Caché
docker exec iglesia-app php artisan cache:clear     # Limpiar caché
docker exec iglesia-app php artisan config:cache    # Cachear config
docker exec iglesia-app php artisan route:cache     # Cachear rutas

# Consola interactiva
docker exec -it iglesia-app php artisan tinker

# Ver rutas
docker exec iglesia-app php artisan route:list
```

### Docker

```bash
# Ver logs
docker compose logs -f app              # Logs de Laravel
docker compose logs -f mysql            # Logs de MySQL

# Ver estado
docker compose ps                       # Estado de servicios

# Acceder al contenedor
docker exec -it iglesia-app sh          # Shell del contenedor

# Detener y limpiar
docker compose down                     # Detener contenedores
docker compose down -v                  # Detener y eliminar volúmenes
```

### Node.js (Assets)

```bash
# Compilar assets
docker exec iglesia-app npm run build

# Modo desarrollo (watch)
docker exec iglesia-app npm run dev

# Instalar dependencias
docker exec iglesia-app npm install
```

---

## 📊 Módulos Disponibles

### 1. **Ingresos**
- Registrar ingresos de diezmos, ofrendas, viandas
- Categorizar por tipo
- Filtrar por mes, año, tipo
- Exportar a Excel/PDF

### 2. **Gastos**
- Registrar gastos de servicios, mantenimiento, personal, evangelismo
- Categorizar por departamento
- Filtrar y reportes
- Exportar

### 3. **Ofrendas**
- Registrar ofrendas especiales
- Clasificar por propósito (construcción, misionero, benevolencia)
- Identificar donante
- Reportes por propósito

### 4. **Diezmos**
- Registrar diezmos de miembros
- Seguimiento de estado (pagado, retrasado, registrado)
- Múltiples métodos de pago
- Reportes por miembro

### 5. **Dashboard**
- Gráficos de ingresos vs gastos
- Totales por mes
- Últimas transacciones
- Resumen financiero

### 6. **Reportes**
- Reportes mensuales
- Impresión en PDF (formato A4)
- Exportación a Excel
- Reportes por departamento

---

## 🔐 Seguridad

### En Desarrollo
- `APP_DEBUG=true` (solo desarrollo)
- Credenciales de prueba en `.env`
- HTTPS deshabilitado

### En Producción
1. ✅ Cambiar `APP_DEBUG=false`
2. ✅ Generar nuevo `APP_KEY`
3. ✅ Usar contraseñas fuertes en BD
4. ✅ Cambiar `APP_URL` a dominio real
5. ✅ Configurar HTTPS (Let's Encrypt)
6. ✅ Usar variables de entorno seguras
7. ✅ Habilitar Redis para cache/sesiones
8. ✅ Configurar backups automáticos
9. ✅ Implementar SMTP real para correos
10. ✅ Usar nginx con reverse proxy

Ver `.env.production` para configuración completa.

---

## 🐛 Troubleshooting

### Puerto 8000 ya en uso
```bash
# Cambiar puerto en docker-compose.yml
ports:
  - "8002:8000"  # Usar puerto 8002
```

### Error de conexión MySQL
```bash
# Ver logs
docker compose logs mysql

# Reiniciar servicio
docker compose restart mysql
```

### Assets no se compilan
```bash
# Limpiar y reinstalar
docker exec iglesia-app rm -rf node_modules
docker exec iglesia-app npm install
docker exec iglesia-app npm run build
```

### Permisos de carpetas
```bash
docker exec iglesia-app chmod -R 755 storage bootstrap/cache
```

---

## 📈 Performance

### Optimizaciones Implementadas

- ✅ **Multi-stage Docker build** (menor tamaño de imagen)
- ✅ **PHP OPcache** habilitado
- ✅ **Redis** para cache y sesiones
- ✅ **Nginx** con compresión Gzip
- ✅ **Lazy loading** de images
- ✅ **Route caching** en producción
- ✅ **Config caching** en producción

---

## 📚 Tecnologías

| Stack      | Versión |
|-----------|---------|
| **PHP**    | 8.2     |
| **Laravel** | 11.x    |
| **MySQL**  | 8.0     |
| **Node.js** | 18+     |
| **Nginx**  | latest  |
| **Redis**  | 7       |
| **Docker** | 20.10+  |

---

## 🚀 Deploy a Producción

### Con Docker
```bash
# Copiar archivo de producción
copy .env.production .env

# Construir imagen de producción
docker build -f docker/Dockerfile.prod -t iglesia-api:latest .

# Iniciar con compose prod
docker compose -f docker-compose.prod.yml up -d
```

### Con Laragon (desarrollo local)
```bash
# Laragon hace el setup automático
# Abrir terminal en Laragon y ejecutar:
php artisan serve
npm run dev  # en otra terminal
```

---

## 📞 Soporte

Para reportar errores o sugerencias:
1. Crear issue en GitHub
2. Enviar email al equipo técnico
3. Contactar a través del sistema

---

## 📝 Licencia

MIT License - Ver archivo LICENSE

---

## 👨‍💻 Desarrollado por

**Asistente AI - Gordon**  
*Especialista en Docker y Desarrollo Web*

---

## 📅 Changelog

### v1.0.0 (2025-01-01)
- ✅ Sistema completo de contabilidad
- ✅ Dockerizado con desarrollo y producción
- ✅ Vistas CRUD completas
- ✅ Reportes y exportación
- ✅ Documentación Docker
- ✅ Optimizaciones de performance

---

**Última actualización:** 2025-01-01  
**Versión:** 1.0.0  
**Mantenido por:** Equipo Técnico
