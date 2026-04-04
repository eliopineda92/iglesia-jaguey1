# Acceso Rápido al Sistema de Movimientos

## 🔗 URL de Acceso

```
http://iglesia-jaguey.test/login
```

## 👤 Credenciales Predeterminadas

| Campo    | Valor              |
|----------|-------------------|
| Email    | admin@iglesia.test |
| Password | password123        |

## 📍 Ubicación en la Aplicación

Una vez logueado:

1. **Dashboard** → http://iglesia-jaguey.test/dashboard
2. **Movimientos** → http://iglesia-jaguey.test/movimientos
3. **Crear Movimiento** → http://iglesia-jaguey.test/movimientos/create
4. **Editar Movimiento (ID)** → http://iglesia-jaguey.test/movimientos/{id}/edit
5. **Reporte** → http://iglesia-jaguey.test/movimientos/reporte

## 📋 Tabla de Rutas

| Acción | URL | Método |
|--------|-----|--------|
| Listar movimientos | `/movimientos` | GET |
| Crear movimiento | `/movimientos/create` | GET |
| Guardar movimiento | `/movimientos` | POST |
| Editar movimiento | `/movimientos/{id}/edit` | GET |
| Actualizar movimiento | `/movimientos/{id}` | PUT |
| Eliminar movimiento | `/movimientos/{id}` | DELETE |
| Ver reporte | `/movimientos/reporte` | GET |

## 🔧 Comandos Artisan (si necesitas)

```powershell
# Ejecutar migraciones
$phpPath = 'C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe'
&$phpPath artisan migrate

# Sembrar datos
&$phpPath artisan db:seed --class=MovimientoSeeder

# Limpiar y refresco
&$phpPath artisan migrate:fresh --seed

# Ver status de migraciones
&$phpPath artisan migrate:status
```

## 🗄️ Estructura de Base de Datos

### Tabla: `movimientos`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | ID único |
| fecha | date | Fecha del movimiento |
| detalle | string | Descripción del movimiento |
| debe | decimal(12,2) | Dinero que entra |
| haber | decimal(12,2) | Dinero que sale |
| saldo | decimal(12,2) | Saldo acumulado |
| tipo | enum | 'Ingreso' o 'Egreso' |
| categoria | string | Diezmo, Ofrenda, Gasto, etc. |
| mes | integer | Mes (1-12) |
| anio | year | Año |
| created_by | bigint | Usuario que creó el registro |
| created_at | timestamp | Fecha/hora creación |
| updated_at | timestamp | Fecha/hora última edición |

## 💡 Ejemplos de Movimientos

### Diezmo (Ingreso)
- Fecha: 2026-01-05
- Tipo: Ingreso
- Detalle: 100% DE DIEZMO DEL MES
- Categoría: Diezmo
- Debe: 100.00
- Haber: 0

### Gasto (Egreso)
- Fecha: 2026-01-12
- Tipo: Egreso
- Detalle: COMPRA DE SILLAS
- Categoría: Gasto
- Debe: 0
- Haber: 50.00

## ❓ Preguntas Frecuentes

**P: ¿Qué es "Debe" y "Haber"?**
R: En contabilidad:
- **Debe**: Dinero que entra (ingresos, diezmos, ofrendas)
- **Haber**: Dinero que sale (gastos, pagos, compras)

**P: ¿Se calcula el saldo automáticamente?**
R: Sí. El saldo se actualiza automáticamente al crear/editar movimientos.

**P: ¿Puedo eliminar movimientos?**
R: Sí, pero ten cuidado: cambiar el orden de los movimientos afectará los saldos posteriores.

**P: ¿Cómo imprimo el reporte?**
R: Entra a Movimientos → "Ver Reporte Imprimible" → Selecciona mes/año → Botón "Imprimir"

**P: ¿Puedo ver movimientos de meses anteriores?**
R: Sí. En la tabla principal, selecciona el mes y año en los filtros.

---

**Última actualización**: 3 de abril de 2026
**Versión**: 1.0
