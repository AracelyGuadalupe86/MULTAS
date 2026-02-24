function notificacion(msg, err) {
    /**
     * configuracion
     */
    toastr.options.progressBar = true;
    toastr.options.closeMethod = 'slideUp';
    toastr.options.closeDuration = 300;
    toastr.options.closeEasing = 'swing';
    if (err == "success") {
        toastr.success(msg, 'Correcto')
    } else if (err == "error") {
        toastr.error(msg, 'Error')
    } else if (err == "advertencia") {
        toastr.warning(msg, 'Advertencia')
    }
}
function get_data_inventario(){
    var no_inventario = document.getElementById('no_inventario').value;
    $.ajax({
        url: 'Inventario/get_data',
        data: { no_inventario },
        type: 'POST',
        dataType: 'json',
        success: function(data){
            data.inventario.forEach(iterator => {
                (iterator.titulo == '') ? document.getElementById('titulo').value = 'S/D' : document.getElementById('titulo').value = iterator.titulo;

                (iterator.autor == '') ? document.getElementById('autor').value = 'S/D' : document.getElementById('autor').value = iterator.autor;

                (iterator.editorial == '') ? document.getElementById('editorial').value = 'S/D' : document.getElementById('editorial').value = iterator.editorial;

                (iterator.edicion == '') ? document.getElementById('edicion').value = 'S/D' : document.getElementById('edicion').value = iterator.edicion;
                (iterator.isbn == '') ? document.getElementById('isbn').value = 'S/D' : document.getElementById('isbn').value = iterator.isbn;
            });
        },
        error: function(error){
            console.log(error.fail().responseText);
            console.error('error en la petición');
        }
    });
}
function addInventario(e){
    e.preventDefault();
    let no_inventario = document.querySelector('#no_inventario').value;
    let titulo = document.querySelector('#titulo').value;
    let autor = document.querySelector('#autor').value;
    let editorial = document.querySelector('#editorial').value;
    let edicion = document.querySelector('#edicion').value;
    let isbn = document.querySelector('#isbn').value;

    if(no_inventario != ''){
        $.ajax({
            url: 'inventario/inventario',
            data:{
                no_inventario,
                titulo,
                autor,
                editorial,
                edicion,
                isbn
            },
            type: 'POST',
            dataType: 'json',
            success: function (data) {
                notificacion(data.msg, data.type);
                setTimeout(function(){
                    window.location.reload();
                }, 2000);
            },
            error: function (err) {
                console.log(err);
            }
        });
    }else{
        notificacion('Has olvidado agregar un numero de inventario', 'error');
    }
}
function clear_inputs() {
    document.getElementById('no_inventario').value = "";
    document.getElementById('titulo').value = "";
    document.getElementById('autor').value = "";
    document.getElementById('editorial').value = "";
    document.getElementById('isbn').value = "";
    document.getElementById('edicion').value = "";
    document.getElementById('inventario_id_edit').value = "";
    document.getElementById('btn_inventario_action').textContent = "Agregar Inventario";
    document.getElementById('btn_inventario_action').onclick = addInventario;
}

function editInventario(no_inventario) {
    // Cargar datos del inventario
    $.ajax({
        url: 'Inventario/get_data',
        data: { no_inventario },
        type: 'POST',
        dataType: 'json',
        success: function(data){
            if (data.inventario.length > 0) {
                let item = data.inventario[0];
                document.getElementById('no_inventario').value = item.No_inventario;
                document.getElementById('titulo').value = item.Titulo || '';
                document.getElementById('autor').value = item.Autor || '';
                document.getElementById('editorial').value = item.Editorial || '';
                document.getElementById('edicion').value = item.Edicion_Anio || '';
                document.getElementById('isbn').value = item.ISBN || '';
                document.getElementById('inventario_id_edit').value = no_inventario;
                
                // Cambiar botón a actualizar
                document.getElementById('btn_inventario_action').textContent = "Actualizar Inventario";
                document.getElementById('btn_inventario_action').onclick = updateInventario;
                
                // Abrir modal
                $('#exampleModalCenter').modal('show');
            }
        },
        error: function(error){
            console.log(error);
            notificacion('Error al cargar los datos', 'error');
        }
    });
}

function updateInventario(e) {
    e.preventDefault();
    let no_inventario = document.querySelector('#no_inventario').value;
    let titulo = document.querySelector('#titulo').value;
    let autor = document.querySelector('#autor').value;
    let editorial = document.querySelector('#editorial').value;
    let edicion = document.querySelector('#edicion').value;
    let isbn = document.querySelector('#isbn').value;

    if(no_inventario != ''){
        $.ajax({
            url: 'inventario/update',
            data:{
                no_inventario,
                titulo,
                autor,
                editorial,
                edicion,
                isbn
            },
            type: 'POST',
            dataType: 'json',
            success: function (data) {
                notificacion(data.msg, data.type);
                setTimeout(function(){
                    window.location.reload();
                }, 2000);
            },
            error: function (err) {
                console.log(err);
                notificacion('Error al actualizar', 'error');
            }
        });
    }else{
        notificacion('El número de inventario no puede estar vacío', 'error');
    }
}

function deleteInventario(no_inventario) {
    if(confirm('¿Está seguro de que desea eliminar este inventario?')) {
        $.ajax({
            url: 'inventario/delete',
            data: { no_inventario },
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                notificacion(data.msg, data.type);
                setTimeout(function(){
                    window.location.reload();
                }, 2000);
            },
            error: function(err) {
                console.log(err);
                notificacion('Error al eliminar', 'error');
            }
        });
    }
}