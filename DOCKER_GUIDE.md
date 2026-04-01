# GUÍA: Ejecutar Proyecto en Docker (Laragon)

## 📋 Requisitos Previos

1. **Docker Desktop** instalado y ejecutándose
2. **Laragon** (opcional, pero útil para otras herramientas)
3. **Credenciales** correctas en `.env`

## 🚀 Pasos para Ejecutar

### 1. Copiar Variables de Entorno

```bash
# Si ya existe .env, hacer backup
copy .env .env.backup

# Copiar el archivo de ejemplo
copy .env.example .env
```

O usa `.env.docker` para desarrollo:
```bash
copy .env.docker .env
```

### 2. Generar APP_KEY (si no existe)

```bash
# Dentro del contenedor
docker exec iglesia-app php artisan key:generate
```

### 3. Iniciar Contenedores

```bash
# Construir e iniciar servicios
docker compose up --build -d

# O sin modo detached para ver logs en vivo
docker compose up --build
```

### 4. Ejecutar Migraciones

```bash
docker exec iglesia-app php artisan migrate --seed
```

### 5. Compilar Assets (Vite + TailwindCSS)

```bash
docker exec iglesia-app npm run build
```

### 6. Acceder a la Aplicación

**Aplicación:** http://localhost:8000
**PhpMyAdmin:** http://localhost:8001
**Mailpit:** http://localhost:8025

## 🔐 Credenciales de Prueba

**Admin:**
- Email: `admin@iglesia.local`
- Contraseña: `password`

**Tesorero:**
- Email: `tesorero@iglesia.local`
- Contraseña: `password`

## 📊 Servicios Disponibles

| Servicio   | Host          | Puerto | Usuario      | Contraseña         |
|-----------|---------------|--------|--------------|-------------------|
| Laravel   | localhost     | 8000   | -            | -                 |
| MySQL     | localhost     | 3306   | iglesia_user | iglesia_password  |
| PhpMyAdmin| localhost     | 8001   | root         | root_password     |
| Mailpit   | localhost     | 8025   | -            | -                 |

## 🛠️ Comandos Útiles

### Ver logs
```bash
docker compose logs -f app
```

### Ver estado de contenedores
```bash
docker compose ps
```

### Acceder a la consola de Laravel
```bash
docker exec -it iglesia-app php artisan tinker
```

### Ejecutar seeders
```bash
docker exec iglesia-app php artisan db:seed
```

### Compilar assets en modo watch (desarrollo)
```bash
docker exec iglesia-app npm run dev
```

### Ejecutar migraciones individuales
```bash
docker exec iglesia-app php artisan migrate
```

### Rollback de todas las migraciones
```bash
docker exec iglesia-app php artisan migrate:reset
```

### Detener contenedores
```bash
docker compose down
```

### Eliminar todo (volúmenes incluidos)
```bash
docker compose down -v
```

## 🐛 Troubleshooting

### Error: "Port 8000 is already in use"
Cambiar puerto en `docker-compose.yml`:
```yaml
ports:
  - "8002:8000"  # Usar puerto 8002 en lugar de 8000
```

### Error: "MySQL connection refused"
Esperar a que MySQL esté listo (ver logs):
```bash
docker compose logs mysql
```

Reintentar:
```bash
docker compose restart mysql
docker exec iglesia-app php artisan migrate
```

### Assets no se compilan
```bash
docker exec iglesia-app npm install
docker exec iglesia-app npm run build
```

### Permisos de carpeta
```bash
docker exec iglesia-app chmod -R 755 storage bootstrap/cache
```

## 📁 Estructura de Carpetas en Docker

```
/app
├── app/                # Lógica de la aplicación
├── bootstrap/          # Archivos de bootstrap
├── database/           # Migraciones y seeders
├── public/             # Archivos públicos
├── resources/          # Vistas y assets
├── routes/             # Rutas de la aplicación
├── storage/            # Almacenamiento temporal
├── docker/             # Configuraciones Docker
│   ├── php.ini
│   ├── www.conf
│   ├── supervisor.conf
│   └── entrypoint.sh
└── docker-compose.yml  # Orquestación de servicios
```

## 🔄 Flujo de Desarrollo

1. Editar código localmente
2. Los cambios se sincronizan automáticamente con el contenedor (via volumes)
3. Refrescar navegador para ver cambios en PHP/Blade
4. Para cambios en assets, ejecutar `npm run build` o usar `npm run dev` para modo watch

## 📝 Variables de Entorno Importantes

```env
APP_ENV=local              # Ambiente (local, production)
APP_DEBUG=true             # Activar debug (deshabilitar en producción)
APP_URL=http://localhost:8000

DB_HOST=mysql              # Nombre del servicio Docker
DB_DATABASE=iglesia_jaguey
DB_USERNAME=iglesia_user
DB_PASSWORD=iglesia_password

MAIL_MAILER=log            # Usar Mailpit para desarrollo
MAIL_HOST=mailpit
```

## 🔐 Seguridad en Producción

Antes de hacer deploy:
1. Cambiar `APP_DEBUG=false`
2. Cambiar `APP_ENV=production`
3. Usar credenciales fuertes en `DB_PASSWORD`, `MYSQL_ROOT_PASSWORD`
4. Cambiar `MAIL_*` a configuración real (no log)
5. Generar nuevo `APP_KEY`
6. Usar HTTPS en lugar de HTTP

## 📚 Recursos Útiles

- [Docker Documentation](https://docs.docker.com/)
- [Laravel Documentation](https://laravel.com/docs/11.x)
- [Docker Compose](https://docs.docker.com/compose/)
- [MySQL Docker Hub](https://hub.docker.com/_/mysql)

---

**Última actualización:** 2025-01-01
**Versión:** 1.0.0
