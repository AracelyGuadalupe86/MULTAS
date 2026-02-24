# 🎯 UBICACIÓN DE LOS NUEVOS BOTONES

## 📦 INVENTARIO - Tabla de Materiales

```
╔════════════════════════════════════════════════════════════════════════╗
║ INVENTARIO REGISTRADO                              [+ Agregar Inventario] ║
╠════════════════════════════════════════════════════════════════════════╣
║ No. Inv │ Título    │ Autor   │ Editorial │ Edición │ ISBN  │ ACCIONES  ║
╠════════════════════════════════════════════════════════════════════════╣
║ INV001  │ Python 101│ Smith   │ Tech      │ 3ed     │ 12345 │ [✏️] [🗑️]  ║
║ INV002  │ Java 202  │ Jones   │ Dev       │ 2ed     │ 54321 │ [✏️] [🗑️]  ║
║ INV003  │ C++ 303   │ Brown   │ Code      │ 1ed     │ 99999 │ [✏️] [🗑️]  ║
╚════════════════════════════════════════════════════════════════════════╝
                                    ↑                      ↑
                        NUEVO: Botón Editar    NUEVO: Botón Eliminar
                        (Abre formulario)       (Con confirmación)
```

### Botón Editar - Al Hacer Clic:
```
╔═══════════════════════════════════════════════════════════╗
║ MODAL: Agregar Material                           [×]     ║
╠═══════════════════════════════════════════════════════════╣
║ No. de inventario: [INV001_____] ← Precargado            ║
║ Título: [Python 101_____________] ← Precargado          ║
║ Autor: [Smith___________________] ← Precargado          ║
║ Editorial: [Tech_______________] ← Precargado           ║
║ Edición: [3ed_______] ISBN: [12345_______] ← Precargados║
╠═══════════════════════════════════════════════════════════╣
║ [Cerrar]           [ACTUALIZAR INVENTARIO] ← Cambió texto║
╚═══════════════════════════════════════════════════════════╝
```

### Botón Eliminar - Al Hacer Clic:
```
┌─────────────────────────────────────────────┐
│ ¿Está seguro de que desea eliminar este     │
│ inventario?                                  │
│                                              │
│         [Cancelar]    [OK]                  │
└─────────────────────────────────────────────┘
     ↓ Si confirma
     → Se elimina el inventario
     → Se recarga la página
     → Aparece notificación: ✅ "Inventario eliminado"
```

---

## 📋 MULTAS EXISTENTES - Buscar y Modificar

```
╔════════════════════════════════════════════════════════════════════════╗
║ MULTA REGISTRADA                                                       ║
╠════════════════════════════════════════════════════════════════════════╣
║ Folio: [FLO123456_____________] [🔍 Buscar]                            ║
╠════════════════════════════════════════════════════════════════════════╣
║ (Después de buscar, aparecen datos)                                   ║
║ Tipo Personal: [Alumno________]  Etiqueta: [Material____]             ║
║ Identificador: [MAT123____]      Nombre: [Juan Pérez____]             ║
║ Monto: [500_______] Moneda en texto: [Quinientos pesos__]             ║
║ (Materiales...)                                                         ║
╠════════════════════════════════════════════════════════════════════════╣
║ [Aceptar]  [✏️ Editar]  [🗑️ Eliminar]  [Cancelar]                      ║
║              ↑ NUEVO                ↑ NUEVO      ↑ Mejorado           ║
╚════════════════════════════════════════════════════════════════════════╝
```

### Botón Editar Multa:
```
Estado actual: 🔄 EN DESARROLLO
Mensaje al hacer clic: ⚠️ "Función de edición en desarrollo"

Próximamente permitirá:
- Cambiar monto
- Cambiar fechas
- Cambiar materiales
- Cambiar información del multado
```

### Botón Eliminar Multa:
```
Al hacer clic:
┌─────────────────────────────────────────────┐
│ ¿Está seguro de que desea eliminar esta    │
│ multa?                                       │
│                                              │
│         [Cancelar]    [OK]                  │
└─────────────────────────────────────────────┘
     ↓ Si confirma
     → Se elimina la multa (tabla: multas)
     → Se eliminan los materiales asociados (tabla: materiales)
     → Se recarga la página
     → Aparece notificación: ✅ "Multa eliminada correctamente"
```

### Botón Cancelar - Mejorado:
```
Al hacer clic:
- Limpia el campo de búsqueda (folio)
- Oculta todos los datos de la multa
- Limpia la lista de materiales
- Vuelve al estado inicial
```

---

## 🎨 Estilos de Botones

### Botones Editar
```
┌──────────────────┐
│ ✏️  Editar       │  ← Azul (btn-primary)
└──────────────────┘
```

### Botones Eliminar
```
┌──────────────────┐
│ 🗑️  Eliminar     │  ← Rojo (btn-danger)
└──────────────────┘
```

### Botones Otras Acciones
```
┌──────────────────┐
│ ✅  Aceptar      │  ← Verde (btn-success)
└──────────────────┘

┌──────────────────┐
│ ⚠️  Cancelar      │  ← Amarillo (btn-warning)
└──────────────────┘

┌──────────────────┐
│ 🔍  Buscar       │  ← Primario (btn-primary)
└──────────────────┘
```

---

## 🔄 Flujos de Operación

### FLUJO 1: Editar Inventario
```
Usuario en Inventario
      ↓
Hace clic en botón "Editar"
      ↓
Sistema carga datos vía AJAX
      ↓
Modal abre con campos precargados
      ↓
Usuario modifica campos
      ↓
Hace clic en "ACTUALIZAR INVENTARIO"
      ↓
Sistema envía actualización al servidor
      ↓
Servidor actualiza BD
      ↓
Notificación: ✅ "Inventario actualizado correctamente"
      ↓
Página se recarga automáticamente (2 segundos)
      ↓
Usuario ve cambios en tabla
```

### FLUJO 2: Eliminar Inventario
```
Usuario en Inventario
      ↓
Hace clic en botón "Eliminar"
      ↓
Navegador pide confirmación
      ↓
Usuario confirma
      ↓
Sistema envía DELETE al servidor
      ↓
Servidor elimina de BD
      ↓
Notificación: ✅ "Inventario eliminado correctamente"
      ↓
Página se recarga automáticamente (2 segundos)
      ↓
Fila ha desaparecido de tabla
```

### FLUJO 3: Eliminar Multa
```
Usuario en Multas Existentes
      ↓
Ingresa folio y busca
      ↓
Sistema muestra datos de la multa
      ↓
Usuario hace clic en "Eliminar"
      ↓
Navegador pide confirmación
      ↓
Usuario confirma
      ↓
Sistema elimina:
  1. Materiales asociados en tabla "materiales"
  2. Multa en tabla "multas"
      ↓
Notificación: ✅ "Multa eliminada correctamente"
      ↓
Página se recarga automáticamente (2 segundos)
      ↓
Datos desaparecen y formulario se limpia
```

---

## 📍 Mapeo de Archivos a Botones

### INVENTARIO.PHP (Vista)
```
Líneas 17-34: Encabezados con nueva columna "Acciones"
Líneas 30-35: Botones Editar y Eliminar
Líneas 70+:   Modal para agregar/editar
```

### BODY_MULTA_EXISTENTE.PHP (Vista)
```
Líneas 132-140: Botones en footer
               - Aceptar (existente)
               - Editar (nuevo)
               - Eliminar (nuevo)
               - Cancelar (mejorado)
```

### INVENTARIO.JS (JavaScript)
```
Función editInventario()    → Carga datos
Función updateInventario()  → Actualiza datos
Función deleteInventario()  → Elimina datos
Función clear_inputs()      → Limpia (mejorada)
```

### EXISTENTE.JS (JavaScript)
```
Función editarMulta()    → Placeholder
Función eliminarMulta()  → Elimina multa
Función cancelarMulta()  → Limpia formulario
```

---

## 📱 Responsive Design

Los botones son **btn-sm** (pequeños) y se ven bien en:
- ✅ Desktop (1920px+)
- ✅ Tablet (768px-1024px)
- ✅ Mobile (360px-768px)

En mobile, pueden apilarse si hay poco espacio:
```
Mobile (< 768px):
┌─────────────────┐
│ [✏️ Editar]    │
│ [🗑️ Eliminar]   │
└─────────────────┘

Desktop (> 768px):
┌──────────────────────────────┐
│ [✏️ Editar]  [🗑️ Eliminar]  │
└──────────────────────────────┘
```

---

## 🎯 Checklist para Verificar

- [ ] ¿Se ven los botones en Inventario?
- [ ] ¿Se ven los botones en Multas Existentes?
- [ ] ¿Funciona hacer clic en Editar (Inventario)?
- [ ] ¿Se abre el modal con datos precargados?
- [ ] ¿Funciona hacer clic en Actualizar?
- [ ] ¿Aparece notificación de éxito?
- [ ] ¿Se recarga la página con datos nuevos?
- [ ] ¿Funciona hacer clic en Eliminar?
- [ ] ¿Pide confirmación?
- [ ] ¿Se elimina el registro?
- [ ] ¿Aparece notificación de éxito?

---

**Versión: 1.0**  
**Fecha: 28 de Enero de 2026**
