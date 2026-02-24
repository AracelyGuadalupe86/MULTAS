# GUÍA DE DEBUGGING - Dropdown Usuario (Si persiste el problema)

Si el dropdown de usuario sigue sin funcionar después de aplicar la solución CSS, sigue esta guía paso a paso.

---

## PASO 1: Verificar que el CSS se está cargando

### 1.1 Abrir las Herramientas de Desarrollador
- Presiona `F12` en cualquier navegador
- O clic derecho → "Inspeccionar"

### 1.2 Ir a la Pestaña "Network"
- Recarga la página (F5)
- Busca `dropdown-fix.css` en la lista
- Debe mostrar estado **200** (exitoso)

**Si ves 404:**
- El archivo no existe en la ruta especificada
- Verifica que existe en: `startbootstrap/css/dropdown-fix.css`

---

## PASO 2: Verificar el HTML del Dropdown

### 2.1 Abrir Inspector de Elementos
- Presiona `F12`
- Click en el botón "Seleccionar elemento" (esquina superior izquierda)
- Haz clic en el usuario/ícono en la topbar

### 2.2 Buscar esta estructura en el HTML
```html
<li class="nav-item dropdown no-arrow">
  <a class="nav-link dropdown-toggle" href="#" id="userDropdown" ...>
    ...
  </a>
  <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" ...>
    <a class="dropdown-item" href="...">Perfil</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="...">Salir</a>
  </div>
</li>
```

**Si falta la estructura:**
- El archivo header_simple.php no se está cargando correctamente
- Verifica in the controller que está haciendo: `$this->load->view('default/header_simple', $data_header);`

---

## PASO 3: Verificar los Estilos CSS Aplicados

### 3.1 Inspeccionar el elemento del usuario
```html
<li class="nav-item dropdown no-arrow">
```

### 3.2 En el panel de Estilos, busca:
- `.topbar .nav-item.dropdown` → Debe tener `position: relative;`
- `.topbar .nav-item.dropdown .dropdown-menu` → Debe tener `z-index: 2000;`

### 3.3 Si NO están los estilos:
- Abre la consola de DevTools (F12)
- Ejecuta este código:
```javascript
console.log(getComputedStyle(document.querySelector('.topbar .nav-item.dropdown')));
```

Debería mostrar `position: "relative"` entre otras propiedades.

---

## PASO 4: Verificar el Z-index

### 4.1 Inspeciona el dropdown-menu
```html
<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
```

### 4.2 En Estilos busca la propiedad `z-index`
- Debe estar en **2000** o superior
- Si dice 1000 o menos, el CSS fix no se está aplicando

### 4.3 Ejecuta en Consola:
```javascript
let dropdown = document.querySelector('.topbar .nav-item.dropdown .dropdown-menu');
console.log(window.getComputedStyle(dropdown)['z-index']);
```

Debería retornar **2000**

---

## PASO 5: Verificar que NO hay overflow:hidden obstruyendo

### 5.1 Inspeciona estos contenedores:
```javascript
console.log(window.getComputedStyle(document.getElementById('content-wrapper'))['overflow']);
console.log(window.getComputedStyle(document.getElementById('content'))['overflow']);
```

Debería mostrar **visible** en ambos.

### 5.2 Si muestran "hidden":
- El CSS de dropdown-fix.css NO se está cargando
- O hay otro archivo CSS que se carga después sobrescribiendo los valores

---

## PASO 6: Verificar la jerarquía de archivos CSS

### 6.1 En el header_simple.php, verifica el ORDEN:
```html
<!-- Debe ser en este orden: -->
<link href="<?= base_url('startbootstrap/css/sb-admin-2.min.css') ?>" rel="stylesheet">
<link href="<?= base_url('startbootstrap/css/mis-estilos.css') ?>" rel="stylesheet">
<link href="<?= base_url('startbootstrap/css/estilos.css') ?>" rel="stylesheet">
<link href="<?= base_url('startbootstrap/css/dropdown-fix.css') ?>" rel="stylesheet">
<!-- ↑ dropdown-fix.css DEBE ir al final para sobrescribir -->
```

### 6.2 Si está en otro orden:
- **MUÉVELO AL FINAL**
- Los archivos CSS posteriores sobrescriben los anteriores

---

## PASO 7: Verificar que el JavaScript de Bootstrap funciona

### 7.1 En la Consola (F12), ejecuta:
```javascript
// Simular un click en el toggle
let toggle = document.getElementById('userDropdown');
if (toggle) {
  toggle.click();
  console.log("Dropdown Toggle ejecutado");
} else {
  console.log("ERROR: No se encontró #userDropdown");
}
```

### 7.2 Deberías ver:
- El dropdown aparecer en la pantalla
- El mensaje "Dropdown Toggle ejecutado" en la consola

### 7.3 Si no aparece:
- Bootstrap no se cargó correctamente
- jQuery no está disponible
- Verifica que `bootstrap.min.js` está en la página

---

## PASO 8: Test Intersección de Elementos

### 8.1 Ejecuta en consola:
```javascript
let dropdown = document.querySelector('.dropdown-menu');
let rect = dropdown.getBoundingClientRect();
console.log(`Top: ${rect.top}, Left: ${rect.left}, Width: ${rect.width}, Height: ${rect.height}`);

// Si alguno es negativo o 0, el elemento está fuera de vista
if (rect.width === 0 || rect.height === 0) {
  console.log("ERROR: Dropdown tiene tamaño 0 - está oculto");
} else {
  console.log("OK: Dropdown tiene dimensiones correctas");
}
```

---

## PASO 9: Verificar Librería Select2

### 9.1 Si usa Select2, puede estar interfiriendo
Ejecuta en consola:
```javascript
// Desactiva Select2 temporalmente
jQuery.fn.select2.amd.require(['select2/core'], function (Select2) {
  $(".select2").select2('destroy');
});
```

### 9.2 Intenta hacer clic en el usuario nuevamente
- Si funciona después de destruir Select2, ese es el problema

---

## PASO 10: Verificar DataTables

### 10.1 DataTables también puede interferir
```javascript
// En la consola:
// Intenta obtener el z-index del modal de DataTables si existe
if ($.fn.dataTable) {
  console.log("DataTables está cargado");
  // Verifica si hay modales con z-index más alto
}
```

---

## SOLUCIONES RÁPIDAS

### Si nada funciona:

#### Opción 1: Forzar los estilos inline
En `header_simple.php`, dentro del `<head>`, agrega:
```html
<style>
  #content-wrapper {
    overflow: visible !important;
  }
  #content {
    overflow: visible !important;
    position: relative;
  }
  .topbar .nav-item.dropdown .dropdown-menu {
    z-index: 10000 !important;
    position: absolute !important;
    display: none !important;
  }
  .topbar .nav-item.dropdown .dropdown-menu.show {
    display: block !important;
  }
</style>
```

#### Opción 2: Agregar JavaScript de prueba
En `header_simple.php`, antes del `</body>`:
```html
<script>
  document.addEventListener('DOMContentLoaded', function() {
    let wrapper = document.getElementById('content-wrapper');
    let content = document.getElementById('content');
    
    // Forzar overflow visible
    wrapper.style.overflow = 'visible';
    content.style.overflow = 'visible';
    
    console.log("Estilos forzados aplicados");
  });
</script>
```

---

## CONTACTO PARA DEBUG

Si después de seguir todos estos pasos el problema persiste:

1. Verifica que los controladores pasen `usuario` en la data del header:
   ```php
   $data_header = array(
     'titulo' => 'Sistema de multas',
     'usuario' => $usuarioName  // ← Debe existir
   );
   ```

2. Verifica que `header_simple.php` exista en:
   ```
   application/views/default/header_simple.php
   ```

3. Verifica que los controladores carguen el header:
   ```php
   $this->load->view('default/header_simple', $data_header);
   ```

4. Abre la página fuente (Ctrl+U) y verifica:
   - Que contenga las líneas del dropdown
   -Que las rutas a CSS sean correctas
   - Que no haya errores de contenido dinámico

---

**Última Actualización**: 6 de Febrero de 2026  
**Versión**: 2.0
