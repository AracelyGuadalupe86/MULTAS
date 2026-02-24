function grafica(event) {
    
    event.preventDefault();
    year=document.getElementById('year').value;
    alert(year)
    $.ajax({
        url: 'Reportes/get_data_grafica',
        data: { year },
        type: 'POST',
        dataType: 'json',
        success: function (res) {
            //console.log(res);
            let valores={
                pagados:[0,0,0,0,0,0,0,0,0,0,0,0],
                nopagados:[0,0,0,0,0,0,0,0,0,0,0,0]
            }
            res.no_pagada.forEach(element => {
                valores.nopagados[(element.mes-1)]=parseInt(element.total);
            });
            res.pagada.forEach(item => {
                valores.pagados[(item.mes-1)]=parseInt(item.total);
            });
            //valores.pagados[1]=500;

            console.log(valores)
            var ctx = document.getElementById('myChart').getContext('2d');
            var chart = new Chart(ctx, {
                // The type of chart we want to create
                type: 'line', // also try bar or other graph types
                // The data for our dataset
                data: {
                    labels: ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
                    // Information about the dataset
                    datasets: [{
                        label: "Pagadas",
                        //backgroundColor: 'lightblue',
                        borderColor: 'royalblue',
                        data: valores.pagados,
                    }, {
                        label: "No pagadas",
                        //backgroundColor: 'red',
                        borderColor: 'red',
                        
                        data: valores.nopagados,
                    }
                    ]
                },
                // Configuration options
                options: {
                    layout: {
                        padding: 10,
                    },
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: 'Gráfica de multas'
                    },
                    scales: {
                        yAxes: [{
                            scaleLabel: {
                                display: true,
                                labelString: 'Número de multas'
                            }
                        }],
                        xAxes: [{
                            scaleLabel: {
                                display: true,
                                labelString: 'Reporte de multas'
                            }
                        }]
                    }
                }
            });
        },
        error: function (err) {
            console.log(err.fail().responseText);
            console.error('error en la petición');
        }
    });
}

/**
 * Abre el modal para editar la multa
 */
function editarMulta(button) {
    console.log('editarMulta called');
    // Obtener datos del botón
    var folio = button.getAttribute('data-folio');
    var fecha_vencido = button.getAttribute('data-fecha');
    var id_etiqueta = button.getAttribute('data-etiqueta');
    var personal = button.getAttribute('data-personal');
    var cobrado = button.getAttribute('data-cobrado');

    console.log('Datos:', {folio, fecha_vencido, id_etiqueta, personal, cobrado});

    // Llenar el modal con los datos
    document.getElementById('editFolio').value = folio;
    document.getElementById('editFechaLimite').value = fecha_vencido;
    document.getElementById('editEtiqueta').value = id_etiqueta;
    document.getElementById('editPersonal').value = personal;
    document.getElementById('editTotal').value = cobrado;

    // Mostrar el modal
    document.getElementById('editarModal').style.display = 'block';
    console.log('Modal shown');
}

/**
 * Cierra el modal de edición
 */
function cerrarModalEditar() {
    document.getElementById('editarModal').style.display = 'none';
}

/**
 * Confirma y elimina una multa
 */
function confirmarEliminar(folio) {
    if (!folio || folio.trim() === '') {
        alert('Folio no válido');
        return;
    }
    
    // Confirmar eliminación
    if (confirm('¿Está seguro de que desea eliminar esta multa? Esta acción no se puede deshacer.')) {
        $.ajax({
            url: base_url + 'multas/eliminar_multa',
            type: 'POST',
            data: { folio: folio },
            dataType: 'json',
            success: function(response) {
                if (response.estado === 'success') {
                    alert('Multa eliminada correctamente');
                    // Recargar la tabla
                    location.reload();
                } else {
                    alert('Error: ' + response.mensaje);
                }
            },
            error: function(xhr) {
                alert('Error al eliminar la multa');
                console.log(xhr);
            }
        });
    }
}

/**
 * Evento para guardar la edición
 */
$(document).ready(function() {
    $('#btnGuardarEdicion').click(function() {
        console.log('Botón guardar clicked');
        // Enviar AJAX con datos simples
        $.ajax({
            url: base_url + 'multas/actualizar_multa',
            type: 'POST',
            data: {
                folio: $('#editFolio').val(),
                fecha_limite: $('#editFechaLimite').val(),
                etiqueta: $('#editEtiqueta').val(),
                tipo_personal: $('#editPersonal').val(),
                total: $('#editTotal').val()
            },
            dataType: 'json',
            success: function(response) {
                console.log('Response:', response);
                if (response.estado === 'success') {
                    alert('Multa actualizada correctamente');
                    cerrarModalEditar();
                    // Recargar la página para actualizar la tabla
                    location.reload();
                } else {
                    alert('Error: ' + response.mensaje);
                    if (response.mensaje !== 'No hay cambios para guardar') {
                        cerrarModalEditar();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', xhr, status, error);
                alert('Error al actualizar la multa: ' + error);
            }
        });
    });
});


