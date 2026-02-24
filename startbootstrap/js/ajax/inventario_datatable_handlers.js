/**
 * INVENTARIO_DATATABLE_HANDLERS.JS
 * Manejadores de eventos para DataTables del Inventario
 * Optimizado para server-side processing
 */

document.addEventListener('DOMContentLoaded', function() {
    // Event delegation para botones de editar y eliminar
    $(document).on('click', '.btn-editar', function(e) {
        e.preventDefault();
        const noInventario = $(this).data('inv');
        editInventario(noInventario);
        $('#inventarioModal').modal('show');
    });

    $(document).on('click', '.btn-eliminar', function(e) {
        e.preventDefault();
        const noInventario = $(this).data('inv');
        const title = $(this).data('title');
        
        // Mostrar modal de confirmación
        $('#deleteNoInv').text(noInventario);
        $('#deleteTitle').text(title);
        $('#deleteModal').modal('show');
        
        // Configurar botón de confirmación
        $('#confirmDelete').off('click').on('click', function() {
            $('#deleteModal').modal('hide');
            deleteInventario(noInventario);
        });
    });
});

/**
 * Edita un inventario
 */
function editInventario(no_inventario) {
    $.ajax({
        url: base_url + 'inventario/get_data',
        data: { no_inventario: no_inventario },
        type: 'POST',
        dataType: 'json',
        success: function(data) {
            if (data.inventario && data.inventario.length > 0) {
                let item = data.inventario[0];
                
                $('#inventario_id_edit').val(item.No_inventario);
                $('#no_inventario').val(item.No_inventario);
                $('#titulo').val(item.Titulo);
                $('#autor').val(item.Autor);
                $('#editorial').val(item.Editorial);
                $('#edicion').val(item.Edicion_Anio);
                $('#isbn').val(item.ISBN);
                
                // Cambiar título y botón a "Actualizar"
                $('#modalTitle').text('Editar Material');
                $('#saveButtonText').text('Actualizar Material');
                
                $('#inventarioModal').modal('show');
            } else {
                showNotification('No se encontró el material', 'error');
            }
        },
        error: function(err) {
            console.error('Error:', err);
            showNotification('Error al cargar los datos', 'error');
        }
    });
}

/**
 * Elimina un inventario
 */
function deleteInventario(no_inventario) {
    $.ajax({
        url: base_url + 'inventario/delete',
        data: { no_inventario: no_inventario },
        type: 'POST',
        dataType: 'json',
        success: function(data) {
            showNotification(data.msg, data.tipo);
            
            // Recargar DataTables
            $('#tablaInventario').DataTable().ajax.reload(null, false);
        },
        error: function(err) {
            console.error('Error:', err);
            showNotification('Error al eliminar', 'error');
        }
    });
}
