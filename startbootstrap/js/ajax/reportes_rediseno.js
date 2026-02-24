/**
 * Funciones para el Reporte Rediseñado
 * Incluye: Filtros, Estadísticas, Exportación
 */

// Variables globales
let datosOriginales = [];
let datosActuales = [];

// Inicializar al cargar la página
$(document).ready(function() {
    // Extraer datos de la tabla
    extraerDatosTabla();
    
    // Calcular estadísticas
    calcularEstadisticas();
    
    // Evento para abrir modal de edición
    $('#btnGuardarEdicion').click(function() {
        guardarEdicion();
    });
    
    // Cerrar modal con ESC
    $(document).keydown(function(e) {
        if (e.key == "Escape") {
            $('#editarModal').modal('hide');
        }
    });
});

/**
 * Extrae los datos de la tabla para procesar
 */
function extraerDatosTabla() {
    datosOriginales = [];
    
    $('#ejemplo tbody tr').not(':contains("No hay")').each(function() {
        const celdas = $(this).find('td');
        if (celdas.length > 0) {
            datosOriginales.push({
                folio: celdas.eq(0).text().trim(),
                fechaCreada: celdas.eq(1).text().trim(),
                vencimiento: celdas.eq(2).text().trim(),
                etiqueta: celdas.eq(3).text().trim(),
                janium: celdas.eq(4).text().trim(),
                personal: celdas.eq(5).text().trim(),
                id: celdas.eq(6).text().trim(),
                nombre: celdas.eq(7).text().trim(),
                area: celdas.eq(8).text().trim(),
                estado: celdas.eq(9).text().includes('Pagada') ? 'Pagada' : 'No pagada',
                atendido: celdas.eq(10).text().trim()
            });
        }
    });
    
    datosActuales = JSON.parse(JSON.stringify(datosOriginales));
}

/**
 * Calcula estadísticas de multas
 */
function calcularEstadisticas() {
    if (datosActuales.length === 0) {
        $('#totalMultas').text('0');
        $('#multasPagadas').text('0');
        $('#multasPendientes').text('0');
        $('#porcentajeCobro').text('0%');
        return;
    }
    
    const total = datosActuales.length;
    const pagadas = datosActuales.filter(d => d.estado === 'Pagada').length;
    const pendientes = datosActuales.filter(d => d.estado === 'No pagada').length;
    const porcentaje = total > 0 ? Math.round((pagadas / total) * 100) : 0;
    
    $('#totalMultas').text(total);
    $('#multasPagadas').text(pagadas);
    $('#multasPendientes').text(pendientes);
    $('#porcentajeCobro').text(porcentaje + '%');
}

/**
 * Aplica los filtros a la tabla
 */
function aplicarFiltros() {
    const folio = $('#filtroFolio').val().toLowerCase();
    const persona = $('#filtroPersona').val().toLowerCase();
    const etiqueta = $('#filtroEtiqueta').val().toLowerCase();
    const estado = $('#filtroEstado').val();
    const fechaInicio = $('#filtroFechaInicio').val();
    const fechaFin = $('#filtroFechaFin').val();
    
    datosActuales = datosOriginales.filter(dato => {
        let cumple = true;
        
        // Filtro por folio
        if (folio && !dato.folio.toLowerCase().includes(folio)) cumple = false;
        
        // Filtro por persona
        if (persona && !dato.nombre.toLowerCase().includes(persona)) cumple = false;
        
        // Filtro por etiqueta
        if (etiqueta && !dato.etiqueta.toLowerCase().includes(etiqueta)) cumple = false;
        
        // Filtro por estado
        if (estado && dato.estado !== estado) cumple = false;
        
        // Filtro por fecha (simplificado, solo texto)
        if (fechaInicio || fechaFin) {
            const fecha = convertirFecha(dato.fechaCreada);
            if (fechaInicio && fecha < fechaInicio) cumple = false;
            if (fechaFin && fecha > fechaFin) cumple = false;
        }
        
        return cumple;
    });
    
    mostrarDatosFiltrrados();
    calcularEstadisticas();
    
    // Mostrar notificación
    toastr.success(`Se encontraron ${datosActuales.length} registro(s)`, 'Filtros aplicados');
}

/**
 * Limpia todos los filtros
 */
function limpiarFiltros() {
    $('#filtroFolio').val('');
    $('#filtroPersona').val('');
    $('#filtroEtiqueta').val('');
    $('#filtroEstado').val('');
    $('#filtroFechaInicio').val('');
    $('#filtroFechaFin').val('');
    
    datosActuales = JSON.parse(JSON.stringify(datosOriginales));
    mostrarDatosFiltrrados();
    calcularEstadisticas();
    
    toastr.info('Filtros limpios', 'Reporte inicial');
}

/**
 * Convierte fecha de formato DD/MM/YYYY a YYYY-MM-DD
 */
function convertirFecha(fecha) {
    const partes = fecha.split('/');
    return partes[2] + '-' + partes[1] + '-' + partes[0];
}

/**
 * Muestra los datos filtrados en la tabla
 */
function mostrarDatosFiltrrados() {
    const tbody = $('#ejemplo tbody');
    tbody.html('');
    
    if (datosActuales.length === 0) {
        tbody.html('<tr><td colspan="12" class="text-center text-gray-600"><i class="fas fa-inbox"></i> No hay registro(s) que coincidan con los filtros</td></tr>');
        return;
    }
    
    datosActuales.forEach(dato => {
        const estadoBadge = dato.estado === 'Pagada' 
            ? '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Pagada</span>'
            : '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pendiente</span>';
        
        const colorEtiqueta = getColorEtiqueta(dato.etiqueta);
        
        const html = `
            <tr>
                <td class="font-weight-bold text-primary">${dato.folio}</td>
                <td class="text-center">${dato.fechaCreada}</td>
                <td class="text-center">${dato.vencimiento}</td>
                <td class="text-center"><span class="badge ${colorEtiqueta}">${dato.etiqueta}</span></td>
                <td class="text-center">${dato.janium}</td>
                <td class="text-center">${dato.personal}</td>
                <td class="text-center">${dato.id}</td>
                <td>${dato.nombre}</td>
                <td class="text-center">${dato.area}</td>
                <td class="text-center">${estadoBadge}</td>
                <td class="text-center">${dato.atendido}</td>
                <td class="text-center">
                    <button class="btn btn-info btn-sm" onclick="abrirEditarModal('${dato.folio}')" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="confirmarEliminar('${dato.folio}')" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(html);
    });
    
    // Reinicializar DataTable
    if ($.fn.dataTable.isDataTable('#ejemplo')) {
        $('#ejemplo').DataTable().destroy();
    }
}

/**
 * Obtiene el color de badge según la etiqueta
 */
function getColorEtiqueta(etiqueta) {
    switch(etiqueta.toLowerCase()) {
        case 'blanca': return 'bg-light text-dark border';
        case 'amarilla': return 'bg-warning text-dark';
        case 'roja': return 'bg-danger text-white';
        case 'verde': return 'bg-success text-white';
        default: return 'bg-secondary text-white';
    }
}

/**
 * Abre el modal para editar una multa
 */
function abrirEditarModal(folio) {
    const dato = datosActuales.find(d => d.folio === folio);
    if (!dato) {
        toastr.error('No se encontró la multa', 'Error');
        return;
    }
    
    $('#editFolio').val(folio);
    $('#editFechaLimite').val(convertirFecha(dato.vencimiento));
    $('#editEtiqueta').val(dato.etiqueta);
    $('#editPersonal').val(dato.personal.toLowerCase());
    
    $('#editarModal').modal('show');
}

/**
 * Guarda la edición de una multa
 */
function guardarEdicion() {
    const folio = $('#editFolio').val();
    const fechaLimite = $('#editFechaLimite').val();
    const etiqueta = $('#editEtiqueta').val();
    const tipoPersonal = $('#editPersonal').val();
    const total = $('#editTotal').val();
    
    if (!folio || !fechaLimite || !etiqueta || !tipoPersonal || !total) {
        toastr.error('Completa todos los campos', 'Validación');
        return;
    }
    
    $.ajax({
        url: base_url + 'multas/actualizar_multa',
        type: 'POST',
        data: {
            folio: folio,
            fecha_limite: fechaLimite,
            etiqueta: etiqueta,
            tipo_personal: tipoPersonal,
            total: total
        },
        dataType: 'json',
        success: function(response) {
            if (response.estado === 'success') {
                toastr.success('Multa actualizada correctamente', 'Éxito');
                $('#editarModal').modal('hide');
                location.reload();
            } else {
                toastr.error(response.mensaje, 'Error');
            }
        },
        error: function(xhr, status, error) {
            toastr.error('Error al actualizar: ' + error, 'Error');
        }
    });
}

/**
 * Confirma la eliminación de una multa
 */
function confirmarEliminar(folio) {
    if (confirm('¿Está seguro de que desea eliminar esta multa?')) {
        $.ajax({
            url: base_url + 'multas/eliminar',
            type: 'POST',
            data: { folio: folio },
            dataType: 'json',
            success: function(response) {
                if (response.estado === 'success') {
                    toastr.success('Multa eliminada correctamente', 'Éxito');
                    location.reload();
                } else {
                    toastr.error(response.mensaje, 'Error');
                }
            },
            error: function() {
                toastr.error('Error al eliminar', 'Error');
            }
        });
    }
}

/**
 * Exporta el reporte a Excel/CSV
 */
function exportarReporte() {
    const fecha = new Date().toLocaleDateString('es-MX').replace(/\//g, '-');
    const nombreArchivo = `Reporte-Multas-${fecha}.csv`;
    
    let csv = 'Folio,Fecha Creada,Vencimiento,Etiqueta,Janium,Personal,ID,Nombre,Área,Estado,Atendido por\n';
    
    datosActuales.forEach(dato => {
        const fila = [
            dato.folio,
            dato.fechaCreada,
            dato.vencimiento,
            dato.etiqueta,
            dato.janium,
            dato.personal,
            dato.id,
            dato.nombre,
            dato.area,
            dato.estado,
            dato.atendido
        ].join(',');
        csv += fila + '\n';
    });
    
    // Crear blob y descargar
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = nombreArchivo;
    link.click();
    
    toastr.success('Reporte exportado correctamente', 'Descarga completada');
}

/**
 * Funciones heredadas para compatibilidad
 */
function editarMulta(btn) {
    const folio = $(btn).data('folio');
    abrirEditarModal(folio);
}

function cerrarModalEditar() {
    $('#editarModal').modal('hide');
}
