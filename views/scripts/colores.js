// variable para asignar a datatable
var tabla;

function init() {
    mostrarform(false);
    listar();

    $('#formulario').on('submit', function(e) {
        guardar(e);

    })

}

//Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listado_colores").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_colores").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
        $('#idcolor').val("");
        $('#codigo').val("");
        $('#nombre').val("");
        $('#hexadecimal').val("");
}

function cancelarform() {
    mostrarform(false);
    limpiar();
}


function guardar(e) {

    e.preventDefault(); // para que no se active el eventro predeterminado

    var formData = new FormData($("#formulario")[0]);

    for (var pair of formData.entries()) { // recorremos el form para verificar que contenga los datos necesarios
        console.log(pair[0] + ', ' + pair[1]);
    }
    $.ajax({
        url: "../API-REST/controller/color.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data == 'true') {
                alert('Se guardaron los datos');
                mostrarform(false);
                tabla.ajax.reload();
            
            }


        }
    });
}

function buscar(codigo) {
    mostrarform(true);
    $.post('../API-REST/controller/color.php?op=buscar', { 'idcolor': codigo }, function(data) {
        data = JSON.parse(data);
        console.log(data);
        $('#idcolor').val(data.idcolor);
        $('#codigo').val(data.codigo);
        $('#nombre').val(data.nombre);
        $('#hexadecimal').val(data.hexadecimal);
      
    });

}

function eliminar(codigo,nombre) {
    if (confirm('¿Desea eliminar el color ' + nombre + ' ?')) {
        $.post('../API-REST/controller/color.php?op=eliminar', { 'idcolor': codigo }, function(data) {
            if (data == 'true') {
                alert('Se elimino el color.');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }
}



//Función Listar
function listar() {
    tabla = $('#tbllistado_colores').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [ // botones de exportacion de datos de la tabla
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../API-REST/controller/color.php?op=listar',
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


init();