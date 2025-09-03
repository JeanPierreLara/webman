var tabla;
var tablaInscripciones;
var tablaMatriculas;
var tablaVisitas;

//Función que se ejecuta al inicio
function init() {

    listar();
    listarInscripcion();
    listarMatricula();
    listarVisitas();

}


///////////////////////// INSCRIPCION ////////////////////////////

function rechazarInscripcion(idinscripcion) {
    $.post("../REST/controller/admin.php?op=estadoInscripcion", { "idinscripcion": idinscripcion, "estado": "rechazado" },
        function(data) {
            alert(data);
            tablaInscripciones.ajax.reload();
        });

}




function admitirInscripcion(idinscripcion) {
    //e.preventDefault(); //No se activará la acción predeterminada del evento
    $.post("../REST/controller/admin.php?op=estadoInscripcion", { "idinscripcion": idinscripcion, "estado": "aceptado" },
        function(data) {
            alert(data);
            tablaInscripciones.ajax.reload();
        });


}




////////////////////////// matricula  ////////////////////////////////


function rechazarMatricula(idmatricula) {
    $.post("../REST/controller/admin.php?op=estadoMatricula", { "idmatricula": idmatricula, "estado": "rechazado" },
        function(data) {
            alert(data);
            tablaMatriculas.ajax.reload();
        });

}


function admitirMatricula(idmatricula) {
    //e.preventDefault(); //No se activará la acción predeterminada del evento
    $.post("../REST/controller/admin.php?op=estadoMatricula", { "idmatricula": idmatricula, "estado": "aceptado" },
        function(data) {
            alert(data);
            tablaMatriculas.ajax.reload();
        });


}



//Función Listar
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../REST/controller/admin.php?op=listarAlumnos',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5, //Paginación
        "order": [
                [0, "desc"]
            ] //Ordenar (columna,orden)
    }).DataTable();
}




function listarInscripcion() {
    tablaInscripciones = $('#tbllistadoInscripciones').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../REST/controller/admin.php?op=listarInscripciones',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5, //Paginación
        "order": [
                [0, "desc"]
            ] //Ordenar (columna,orden)
    }).DataTable();
}


function listarMatricula() {
    tablaMatriculas = $('#listadoMatriculados').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../REST/controller/admin.php?op=listarMatriculas',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5, //Paginación
        "order": [
                [0, "desc"]
            ] //Ordenar (columna,orden)
    }).DataTable();
}



function listarVisitas() {
    tablaVisitas = $('#tblistadoVisitas').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../API-REST/controller/visitas.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5, //Paginación
        "order": [
                [0, "desc"]
            ] //Ordenar (columna,orden)
    }).DataTable();
}





function mostrar(documento) {
    $.get('../files/' + documento + '.pdf')
        .done(function() {
            var documentopdf = '../files/' + documento + '.pdf';
            window.open(documentopdf);
        }).fail(function() {
            alert('el documento no existe, o el formato es erroneo');
        })
}

function mostrarImagen(img) {
    $.get('../files/' + img + '.jpg')
        .done(function() {
            var imagen = '../files/' + img + '.jpg';
            window.open(imagen);
        }).fail(function() {
            $.get('../files/' + img + '.png')
                .done(function() {
                    var imagen = '../files/' + img + '.png';
                    window.open(imagen);
                }).fail(function() {
                    $.get('../files/' + img + '.jpge')
                        .done(function() {
                            var imagen = '../files/' + img + '.jpge';
                            window.open(imagen);
                        }).fail(function() {
                            alert('la imagen no existe, o el formato es erroneo');
                        })
                })
        })





}






init();