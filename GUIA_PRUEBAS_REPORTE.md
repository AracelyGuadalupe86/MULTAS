# GUÍA RÁPIDA: Prueba el Nuevo Reporte

---

## 🚀 PASOS PARA VER EL NUEVO REDISEÑO

### 1. Acceder a la página
```
URL: http://localhost/Multas/reportes
o
Menú → Multas → Reporte General
```

### 2. Esperar a que cargue
- La página debería cargar en 2-3 segundos
- Verás el nuevo diseño con tarjetas de estadísticas

---

## ✅ TEST 1: Verificar Estadísticas

### ¿Qué probar?
En la parte superior debería haber 4 tarjetas:

```
┌──────────────┐ ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ Total        │ │ Pagadas      │ │ Pendientes   │ │ % Cobro      │
│ 📋 [Número]  │ │ ✅ [Número]  │ │ ⏳ [Número]  │ │ 📈 [%]       │
└──────────────┘ └──────────────┘ └──────────────┘ └──────────────┘
```

### Resultado esperado
- ✅ Las 4 tarjetas muestran números
- ✅ Los números son coherentes (Pagadas + Pendientes = Total)
- ✅ El porcentaje está entre 0-100%

---

## ✅ TEST 2: Verificar Filtros

### 2.1 Filtro por Folio
```
1. En "Folio", escribir numero al azar (ej: "001")
2. Hacer click en "Aplicar Filtros"
3. La tabla debe mostrar solo ese folio
4. Las estadísticas deben cambiar
```

**Resultado esperado**:
- ✅ Tabla se filtra
- ✅ Aparece mensaje verde
- ✅ Números actualizados

### 2.2 Filtro por Estado
```
1. En "Estado", seleccionar "Pagada"
2. Click "Aplicar Filtros"
3. Tabla muestra solo multas pagadas
4. Ver que todo muestra ✅ Pagada
```

**Resultado esperado**:
- ✅ Solo aparecen "✅ Pagada"
- ✅ "⏳ Pendiente" desaparece

### 2.3 Filtro por Etiqueta
```
1. En "Etiqueta", seleccionar "Roja"
2. Click "Aplicar Filtros"
3. Tabla muestra solo rojas
```

**Resultado esperado**:
- ✅ Solo badges rojos 🔴

### 2.4 Buscar por Persona
```
1. En "Persona", escribir nombre (ej: "Juan")
2. Click "Aplicar Filtros"
3. Tabla muestra solo multas de esa persona
```

**Resultado esperado**:
- ✅ Solo aparecen registros de Juan

### 2.5 Filtro de Fechas
```
1. En "Fecha Inicio", poner: 01/01/2024
2. En "Fecha Fin", poner: 31/12/2024
3. Click "Aplicar Filtros"
4. Tabla muestra solo multas en ese rango
```

**Resultado esperado**:
- ✅ Fechas dentro del rango

### 2.6 Botón Limpiar
```
1. Haber aplicado filtros
2. Click en "Limpiar"
3. Todos los campos se vacían
4. Tabla vuelve a mostrar TODO
```

**Resultado esperado**:
- ✅ Campo vacios
- ✅ Tabla completa
- ✅ Estadísticas originales

---

## ✅ TEST 3: Verificar Tabla

### Visual
```
Verificar que cada fila tenga:
✅ Folio (en azul)
✅ Fechas formateadas (DD/MM/YYYY)
✅ Badge de Etiqueta con color
✅ Badge de Estado (✅ o ⏳)
✅ Botones azul (editar) y rojo (eliminar)
```

### Hover
```
1. Pasar mouse sobre una fila
2. La fila debería cambiar de color (highlight)
```

**Resultado esperado**:
- ✅ Fila se resalta

---

## ✅ TEST 4: Verificar Modal

### Abrir Modal
```
1. Click en botón azul (ℹ️) de cualquier fila
2. Un modal debe aparecer
```

**Resultado esperado**:
- ✅ Modal se abre suavemente
- ✅ Contiene los 4 campos
- ✅ Los datos se precarga

### Cerrar Modal
```
1. Click en "Cancelar" o X
2. Modal desaparece
```

**Resultado esperado**:
- ✅ Modal se cierra
- ✅ Sin cambios realizados

---

## ✅ TEST 5: Verificar Exportación

### Descargar Reporte
```
1. (Opcional) Aplicar filtros
2. Click "Descargar Reporte" (esquina superior)
3. Un archivo .csv se descarga
```

**Resultado esperado**:
- ✅ El archivo se descarga
- ✅ Nombre: Reporte-Multas-DD-MM-YYYY.csv
- ✅ Se puede abrir en Excel

### Verificar contenido
```
1. Abrir archivo en Excel/LibreOffice
2. Verificar que contiene todas las columnas
3. Verificar que contiene los datos filtrados
```

**Resultado esperado**:
- ✅ Todas las columnas presentes
- ✅ Datos correctos
- ✅ Respeta filtros aplicados

---

## ✅ TEST 6: Verificar Notificaciones

### Cuando Aplicas Filtros
```
Debe aparecer notificación verde en la esquina:
"✅ Se encontraron X registro(s)"
```

### Cuando Limpias Filtros
```
Debe aparecer notificación azul:
"ℹ️ Reporte inicial"
```

### Al Editar (Guardar)
```
Debe aparecer:
"✅ Multa actualizada correctamente"
```

### Al Eliminar
```
Debe aparecer:
"✅ Multa eliminada correctamente"
```

---

## 🐛 TROUBLESHOOTING

### Problema: No se ven las tarjetas de estadísticas
**Solución**:
1. Recarga la página (F5)
2. Abre DevTools (F12)
3. Checa la consola por errores
4. Verifica que jQuery está cargado

### Problema: Los filtros no funcionan
**Solución**:
1. Verifica que el archivo `reportes_rediseno.js` existe
2. Checa DevTools → Network → busca `reportes_rediseno.js`
3. Si no aparece, revisar que está en `/startbootstrap/js/ajax/`

### Problema: El modal no abre
**Solución**:
1. Verifica que Bootstrap está cargado
2. Checa DevTools → Console por errores
3. Intenta click en otro botón azul

### Problema: La exportación no descarga
**Solución**:
1. Checa que tu navegador no bloqueó la descarga
2. Intenta con otro navegador
3. Verifica que hay datos en la tabla

### Problema: Los números de estadísticas son 0
**Solución**:
1. Verifica que hay datos en la tabla
2. Recarga la página
3. Aplica un filtro y luego limpia

---

## 📋 CHECKLIST DE VERIFICACIÓN

Marca cada item mientras pruebas:

```
ESTADÍSTICAS:
□ Tarjeta Total muestra número
□ Tarjeta Pagadas muestra número
□ Tarjeta Pendientes muestra número
□ Tarjeta % Cobro muestra porcentaje

FILTROS:
□ Filtro Folio funciona
□ Filtro Persona funciona
□ Filtro Etiqueta funciona
□ Filtro Estado funciona
□ Filtro Fechas funciona
□ Botón Aplicar actualiza tabla
□ Botón Limpiar resetea todo

TABLA:
□ Muestra datos correctamente
□ Badges de etiqueta con color
□ Badges de estado con color
□ Folio en azul
□ Hover resalta fila
□ Botones responden

MODAL:
□ Se abre al click en editar
□ Fields precargados
□ Se cierra con Cancelar
□ Se cierra con X

EXPORTACIÓN:
□ Botón "Descargar" visible
□ Se descarga archivo
□ Nombre tiene fecha
□ Excel lo abre correctamente

NOTIFICACIONES:
□ Aparecen al aplicar filtros
□ Color verde (éxito)
□ Desaparecen después
□ Mensaje es claro
```

---

## 🎯 PRUEBA FINAL: FLUJO COMPLETO

### Escenario: Reportar multas rojas pendientes

```
1. Acceder a página → Reportes
2. Seleccionar "Roja" en Etiqueta
3. Seleccionar "No pagada" en Estado
4. Click "Aplicar Filtros"
   → Notificación verde aparece
   → Tabla se actualiza
   → Estadísticas cambian
5. Ver los resultados en la tabla
   → Badges rojos 🔴
   → Badges pendientes ⏳
6. Click "Descargar Reporte"
   → Archivo se descarga
7. Abrir en Excel
   → Contiene datos filtrados

✅ ÉXITO: Todo funcionó correctamente
```

---

## 📞 REPORTE DE PROBLEMAS

Si encuentras algún problema:

1. **Guardar screenshot** del error
2. **Anotar la URL** completa
3. **Anotar los pasos** para reproducir
4. **Anotar el navegador** usado
5. **Abrir DevTools (F12)** → Console
6. **Copiar cualquier error** mostrado

---

## 📊 MÉTRICAS DE ÉXITO

El rediseño es exitoso si:

| Métrica | Target |
|---------|--------|
| Tiempo carga | < 3 seg |
| Filtros responden | < 1 seg |
| Exportación | < 2 seg |
| Modal abre | Instantáneo |
| Cero errores console | ✅ |

---

**Versión**: 2.0  
**Última actualización**: 6 de Febrero de 2026  
**Estado**: ✅ LISTO PARA USAR
