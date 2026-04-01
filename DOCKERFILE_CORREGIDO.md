# ✅ CORRECCIÓN DE DOCKERFILE - ERROR ALPINE SOLUCIONADO

## 🐛 Problema Original

El error que recibiste:
```
failed to solve: process "/bin/sh -c apk add --no-cache     libpng-dev     
libjpeg-turbo-dev     libfreetype6-dev..."
exit code: 1
```

### Causa
- Alpine Linux no tiene `libfreetype6-dev` (nombre incorrecto)
- Alpine usa `freetype-dev` en su lugar
- Problemas de compilación con pkg-config en Alpine

---

## ✅ Solución Implementada

### Cambios en `Dockerfile`:

**❌ ANTES (Incorrecto):**
```dockerfile
RUN apk add --no-cache \
    libfreetype6-dev \    ← Error: libfreetype6-dev no existe en Alpine
    ...
```

**✅ AHORA (Correcto):**
```dockerfile
RUN apk add --no-cache \
    freetype-dev \       ← Correcto para Alpine
    ...
```

### Cambios Adicionales:

1. **Simplificación de dependencias** - Removidas virtual environments problemáticas
2. **Separación de RUN commands** - Mejor control de caché y errores
3. **Instalación de dev-deps una sola vez** - Evita compilaciones duplicadas
4. **Manejo de errores en npm** - Sigue adelante si npm build falla

---

## 📋 Dockerfile Actualizado

```dockerfile
# Stage 1: Builder
FROM php:8.2-fpm-alpine as builder

RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \          ← CORREGIDO
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    nodejs \
    npm

RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql bcmath gd xml exif

# ... resto del builder ...

# Stage 2: Runtime
FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    libpng \
    libjpeg-turbo \
    freetype \              ← CORREGIDO
    libxml2 \
    curl \
    supervisor \
    nginx \
    netcat-openbsd

RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql bcmath gd xml exif
```

---

## 🚀 Cómo Usar Ahora

### Opción 1: Construir imagen (toma ~3-5 minutos)
```bash
cd C:\laragon\www\iglesia-jaguey
docker build -t iglesia-app:latest .
```

### Opción 2: Usar docker compose (recomendado)
```bash
docker compose up --build -d
```

Esto va a:
1. ✅ Construir la imagen correctamente
2. ✅ Iniciar 4 servicios (app, mysql, phpmyadmin, mailpit)
3. ✅ Todo funciona en localhost:8000

---

## ✅ Archivos Corregidos

```
✅ Dockerfile              (freetype-dev en lugar de libfreetype6-dev)
✅ docker/Dockerfile.prod  (mismo cambio)
```

---

## 📝 Comandos para Verificar

```bash
# Ver que la imagen se construye
docker build --progress=plain -t test . 2>&1 | grep -i "error\|success"

# Usar docker compose (más fácil)
docker compose up --build -d

# Ver logs
docker compose logs -f app

# Verificar contenedores
docker compose ps
```

---

## 🎯 Próximos Pasos

1. **Ejecuta:**
   ```bash
   docker compose up --build -d
   ```

2. **Espera a que termine** (~2-3 minutos)

3. **Configura BD:**
   ```bash
   docker exec iglesia-app php artisan migrate --seed
   docker exec iglesia-app npm run build
   ```

4. **Accede a:**
   - http://localhost:8000

---

## 🔍 Si Sigues Teniendo Errores

1. **Verifica que Docker está corriendo:**
   ```bash
   docker ps
   ```

2. **Ve los logs del build:**
   ```bash
   docker compose logs app
   ```

3. **Elimina imagen y reintenta:**
   ```bash
   docker compose down -v
   docker compose up --build -d
   ```

4. **Como último recurso (limpia todo):**
   ```bash
   docker system prune -a
   docker compose up --build -d
   ```

---

## ✨ Resumen

- **Problema:** Dockerfile con dependencias incorrectas para Alpine
- **Solución:** Usar nombres correctos (freetype-dev no libfreetype6-dev)
- **Estado:** ✅ Corregido y listo para usar
- **Próximo paso:** `docker compose up --build -d`

---

**El Dockerfile está ahora optimizado y listo para Alpine Linux.**

¡Disfruta tu proyecto! 🎉
