// Variables globales para materiales
let material1 = '';
let material2 = '';

// Función para cargar datos de inventario
function cargarDatosInventario() {
    const noInventario = document.getElementById('select_inventario').value;
    
    if (!noInventario) {
        limpiarCamposModal();
        return;
    }
    
    // Mostrar carga
    document.getElementById('input_titulo').value = 'Cargando...';
    
    fetch(`${base_url}inventario/get_inventario_by_no`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `no_inventario=${noInventario}`
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.length > 0) {
            const inv = data[0];
            document.getElementById('select_tipo_material').value = inv.id_material || '';
            document.getElementById('input_titulo').value = inv.Titulo || inv.titulo || '';
            document.getElementById('input_autor').value = inv.autor || inv.Autor || '';
            document.getElementById('input_editorial').value = inv.editorial || inv.Editorial || '';
            document.getElementById('input_edicion').value = inv.edicion || inv.Edicion_Anio || '';
            document.getElementById('input_isbn').value = inv.isbn || inv.ISBN || '';
        } else {
            limpiarCamposModal();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        limpiarCamposModal();
    });
}

// Función para agregar material
function agregarMaterial() {
    const inventario = document.getElementById('select_inventario').value;
    const tipo = document.getElementById('select_tipo_material').value;
    
    if (!inventario || !tipo) {
        alert('Seleccione inventario y tipo de material');
        return;
    }
    
    // Verificar duplicados
    if ((material1 && material1.includes(inventario)) || (material2 && material2.includes(inventario))) {
        alert('Este material ya está agregado');
        return;
    }
    
    const datos = `${inventario}~${tipo}~${document.getElementById('input_titulo').value}~${document.getElementById('input_autor').value}~${document.getElementById('input_editorial').value}~${document.getElementById('input_edicion').value}~${document.getElementById('input_isbn').value}`;
    
    if (!material1) {
        material1 = datos;
    } else if (!material2) {
        material2 = datos;
    } else {
        alert('Máximo 2 materiales permitidos');
        return;
    }
    
    actualizarListaMateriales();
    $('#modalAgregarMaterial').modal('hide');
    limpiarCamposModal();
}

// Función para limpiar campos del modal
function limpiarCamposModal() {
    document.getElementById('select_inventario').value = '';
    document.getElementById('select_tipo_material').value = '';
    document.getElementById('input_titulo').value = '';
    document.getElementById('input_autor').value = '';
    document.getElementById('input_editorial').value = '';
    document.getElementById('input_edicion').value = '';
    document.getElementById('input_isbn').value = '';
}

// Función para actualizar lista visual
function actualizarListaMateriales() {
    const lista = document.getElementById('lista');
    
    // Limpiar lista actual (excepto header)
    while (lista.children.length > 1) {
        lista.removeChild(lista.lastChild);
    }
    
    // Agregar material 1
    if (material1) {
        const partes = material1.split('~');
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.innerHTML = `
            <div class="flex-grow-1">
                <div class="row">
                    <div class="col-md-3"><strong>Inventario:</strong> ${partes[0]}</div>
                    <div class="col-md-6"><strong>Título:</strong> ${partes[2] || 'N/A'}</div>
                    <div class="col-md-3"><strong>Autor:</strong> ${partes[3] || 'N/A'}</div>
                </div>
            </div>
            <button class="btn btn-sm btn-danger" onclick="eliminarMaterial(1)">
                <i class="fas fa-trash"></i>
            </button>
        `;
        lista.appendChild(li);
    }
    
    // Agregar material 2
    if (material2) {
        const partes = material2.split('~');
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.innerHTML = `
            <div class="flex-grow-1">
                <div class="row">
                    <div class="col-md-3"><strong>Inventario:</strong> ${partes[0]}</div>
                    <div class="col-md-6"><strong>Título:</strong> ${partes[2] || 'N/A'}</div>
                    <div class="col-md-3"><strong>Autor:</strong> ${partes[3] || 'N/A'}</div>
                </div>
            </div>
            <button class="btn btn-sm btn-danger" onclick="eliminarMaterial(2)">
                <i class="fas fa-trash"></i>
            </button>
        `;
        lista.appendChild(li);
    }
    
    // Actualizar campos ocultos
    document.getElementById('material1_hidden').value = material1 || '';
    document.getElementById('material2_hidden').value = material2 || '';
}

// Función para eliminar material
function eliminarMaterial(numero) {
    if (confirm('¿Eliminar este material?')) {
        if (numero === 1) {
            material1 = material2;
            material2 = '';
        } else {
            material2 = '';
        }
        actualizarListaMateriales();
    }
}

// Función para calcular diferencias de fechas
function diff_fechas() {
    const fechaLimite = document.getElementById('fecha_lim_dev').value;
    const fechaDevolucion = document.getElementById('fecha_dev').value;
    
    if (!fechaLimite) return;
    
    const limite = new Date(fechaLimite);
    const devolucion = new Date();
    
    if (fechaDevolucion) {
        const partes = fechaDevolucion.split('/');
        if (partes.length === 3) {
            devolucion.setFullYear(partes[2], partes[1] - 1, partes[0]);
        }
    }
    
    const diffTime = devolucion - limite;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    const diasAtraso = Math.max(0, diffDays);
    document.getElementById('dias_retraso').value = diasAtraso;
    calcularPrecio();
}

// Función para calcular precio
function calcularPrecio() {
    const tipoPersonal = document.getElementById('tipo_personal').value;
    const diasAtraso = parseInt(document.getElementById('dias_retraso').value) || 0;
    
    if (!tipoPersonal || diasAtraso <= 0) {
        document.getElementById('monto_numero').value = '0.00';
        document.getElementById('monto_texto').value = '';
        return;
    }
    
    fetch(`${base_url}multas/get_precio_multa`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `personal=${tipoPersonal}`
    })
    .then(response => response.json())
    .then(data => {
        let precioUnitario = 0;
        if (data && data.length > 0 && data[0].precio) {
            precioUnitario = parseFloat(data[0].precio);
        } else {
            switch(tipoPersonal) {
                case 'alumno': precioUnitario = 10; break;
                case 'profesor': precioUnitario = 15; break;
                case 'administrativo': precioUnitario = 20; break;
                default: precioUnitario = 10;
            }
        }
        
        const montoTotal = precioUnitario * diasAtraso;
        document.getElementById('monto_numero').value = montoTotal.toFixed(2);
        document.getElementById('monto_texto').value = numeroALetras(montoTotal);
    })
    .catch(error => {
        console.error('Error al obtener precio:', error);
        let precioUnitario = 10;
        switch(tipoPersonal) {
            case 'alumno': precioUnitario = 10; break;
            case 'profesor': precioUnitario = 15; break;
            case 'administrativo': precioUnitario = 20; break;
        }
        const montoTotal = precioUnitario * diasAtraso;
        document.getElementById('monto_numero').value = montoTotal.toFixed(2);
        document.getElementById('monto_texto').value = numeroALetras(montoTotal);
    });
}

// Función para mostrar/ocultar secciones
document.getElementById('tipo_personal')?.addEventListener('change', function() {
    const tipo = this.value;
    document.getElementById('alumno').classList.add('d-none');
    document.getElementById('maestro').classList.add('d-none');
    document.getElementById('administrativo').classList.add('d-none');
    
    if (tipo === 'alumno') {
        document.getElementById('alumno').classList.remove('d-none');
    } else if (tipo === 'profesor') {
        document.getElementById('maestro').classList.remove('d-none');
    } else if (tipo === 'administrativo') {
        document.getElementById('administrativo').classList.remove('d-none');
    }
    calcularPrecio();
});

// Función para obtener nombre de alumno
function get_nombre_alumno() {
    const matricula = document.getElementById('matricula').value;
    if (matricula.length < 9) return;
    
    fetch(`${base_url}alumno/get_alumno_by_matricula`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `matricula=${matricula}`
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.length > 0) {
            const alumno = data[0];
            document.getElementById('name_alumno').value = alumno.nombre || '';
            document.getElementById('app_alumno').value = alumno.apellido_paterno || '';
            document.getElementById('apm_alumno').value = alumno.apellido_materno || '';
        }
    })
    .catch(error => console.error('Error al obtener alumno:', error));
}

// Función para cancelar
function cancelar(event) {
    event.preventDefault();
    if (confirm('¿Está seguro de cancelar? Los datos no guardados se perderán.')) {
        window.location.href = base_url;
    }
}

// Función para convertir números a letras
function numeroALetras(num) {
    const unidades = ['cero', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve'];
    const decenas = ['diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve'];
    const decenas2 = ['veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'];
    
    if (num < 10) return unidades[num];
    if (num < 20) return decenas[num - 10];
    if (num < 100) {
        const decena = Math.floor(num / 10);
        const unidad = num % 10;
        return unidad > 0 ? decenas2[decena - 2] + ' y ' + unidades[unidad] : decenas2[decena - 2];
    }
    if (num < 1000) {
        const centena = Math.floor(num / 100);
        const resto = num % 100;
        if (centena === 1) return 'ciento ' + numeroALetras(resto);
        return unidades[centena] + 'cientos ' + numeroALetras(resto);
    }
    
    return num.toFixed(2) + ' pesos';
}

// Función principal para guardar la multa
function multar(event) {
    event.preventDefault();
    
    const tipoPersonal = document.getElementById('tipo_personal').value;
    const fechaLimite = document.getElementById('fecha_lim_dev').value;
    const etiqueta = document.getElementById('etiqueta').value;
    const diasAtraso = parseInt(document.getElementById('dias_retraso').value) || 0;
    const monto = parseFloat(document.getElementById('monto_numero').value) || 0;
    
    if (!tipoPersonal || !fechaLimite || !etiqueta || diasAtraso <= 0 || monto <= 0) {
        alert('Complete todos los campos obligatorios');
        return;
    }
    
    let identificador = '';
    let nombre = '';
    let select = '';
    let programa = '';
    
    if (tipoPersonal === 'alumno') {
        identificador = document.getElementById('matricula').value;
        nombre = `${document.getElementById('name_alumno').value} ${document.getElementById('app_alumno').value} ${document.getElementById('apm_alumno').value}`;
        select = document.getElementById('alumno_division').value;
        programa = document.getElementById('alumno_programa').value;
    } else if (tipoPersonal === 'profesor') {
        identificador = document.getElementById('id_maestro').value;
        nombre = `${document.getElementById('name_maestro').value} ${document.getElementById('ape_pat_maestro').value} ${document.getElementById('ape_mat_maestro').value}`;
        select = document.getElementById('docente_division').value;
    } else if (tipoPersonal === 'administrativo') {
        identificador = document.getElementById('id_administrativo').value;
        nombre = `${document.getElementById('name_administrativo').value} ${document.getElementById('ape_pat_adminis').value} ${document.getElementById('ape_mat_adminis').value}`;
        select = document.getElementById('admini_area').value;
    }
    
    if (!identificador) {
        alert('Ingrese el identificador del personal');
        return;
    }
    
    const formData = new FormData();
    formData.append('id_usuario', document.getElementById('idUsuario').value);
    formData.append('fecha_devolucion', document.getElementById('fecha_dev').value);
    formData.append('fecha_limite', fechaLimite);
    formData.append('etiqueta', etiqueta);
    formData.append('tipo_persona', tipoPersonal);
    formData.append('identificador', identificador);
    formData.append('monto', monto);
    formData.append('montoText', document.getElementById('monto_texto').value);
    formData.append('material1', material1);
    formData.append('material2', material2);
    formData.append('nombre', nombre);
    formData.append('diasAtrasados', diasAtraso);
    formData.append('select', select);
    formData.append('programa', programa);
    
    if (tipoPersonal === 'alumno') {
        formData.append('s_nombre', document.getElementById('name_alumno').value);
        formData.append('s_apellidop', document.getElementById('app_alumno').value);
        formData.append('s_apellidom', document.getElementById('apm_alumno').value);
    } else if (tipoPersonal === 'profesor') {
        formData.append('s_nombre', document.getElementById('name_maestro').value);
        formData.append('s_apellidop', document.getElementById('ape_pat_maestro').value);
        formData.append('s_apellidom', document.getElementById('ape_mat_maestro').value);
    } else if (tipoPersonal === 'administrativo') {
        formData.append('s_nombre', document.getElementById('name_administrativo').value);
        formData.append('s_apellidop', document.getElementById('ape_pat_adminis').value);
        formData.append('s_apellidom', document.getElementById('ape_mat_adminis').value);
    }
    
    fetch(`${base_url}multas/multar`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert('Error: ' + data.error);
        } else if (data.datos) {
            alert('Multa creada con folio: ' + data.datos.folio);
            window.location.href = `${base_url}multas/pdf`;
        } else {
            alert('Respuesta inesperada del servidor');
        }
    })
    .catch(error => {
        console.error('Error al crear multa:', error);
        alert('Error al crear la multa. Intente nuevamente.');
    });
}

// Event listeners cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    // Evento change para select de inventario
    document.getElementById('select_inventario')?.addEventListener('change', cargarDatosInventario);
    
    // Evento click para botón agregar
    document.getElementById('btnAgregarMaterial')?.addEventListener('click', agregarMaterial);
    
    // Limpiar modal al cerrar
    $('#modalAgregarMaterial').on('hidden.bs.modal', function () {
        limpiarCamposModal();
    });
    
    // Configurar fecha actual
    const today = new Date();
    const fechaFormateada = today.getDate().toString().padStart(2, '0') + '/' + 
                          (today.getMonth() + 1).toString().padStart(2, '0') + '/' + 
                          today.getFullYear();
    const fechaDevInput = document.getElementById('fecha_dev');
    if (fechaDevInput) {
        fechaDevInput.value = fechaFormateada;
    }
});
