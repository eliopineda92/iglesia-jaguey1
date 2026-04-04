# ⚡ EJECUTAR SETUP - PASO A PASO

## ✅ OPCIÓN 1: Doble Clic (MÁS FÁCIL)

1. Abre el Explorador de Windows
2. Navega a: `C:\laragon\www\iglesia-jaguey`
3. **Haz doble clic** en: `setup.bat`

¡Eso es! Se ejecutará automáticamente todo.

---

## ✅ OPCIÓN 2: Desde Laragon Terminal

1. Abre **Laragon** → Clic derecho → **Terminal**
2. Ejecuta:

```cmd
cd C:\laragon\www\iglesia-jaguey
setup.bat
```

---

## ✅ OPCIÓN 3: Manual (Si falla el script)

1. Abre **Laragon** → Clic derecho → **Terminal**
2. Ejecuta comando por comando:

```cmd
cd C:\laragon\www\iglesia-jaguey

php artisan migrate

php artisan db:seed

php artisan cache:clear

npm run build
```

---

## 🎯 DESPUÉS DE EJECUTAR

1. Espera a que termine (verás "COMPLETADO!")
2. Abre navegador: **http://localhost:8000**
3. Login:
   - Email: `admin@iglesia.local`
   - Password: `password`

4. ¡Deberías ver todas las vistas! ✅

---

## 🆘 SI NO FUNCIONA

### "No se reconoce como comando"
Asegúrate de estar en la carpeta correcta:
```cmd
cd C:\laragon\www\iglesia-jaguey
```

### "PHP no encontrado"
Laragon no está instalado correctamente. Verifica que existe:
```
C:\laragon\bin\php\php-8.2.30-Win32-x64-nts\php.exe
```

### "npm: command not found"
Node.js no está en el PATH. Reinicia tu terminal.

---

**Usa la OPCIÓN 1 (Doble clic) - Es la más fácil!** 👆
