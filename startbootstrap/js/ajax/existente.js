
function busca_multa(evt) {
    evt.preventDefault();
    document.getElementById('formato').className='d-none';
    folio=document.getElementById('folio').value;
    $.ajax({
        url: 'multas/find_Multa',
        data: { folio },
        type: 'POST',
        dataType: 'json',
        success: function (data) {
            if (data.datos.length!=0) {               
                let datos=data.datos[0];
                document.getElementById('formato').className='animated pulse';
                console.log(datos)
                document.getElementById('fecha_lim_dev').value=datos.fecha_limite;
                diff_fechas();
                document.getElementById('tipo_personal').value=datos.personal;
                calcularPrecio();
                document.getElementById('identificador').value=datos.id_multado;
                document.getElementById('nombre').value=datos.nombre_multado
                document.getElementById('etiqueta').value='Etiqueta '+datos.etiqueta;
                document.getElementById('folioM').value=datos.folio;
                document.getElementById('monto_numero').value = datos.precio;
                alert
                $.ajax({
                    url: 'multas/find_articulo',
                    data: { folio },
                    type: 'POST',
                    dataType: 'json',
                    success: function (data) {      
                        var articulo = '';
                        var id = 1;
                        data.articulos.forEach(i => {
                            articulo += FormatoArticulo(id, i.no_inventario, i.tipo_material, i.ISBN, i.edicion_anio, i.titulo, i.Autor, i.Editorial);
                            id++;
                        });
                        document.getElementById('lista').innerHTML = articulo;                  
                    },
                    error: function (err) {
                        console.log(err.fail().responseText);
                        console.error('error en la petición');
                    }
                });                                
            }else{
                document.getElementById('formato').className='d-none';
                notificacion('Folio no existe', 'error');
            }           
        },
        error: function (err) {
            console.log(err.fail().responseText);
            console.error('error en la petición');
        }
    });
}

function busca_multa_apagar(evt) {    
    evt.preventDefault();
    document.getElementById('formato').className='d-none';
    folio=document.getElementById('folio').value;
    $.ajax({
        url: 'multas/find_Multa',
        data: { folio },
        type: 'POST',
        dataType: 'json',
        success: function (data) {
            if (data.datos.length!=0) {               
                let datos=data.datos[0];
                document.getElementById('formato').className='animated pulse';              
                document.getElementById('tipo_personal').value=datos.personal;                
                document.getElementById('identificador').value=datos.id_multado;
                document.getElementById('nombre').value=datos.nombre_multado;
                document.getElementById('etiqueta').value='Etiqueta '+datos.etiqueta;
                document.getElementById('folioM').value=datos.folio;
                $.ajax({
                    url: 'multas/find_articulo',
                    data: { folio },
                    type: 'POST',
                    dataType: 'json',
                    success: function (data) {      
                        var articulo = '';
                        var id = 1;
                        data.articulos.forEach(i => {
                            articulo += FormatoArticulo(id, i.no_inventario, i.tipo_material, i.ISBN, i.edicion_anio, i.titulo, i.Autor, i.Editorial);
                            id++;
                        });
                        document.getElementById('lista').innerHTML = articulo;                  
                    },
                    error: function (err) {
                        console.log(err.fail().responseText);
                        console.error('error en la petición');
                    }
                });                                
            }else{
                document.getElementById('formato').className='d-none';
                notificacion('Folio no existe', 'error');
            }           
        },
        error: function (err) {
            console.log(err.fail().responseText);
            console.error('error en la petición');
        }
    });
}
function pagar() {
    if(confirm("¿Pagar multa?")){
        folio=document.getElementById('folio').value;
        $.ajax({
            url: 'multas/pagar_multa',
            data: { folio },
            type: 'POST',
            dataType: 'json', 
            success: function (res) {                        
            console.log(res)
            notificacion(res.msg, res.status);
            },
            error: function (err) {
                console.log(err.fail().responseText);
                console.error('error en la petición');
            }
        });
    }else{
        alert("Acción cancelada");
    }
}


function FormatoArticulo(id,inventario,tipo,isbn,edicion_anio, titulo, autor, editorial){
    let dato='';
    dato += `<li class="list-group-item text-center" id="articulo${id}">
                <b>No. inventario: </b>${inventario} 
                <b>Tipo: </b> ${tipo} 
                <b>T&iacute;tulo: </b> ${titulo}
                <b>Editorial: </b> ${editorial}
                <b>Autor: </b> ${autor}`;
    if (isbn.length>0) {
        dato+=` <b>ISBN</b>: ${isbn} `;
    }
    if (edicion_anio.length>0) {
        dato+=` <b>Edici&oacute;n - A&ntilde;o:</b> ${edicion_anio} `;
    }
    return dato+='</li>';
}
function renuevaMulta(){
    let Tipo_personal=document.getElementById('tipo_personal').value;
    let dias_atrasados=document.getElementById('dias_retraso').value;
    let etiqueta=document.getElementById('etiqueta').value;
    let fecha_creada=document.getElementById('fecha_dev').value;
    let fecha_limite=document.getElementById('fecha_lim_dev').value;
    let folio =document.getElementById('folioM').value;
    let material1=document.getElementById('articulo1').textContent;
    let material2='';
    if(document.getElementById('articulo2')){
        let material2=document.getElementById('articulo2').textContent;
    }
    let monto =document.getElementById('monto_numero').value;
    let montoText=document.getElementById('monto_texto').value;
    let multado=document.getElementById('identificador').value;
    let nombre=document.getElementById('nombre').value;
    let fecha =document.getElementById('fecha_dev').value;
    $.ajax({
        url:"multas/renueva",
        data:{
            Tipo_personal,dias_atrasados,etiqueta,
            fecha_creada,fecha_limite,material1,
            material2,monto,montoText,
            multado,nombre,folio,fecha,
        },
        type:'POST',
        dataType:'json',
        success:(res)=>{
            console.log(res);
            if(res.status=='success'){
                console.log(res);
                notificacion(res.msg, 'success');
                window.open(res.datos.ruta, '_blank');                           
            }else{
                if (res.status=='error') {
                    notificacion(res.msg, 'error');
                }
            }
        },
        error:(err)=>{
            console.log(err);
        }
    });
}

function editarMulta() {
    let folio = document.getElementById('folioM').value;
    if(!folio) {
        notificacion('Por favor busca una multa primero', 'advertencia');
        return;
    }

    // Obtener valores de los campos
    let fecha_limite = document.getElementById('fecha_lim_dev').value;
    let etiqueta = document.getElementById('etiqueta').value;
    let total = document.getElementById('total').value;
    let tipo_personal = document.getElementById('tipo_personal').value;

    if(!fecha_limite || !etiqueta || total === '') {
        notificacion('Por favor complete todos los campos', 'advertencia');
        return;
    }

    // Enviar datos al servidor
    $.ajax({
        url: base_url + 'multas/actualizar_multa',
        type: 'POST',
        data: {
            folio: folio,
            fecha_limite: fecha_limite,
            etiqueta: etiqueta,
            total: total,
            tipo_personal: tipo_personal
        },
        dataType: 'json',
        success: function(response) {
            if (response.estado === 'success') {
                notificacion('Multa actualizada correctamente', 'success');
                setTimeout(function(){
                    window.location.href = base_url + 'reportes';
                }, 2000);
            } else {
                notificacion(response.mensaje, 'error');
            }
        },
        error: function(err) {
            console.log(err);
            notificacion('Error al actualizar la multa', 'error');
        }
    });
}

function eliminarMulta() {
    let folio = document.getElementById('folioM').value;
    if(!folio) {
        notificacion('Por favor busca una multa primero', 'advertencia');
        return;
    }
    
    if(confirm('¿Está seguro de que desea eliminar esta multa?')) {
        $.ajax({
            url: base_url + 'multas/eliminar_multa',
            data: { folio },
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (res.estado === 'success') {
                    notificacion(res.mensaje, 'success');
                    setTimeout(function(){
                        window.location.href = base_url + 'reportes';
                    }, 2000);
                } else {
                    notificacion(res.mensaje, 'error');
                }
            },
            error: function(err) {
                console.log(err);
                notificacion('Error al eliminar la multa', 'error');
            }
        });
    }
}

function cancelarMulta() {
    document.getElementById('formato').className = 'd-none';
    document.getElementById('folio').value = '';
}