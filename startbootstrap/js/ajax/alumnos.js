//peticion para saber el nombre del alumno
function get_nombre_alumno() {
    var matricula = document.getElementById("matricula").value;
    $.ajax({
        url: 'Alumno/get_name',
        data: { matricula },
        type: 'POST',
        dataType: 'json',
        success: function (data) {
            document.getElementById("name_alumno").value = data.nombre;
        },
        error: function (err) {
            console.log(err.responseText);
            console.error('error en la petición');
        }
    });
}

//peticion para saber el nombre del maestro
function get_nombre_maestro() {
    var id = document.getElementById("id_maestro").value;
    $.ajax({
        url: 'Maestro/get_name',
        data: { id },
        type: 'POST',
        dataType: 'json',
        success: function (data) {
            document.getElementById("name_maestro").value = data.nombre;
        },
        error: function (err) {
            console.error('error en la petición');
        }
    });
}

/**
 * funcion para saber la diferencia de dias
 */
function diff_fechas() {
    let fecha_lim_dev = document.getElementById("fecha_lim_dev").value;
    let fecha_dev = document.getElementById("fecha_dev").value;
    
    console.log('=== INICIANDO diff_fechas() ===');
    console.log('Fecha límite:', fecha_lim_dev);
    console.log('Fecha devolución:', fecha_dev);
    
    // Validar que la fecha de vencimiento exista
    if (!fecha_lim_dev) {
        document.getElementById("dias_retraso").value = '';
        notificacion('Debe seleccionar fecha de vencimiento', 'error');
        return;
    }
    
    // Validar que la fecha de devolución exista
    if (!fecha_dev) {
        document.getElementById("dias_retraso").value = '';
        notificacion('No hay fecha de devolución', 'error');
        return;
    }
    
    // Convertir fechas a formato moment
    // fecha_dev viene como "DD/MM/YYYY" (ej: "10/02/2026")
    let fecha_dev_parts = fecha_dev.split('/');
    let fecha_dev_formatted = fecha_dev_parts[2] + '-' + fecha_dev_parts[1] + '-' + fecha_dev_parts[0];
    
    // fecha_lim_dev viene como "YYYY-MM-DD" (ej: "2026-02-05")
    
    let fecha1 = moment(fecha_dev_formatted);
    let fecha2 = moment(fecha_lim_dev);
    let dias = fecha1.diff(fecha2, 'days');
    
    console.log('Fecha devolución formateada:', fecha_dev_formatted);
    console.log('Fecha límite:', fecha_lim_dev);
    console.log('Días calculados:', dias);
    
    if (dias > 0) {
        document.getElementById("dias_retraso").value = dias;
        console.log('Días de retraso establecidos:', dias);

        // Limpiar campos de monto antes de recalcular
        document.getElementById("monto_numero").value = "$0.00";
        document.getElementById("monto_texto").value = "";

        // Disparar cálculo de precio automáticamente
        calcularPrecio();
        return;
    }

    // Si no hay atraso (mismo día o antes del vencimiento), el atraso es 0.
    document.getElementById("dias_retraso").value = 0;
    document.getElementById("monto_numero").value = "$0.00";
    document.getElementById("monto_texto").value = "";
}

function calcularPrecio() {
    let personal = document.getElementById("tipo_personal").value;
    let dias = document.getElementById("dias_retraso").value;
    
    console.log('=== INICIANDO calcularPrecio() ===');
    console.log('Personal:', personal);
    console.log('Días:', dias);
    
    // Validar que tengamos días válidos y tipo de personal
    if (!personal || personal === '' || personal === null) {
        console.log('No hay tipo de personal seleccionado');
        return;
    }
    
    if (dias === '' || dias === null || isNaN(parseInt(dias))) {
        console.log('Días no válidos:', dias);
        document.getElementById("monto_numero").value = "$0.00";
        document.getElementById("monto_texto").value = "";
        return;
    }

    if (parseInt(dias) <= 0) {
        document.getElementById("monto_numero").value = "$0.00";
        document.getElementById("monto_texto").value = "";
        return;
    }
    
    // Mostrar la sección correspondiente según el tipo de personal
    if(personal == 'alumno'){
        if(document.getElementById('alumno')){
            document.getElementById('alumno').className = "row animated bounceInRight ";
        }
        if(document.getElementById('maestro')){
            document.getElementById('maestro').className = "d-none";
        }
        if(document.getElementById('administrativo')){
            document.getElementById('administrativo').className = "d-none";
        }
        get_precio(personal);
    }else if(personal == 'profesor'){
        if(document.getElementById('alumno')){
            document.getElementById('alumno').className = "d-none";
        }
        if(document.getElementById('maestro')){
            document.getElementById('maestro').className = "row animated bounceInRight ";
        }
        if(document.getElementById('administrativo')){
            document.getElementById('administrativo').className = "d-none";
        }
        get_precio(personal);            
    }else if(personal == 'administrativo'){
        if(document.getElementById('alumno')){
            document.getElementById('alumno').className = "d-none";
        }
        if(document.getElementById('maestro')){
            document.getElementById('maestro').className = "d-none";
        }
        if(document.getElementById('administrativo')){
            document.getElementById('administrativo').className = "row animated bounceInRight ";
        }
        get_precio(personal);
    }
}

/**
 * funcion que hace una peticion ajax para saber el precio activo
 */
function get_precio(personal) {
    console.log('=== INICIANDO get_precio() ===');
    console.log('Obteniendo precio para:', personal);
    
    $.ajax({
        url: 'multas/get_precio_multa',
        data: { personal },
        type: 'POST',
        dataType: 'json',
        beforeSend: function() {
            console.log('Enviando petición AJAX para obtener precio...');
        },
        success: function (data) {
            console.log('Respuesta AJAX recibida:', data);
            
            if (!data || data.length === 0) {
                console.log('No se recibieron datos de precio');
                notificacion('No se encontró precio para este tipo de personal', 'error');
                return;
            }
            
            let precio_unitario = parseFloat(data[0].precio);
            console.log('Precio unitario:', precio_unitario);
            
            let dias = parseInt(document.getElementById("dias_retraso").value);
            console.log('Días de retraso:', dias);
            
            if (isNaN(precio_unitario) || isNaN(dias)) {
                console.log('Error: valores no numéricos');
                notificacion('Error en el cálculo del precio', 'error');
                return;
            }
            
            let precio_total = dias * precio_unitario;
            console.log('Precio total calculado:', precio_total);
            
            //llamado a la funcion de formato de los precios
            let precios = formatoPrecio(precio_total);
            document.getElementById("monto_numero").value = precios["numero"];
            document.getElementById("monto_texto").value = precios["numeroLetras"];
            
            console.log('Monto formateado:', precios["numero"]);
            console.log('Monto en letras:', precios["numeroLetras"]);
        },
        error: function (err) {
            console.error('Error en la petición AJAX:', err);
            notificacion('Error al obtener el precio del servidor', 'error');
        }
    });
}

/**
 * funcion para dar formato a los precios ejemplo $12.00 Doce pesos mexicanos
 */
function formatoPrecio(Cantidad) {
    var precios = [];
    const formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2
    })
    precios["numero"] = formatter.format(Cantidad);
    let multaLetras = numeroALetras(Cantidad, {
        plural: 'PESOS MEXICANOS',
        singular: 'PESO MEXICANO',
        centPlural: 'PESOS',
        centSingular: 'PESO'
    });
    precios["numeroLetras"] = multaLetras;
    return precios;
}

/*
*convertidor de numeros a letras
*/
var numeroALetras = (function () {
    // Código basado en https://gist.github.com/alfchee/e563340276f89b22042a
    function Unidades(num) {
        switch (num) {
            case 1: return 'UN';
            case 2: return 'DOS';
            case 3: return 'TRES';
            case 4: return 'CUATRO';
            case 5: return 'CINCO';
            case 6: return 'SEIS';
            case 7: return 'SIETE';
            case 8: return 'OCHO';
            case 9: return 'NUEVE';
        }
    }

    function Decenas(num) {
        let decena = Math.floor(num / 10);
        let unidad = num - (decena * 10);
        switch (decena) {
            case 1:
                if (unidad == 0) return 'DIEZ';
                else if (unidad == 1) return 'ONCE';
                else if (unidad == 2) return 'DOCE';
                else if (unidad == 3) return 'TRECE';
                else if (unidad == 4) return 'CATORCE';
                else if (unidad == 5) return 'QUINCE';
                else if (unidad == 6) return 'DIECISEIS';
                else if (unidad == 7) return 'DIECISIETE';
                else if (unidad == 8) return 'DIECIOCHO';
                else if (unidad == 9) return 'DIECINUEVE';
                else return 'DIECI' + Unidades(unidad);
            case 2:
                if (unidad == 0) return 'VEINTE';
                else if (unidad > 0) return 'VEINTI' + Unidades(unidad);
                break;
            case 3: return DecenasY('TREINTA', unidad);
            case 4: return DecenasY('CUARENTA', unidad);
            case 5: return DecenasY('CINCUENTA', unidad);
            case 6: return DecenasY('SESENTA', unidad);
            case 7: return DecenasY('SETENTA', unidad);
            case 8: return DecenasY('OCHENTA', unidad);
            case 9: return DecenasY('NOVENTA', unidad);
        }
    }

    function DecenasY(strSin, numUnidades) {
        if (numUnidades > 0)
            return strSin + ' Y ' + Unidades(numUnidades)
        else
            return strSin;
    }

    function Centenas(num) {
        let centenas = Math.floor(num / 100);
        let decenas = num - (centenas * 100)
        switch (centenas) {
            case 1:
                if (decenas > 0)
                    return 'CIENTO ' + Decenas(decenas);
                return 'CIEN';
            case 2: return 'DOSCIENTOS ' + Decenas(decenas);
            case 3: return 'TRESCIENTOS ' + Decenas(decenas);
            case 4: return 'CUATROCIENTOS ' + Decenas(decenas);
            case 5: return 'QUINIENTOS ' + Decenas(decenas);
            case 6: return 'SEISCIENTOS ' + Decenas(decenas);
            case 7: return 'SETECIENTOS ' + Decenas(decenas);
            case 8: return 'OCHOCIENTOS ' + Decenas(decenas);
            case 9: return 'NOVECIENTOS ' + Decenas(decenas);
        }
        return Decenas(decenas);
    }

    function Seccion(num, divisor, strSingular, strPlural) {
        let cientos = Math.floor(num / divisor)
        let resto = num - (cientos * divisor)

        let letras = '';

        if (cientos > 0)
            if (cientos > 1)
                letras = Centenas(cientos) + ' ' + strPlural;
            else
                letras = strSingular;

        if (resto > 0)
            letras += '';

        return letras;
    }

    function Miles(num) {
        let divisor = 1000;
        let cientos = Math.floor(num / divisor)
        let resto = num - (cientos * divisor)

        let strMiles = Seccion(num, divisor, 'UN MIL', 'MIL');
        let strCentenas = Centenas(resto);

        if (strMiles == '')
            return strCentenas;

        return strMiles + ' ' + strCentenas;
    }

    function Millones(num) {
        let divisor = 1000000;
        let cientos = Math.floor(num / divisor)
        let resto = num - (cientos * divisor)

        let strMillones = Seccion(num, divisor, 'UN MILLON DE', 'MILLONES DE');
        let strMiles = Miles(resto);

        if (strMillones == '')
            return strMiles;

        return strMillones + ' ' + strMiles;
    }

    return function NumeroALetras(num, currency) {
        currency = currency || {};
        let data = {
            numero: num,
            enteros: Math.floor(num),
            centavos: (((Math.round(num * 100)) - (Math.floor(num) * 100))),
            letrasCentavos: '',
            letrasMonedaPlural: currency.plural || 'PESOS CHILENOS',
            letrasMonedaSingular: currency.singular || 'PESO CHILENO',
            letrasMonedaCentavoPlural: currency.centPlural || 'CHIQUI PESOS CHILENOS',
            letrasMonedaCentavoSingular: currency.centSingular || 'CHIQUI PESO CHILENO'
        };
        if (data.centavos > 0) {
            data.letrasCentavos = 'CON ' + (function () {
                if (data.centavos == 1)
                    return Millones(data.centavos) + ' ' + data.letrasMonedaCentavoSingular;
                else
                    return Millones(data.centavos) + ' ' + data.letrasMonedaCentavoPlural;
            })();
        };
        if (data.enteros == 0)
            return 'CERO ' + data.letrasMonedaPlural + ' ' + data.letrasCentavos;
        if (data.enteros == 1)
            return Millones(data.enteros) + ' ' + data.letrasMonedaSingular + ' ' + data.letrasCentavos;
        else
            return Millones(data.enteros) + ' ' + data.letrasMonedaPlural + ' ' + data.letrasCentavos;
    };
})();

/**
 * sirve para mandar los TOAS
 */
function notificacion(msg, err) {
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

function multar(event) {
    event.preventDefault();
    
    // Validar formulario usando HTML5 y checks adicionales
    const form = document.getElementById('multasform');
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        notificacion('Por favor, complete todos los campos requeridos correctamente.', 'error');
        return;
    }
    
    let dias = document.getElementById("dias_retraso").value;
    //validacion de dias de retraso que sea 1 o mayor
    if (dias === '' || dias === null || isNaN(parseInt(dias)) || parseInt(dias) < 1) {
        notificacion('Los días de retraso deben ser 1 o mayor. Verifique las fechas.', 'error');
        return;
    }
    
    //banderas
    let Bpersonal = Bmaterial = Bmonto = Btipo_material = Bno_inventario = 0;
    let personal = document.getElementById("tipo_personal").value;
    if (personal === '' || personal === null || personal === undefined) {
        notificacion('Debes seleccionar tipo de personal', 'error');
        return;
    } else {
        Bpersonal = 1;
    }
    
    let material = document.getElementById("etiqueta").value;
    if (material === '' || material === null || material === undefined) {
        notificacion('Debes seleccionar tipo de material', 'error');
        return;
    } else {
        Bmaterial = 1;
    }
    
    let monto = document.getElementById("monto_numero").value;
    let montoNumerico = parseFloat((monto || '').toString().replace(/[$,\s]/g, ''));
    if (monto === '' || monto === '$0.00' || isNaN(montoNumerico) || montoNumerico <= 0) {
        notificacion('El monto debe ser mayor a 0. Asigne una fecha válida.', 'error');
        return;
    } else {
        Bmonto = 1;
    }
    
    let articulo = document.getElementById("articulo1");
    if(!articulo || articulo.value.length == 0){
        notificacion('No has agregado ningún material', 'error');
        return;
    } else {
        Bno_inventario = Btipo_material = 1;
    }
    
    if (Bpersonal && Bmaterial && Bmonto && Btipo_material && Bno_inventario) {
        // Mostrar loading
        const submitBtn = event.currentTarget;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        submitBtn.disabled = true;
        
        notificacion('Validación completa, procesando multa...', 'advertencia');
        
        // Recopilar datos
        let id_usuario = get_Valor('idUsuario');
        let fecha_limite = get_Valor('fecha_lim_dev');
        let fecha_devolucion = get_Valor('fecha_dev');
        let diasrestraso = get_Valor('dias_retraso');
        let tipo_persona = get_Valor('tipo_personal');
        let monto = get_Valor('monto_numero');
        let etiqueta = get_Valor('etiqueta');
        let identificador;
        let nombre;
        let select;
        let programa;
        let s_nombre, s_apellidop, s_apellidom;

        if (tipo_persona == 'alumno') {
            identificador = get_Valor('matricula').toUpperCase();
            nombre = `${get_Valor('app_alumno').toUpperCase()} ${get_Valor('apm_alumno').toUpperCase()} ${get_Valor('name_alumno').toUpperCase()}`;
            programa = get_Valor('alumno_programa');
            select = get_Valor('alumno_division');
            s_nombre = get_Valor('name_alumno').toUpperCase();
            s_apellidop = get_Valor('app_alumno').toUpperCase();
            s_apellidom = get_Valor('apm_alumno').toUpperCase();
        } else if (tipo_persona == 'profesor') {
            identificador = get_Valor('id_maestro');
            nombre = `${get_Valor('ape_pat_maestro').toUpperCase()} ${get_Valor('ape_mat_maestro').toUpperCase()} ${get_Valor('name_maestro').toUpperCase()}`;
            programa = '';
            select = get_Valor('docente_division');
            s_nombre = get_Valor('name_maestro').toUpperCase();
            s_apellidop = get_Valor('ape_pat_maestro').toUpperCase();
            s_apellidom = get_Valor('ape_mat_maestro').toUpperCase();
        } else if(tipo_persona == 'administrativo'){
            identificador = get_Valor('id_administrativo');
            nombre = `${get_Valor('ape_pat_adminis').toUpperCase()} ${get_Valor('ape_mat_adminis').toUpperCase()} ${get_Valor('name_administrativo').toUpperCase()}`;
            programa = '';
            select = get_Valor('admini_area');
            s_nombre = get_Valor('name_administrativo').toUpperCase();
            s_apellidop = get_Valor('ape_pat_adminis').toUpperCase();
            s_apellidom = get_Valor('ape_mat_adminis').toUpperCase();
        }
        
        let material1='null';
        let material2='null';
        if(document.getElementById('articulo1')){
            material1=get_Valor('articulo1');
        }
        if(document.getElementById('articulo2')){
            material2=get_Valor('articulo2');  
        }   
            let montoText=get_Valor('monto_texto');  
            let diasAtrasados=get_Valor('dias_retraso');       
            if (monto != "$0.00") {
                $.ajax({
                    url: 'multas/multar',
                    data: {
                        id_usuario: id_usuario,
                        fecha_devolucion: fecha_devolucion,
                        fecha_limite: fecha_limite,
                        etiqueta: etiqueta,
                        tipo_persona: tipo_persona,
                        identidicador: identificador,
                        monto: (monto || '').toString().replace(/[$,\s]/g, ''),
                        montoText: montoText,
                        diasAtrasados: diasAtrasados,
                        material1: material1,
                        material2: material2,
                        select: select,
                        s_nombre: s_nombre,
                        s_apellidom: s_apellidom,
                        s_apellidop: s_apellidop,
                        programa: programa
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function (data) {
                        console.log('Respuesta del servidor:', data);
                        if (data.error) {
                            notificacion(data.error, 'error');
                            // Restaurar botón
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        } else {
                            notificacion('Multa registrada correctamente', 'success');
                            // Abrir PDF en nueva ventana
                            if (data.datos && data.datos.ruta) {
                                window.open(data.datos.ruta, '_blank');
                            }
                            // Recargar página después de un breve delay
                            setTimeout(function() {
                                window.location.reload();
                            }, 1000);
                        }
                    },
                    error: function (err) {
                        console.error('Error en la petición:', err);
                        notificacion('Error al guardar la multa. Por favor intente nuevamente.', 'error');
                        // Restaurar botón
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                });
            } else {
                notificacion('Monto a pagar no puede ser de $0.00', 'error');
            }
        }
    }
}

function get_Valor(id){
    var element = document.getElementById(id);
    if (element) {
        return element.value;
    }
    return '';
}

function cancelar(event){
    event.preventDefault();
    document.getElementById("multasform").reset();
    setTimeout('document.location.reload()', 1000);
}

// Funciones adicionales para materiales
function addArticulo() {
    let Btipo_material = Bno_inventario = 0;
    let no_inventario = get_Valor('no_inventario');
    (no_inventario == 'Seleccionar' || no_inventario == '') ? notificacion('Selecciona un No. Inventario', 'error') : Bno_inventario = 1;
    
    let tipo_material = get_Valor('tipo_material');
    (tipo_material == 'Seleccionar' || tipo_material == '') ? notificacion('Debes seleccionar tipo de material', 'error') : Btipo_material = 1;

    if (Btipo_material && Bno_inventario) {
        let titulo = get_Valor('titulo');
        let autor = get_Valor('autor');
        let editorial = get_Valor('editorial');
        let isbn = get_Valor('isbn');
        let edicion = get_Valor('edicion');

        var Elemento = document.getElementById("lista");
        let articuloStr = `${no_inventario}~${tipo_material}~${titulo}~${autor}~${editorial}~${edicion}~${isbn}`;

        if (document.getElementById('material2')) {
            notificacion('No puedes agregar mas de 2 materiales', 'advertencia');
        } else {
            if (document.getElementById('material1')) {
                Elemento.innerHTML += item_forman(2, no_inventario, tipo_material, titulo, autor, editorial, edicion, isbn);
                document.getElementById('articulo2').value = articuloStr;
            } else {
                Elemento.innerHTML = item_forman(1, no_inventario, tipo_material, titulo, autor, editorial, edicion, isbn);
                document.getElementById('articulo1').value = articuloStr;
            }
            notificacion('Material agregado', 'success');
        }
        clear_inputs();
        try { $('#exampleModalCenter').modal('hide'); } catch (e) {}
    }
}

function clear_inputs() {
    document.getElementById('no_inventario').value = "Seleccionar";
    document.getElementById('tipo_material').value = "Seleccionar";
    document.getElementById('titulo').value = "";
    document.getElementById('autor').value = "";
    document.getElementById('editorial').value = "";
    document.getElementById('isbn').value = "";
    document.getElementById('edicion').value = "";
}

function item_forman(numero,no_inventario,tipo_material, titulo, autor, editorial, edicion, isbn) {
    var nameTipe;
    return `<li id="material${numero}" class="list-group-item d-flex justify-content-between align-items-center">
        <div>
            <h6 class="mb-1">
                <i class="fas fa-book"></i> ${titulo}
            </h6>
            <p class="mb-1">
                <small class="text-muted">Autor: ${autor}</small>
            </p>
            <p class="mb-1">
                <small class="text-muted">ISBN: ${isbn}</small>
            </p>
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-danger" onclick="eliminarMaterial(${numero})">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </li>`;
}

function eliminarMaterial(numero) {
    if (confirm('¿Está seguro de eliminar este material?')) {
        let li = document.getElementById(`material${numero}`);
        if (li) li.parentNode.removeChild(li);
        let input = document.getElementById(`articulo${numero}`);
        if (input) input.value = '';
        notificacion('Material eliminado', 'success');
    }
}

// Funciones de depuración
function probarCalculo() {
    console.log('=== PRUEBA DE CÁLCULO ===');
    document.getElementById("fecha_lim_dev").value = "2026-02-05";
    document.getElementById("tipo_personal").value = "alumno";
    diff_fechas();
}

function limpiarCampos() {
    document.getElementById("dias_retraso").value = "";
    document.getElementById("monto_numero").value = "$0.00";
    document.getElementById("monto_texto").value = "";
    document.getElementById("tipo_personal").value = "";
    document.getElementById("fecha_lim_dev").value = "";
    
    if(document.getElementById('alumno')){
        document.getElementById('alumno').className = "d-none";
    }
    if(document.getElementById('maestro')){
        document.getElementById('maestro').className = "d-none";
    }
    if(document.getElementById('administrativo')){
        document.getElementById('administrativo').className = "d-none";
    }
    
    console.log('Campos limpiados');
}

function verificarEstado() {
    console.log('=== ESTADO ACTUAL ===');
    console.log('Fecha límite:', document.getElementById("fecha_lim_dev").value);
    console.log('Fecha devolución:', document.getElementById("fecha_dev").value);
    console.log('Días de retraso:', document.getElementById("dias_retraso").value);
    console.log('Tipo personal:', document.getElementById("tipo_personal").value);
    console.log('Monto número:', document.getElementById("monto_numero").value);
    console.log('Monto texto:', document.getElementById("monto_texto").value);
}

// Hacer funciones disponibles globalmente
window.probarCalculo = probarCalculo;
window.limpiarCampos = limpiarCampos;
window.verificarEstado = verificarEstado;
