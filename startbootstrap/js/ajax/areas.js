// /** Funcion que lanza las notificaciones tipo toastr **/
// function notificacion(msg, err) {
//     toastr.options.progressBar = true;
//     toastr.options.closeMethod = 'slideUp';
//     toastr.options.closeDuration = 300;
//     toastr.options.closeEasing = 'swing';
//     if (err == "success") {
//         toastr.success(msg, 'Correcto')
//     } else if (err == "error") {
//         toastr.error(msg, 'Error')
//     } else if (err == "advertencia") {
//         toastr.warning(msg, 'Advertencia')
//     }
// }
// /** Fin de la funcion notificacion() **/


/** ======= Funcion que obtiene las areas o divisiones dependiendo del personal ====== **/
function get_areas(){
    let tipo_personal = document.getElementById('tipo_personal').value;
    if(tipo_personal == "alumno"){
        if(document.getElementById('docente') || document.getElementById('sadministrativo') || document.getElementById('alumnos')){
            
            document.getElementById('alumnos').className = "animated bounceInRight";
            document.getElementById('docente').className = "d-none";
            document.getElementById('sadministrativo').className = "d-none";
        }
    }else if(tipo_personal == "profesor"){
        if(document.getElementById('docente') || document.getElementById('sadministrativo') || document.getElementById('alumnos')){
            
            document.getElementById('docente').className = "animated bounceInRight";
            document.getElementById('alumnos').className = "d-none";
            document.getElementById('sadministrativo').className = "d-none";
        }
    }else if(tipo_personal == "administrativo"){
        if(document.getElementById('docente') || document.getElementById('sadministrativo') || document.getElementById('alumnos')){
            
            document.getElementById('sadministrativo').className = "animated bounceInRight";
            document.getElementById('alumnos').className = "d-none";
            document.getElementById('docente').className = "d-none";
        }
    }
}
/** ========================= Fin de la funcion get_area() ======================== **/



// /** Funcion que genera el reporte por area **/
// function reporte_area(){
//     var tipo_personal = document.getElementById('tipo_personal').value;
//     var identificador;

//     var bandera = false, bandera2 = false;
//     if(tipo_personal == "-- Seleccionar --"){
//         bandera2 = false;
//         notificacion('Selecciona un tipo de personal', 'error');
//     }else{
//         bandera2 = true;
//         if(tipo_personal == "alumno"){
//             identificador = get_Valor('id_division');
//             (identificador == "-- Seleccionar --") ? notificacion('Selecciona una division para continuar', 'error') : bandera = true;
//         }else if(tipo_personal == "profesor"){
//             identificador = get_Valor('id_area');
//             (identificador == "-- Seleccionar --") ? notificacion('Selecciona un &aacute;rea para continuar', 'error') : bandera = true;
//         }
//     }

//     if(bandera && bandera2){
//         notificacion('Datos validados', 'success');
//         peticion(identificador);

//     }else{
//         notificacion('A&uacute;n faltan datos por seleccionar', 'error');
//     }

// }
// /** Fin de la funcion reporte_area() **/


// /**Funcion para agregar contenido a html a traves del DOM**/
// function html(data){
//     var app = document.getElementById('app');
//     data.forEach(e => {
//         app.innerHTML += 
//         `<ul>
//             <li>${e.nombre_multado}</li>
//         </ul>`;
//     });
// }
// /**Fin funcion html(data)**/

// /** Funcion que realiza la peticion(identificador) a traves de Ajax **/
// function peticion(identificador){
//     $.ajax({
//         url: 'areas/get_area_data',
//         data: { identificador },
//         type: 'POST',
//         dataType: 'json',
//         success: function(data){
//             html(data);
//         },
//         error: function(error){
//             console.log(error)
//         }
//     });
// }

// /** Fin funcion peticion **/

// /** Funcion DOM para obtener el valor del select **/
// function get_Valor(id){
//     valor=document.getElementById(id).value;
//     return valor;
// }
// /** Fin funcion get_Valor(id) **/
