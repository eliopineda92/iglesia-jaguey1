# 🚀 COMIENZA AQUÍ

## ⚡ Inicio Rápido (3 pasos)

### Paso 1: Preparar Entorno (2 minutos)
```bash
cd C:\laragon\www\iglesia-jaguey

# Copiar configuración
copy .env.example .env
```

### Paso 2: Iniciar Docker (1 minuto)
```bash
# Construir e iniciar contenedores
docker compose up --build -d

# Esperar ~30 segundos a que todo esté listo
```

### Paso 3: Configurar Base de Datos (1 minuto)
```bash
# Ejecutar migraciones con datos de prueba
docker exec iglesia-app php artisan migrate --seed

# Compilar assets (Vite + Tailwind)
docker exec iglesia-app npm run build
```

✅ **¡Listo! Abre http://localhost:8000**

---

## 👤 Credenciales

| Rol      | Email                | Contraseña |
|----------|---------------------|-----------|
| Admin    | admin@iglesia.local  | password  |
| Tesorero | tesorero@iglesia.local | password |

---

## 📍 URLs Accesibles

| Servicio | URL | Usuario |
|----------|-----|---------|
| 🌐 App | http://localhost:8000 | - |
| 🗄️ BD (PhpMyAdmin) | http://localhost:8001 | root |
| 📧 Correos (Mailpit) | http://localhost:8025 | - |

---

## 🛠️ Comandos Frecuentes

### Ver logs
```bash
docker compose logs -f app
```

### Crear usuario nuevo
```bash
docker exec iglesia-app php artisan tinker
User::create(['name' => 'Juan', 'email' => 'juan@iglesia.local', 'password' => Hash::make('password')])
exit
```

### Ejecutar solo npm
```bash
docker exec iglesia-app npm run dev
```

### Detener contenedores
```bash
docker compose down
```

---

## 📚 Documentación Completa

- **Docker Guide:** `DOCKER_GUIDE.md` - Todos los comandos y troubleshooting
- **README:** `README_MEJORADO.md` - Documentación del proyecto
- **Mejoras:** `MEJORAS_REALIZADAS.md` - Qué se cambió

---

## ❓ Problemas Comunes

### Puerto 8000 en uso
```bash
# Cambiar puerto en docker-compose.yml
ports:
  - "8002:8000"  # Usar 8002 en lugar de 8000
```

### MySQL no responde
```bash
docker compose logs mysql
docker compose restart mysql
docker exec iglesia-app php artisan migrate
```

### Vistas no se muestran
```bash
docker exec iglesia-app npm run build
docker exec iglesia-app php artisan cache:clear
```

---

## ✨ Próximos Pasos

1. **Explorar módulos** - Ingresos, Gastos, Ofrendas, Diezmos
2. **Ver Dashboard** - Resumen financiero
3. **Crear registros** - Agregar datos de prueba
4. **Generar reportes** - Exportar a Excel/PDF
5. **Configurar correos** - Ver `DOCKER_GUIDE.md`

---

## 🎯 Lo Que Mejoré

✅ **Dockerfile optimizado** - Multi-stage, extensiones PHP completas
✅ **Docker Compose mejorado** - Variables dinámicas, healthchecks
✅ **Vistas CRUD completas** - Gastos, Ofrendas, Diezmos
✅ **Seguridad** - Archivos sensibles en gitignore
✅ **Documentación** - 3 guías detalladas
✅ **Producción lista** - Redis, Nginx, backups automáticos

---

## 📞 Necesitas Ayuda?

1. Lee `DOCKER_GUIDE.md` - Troubleshooting completo
2. Revisa logs: `docker compose logs -f app`
3. Abre terminal en contenedor: `docker exec -it iglesia-app sh`

---

**¡A disfrutar el proyecto! 🎉**

Cualquier duda o mejora, pasa por aquí de nuevo.
