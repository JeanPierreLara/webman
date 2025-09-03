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
        $("#listado_marcas").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_marcas").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
    $("#nombre").val("");
    $("#observacion").val("");
    $("#idmarca").val("")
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
        url: "../API-REST/controller/marca.php?op=registrar",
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
    $.post('../API-REST/controller/marca.php?op=buscar', { 'idmarca': codigo }, function(data) {
        data = JSON.parse(data);
        console.log(data);
        $('#idmarca').val(data.idmarca);
        $('#nombre').val(data.nombre);
        $('#observacion').val(data.observacion);
      
    });

}

function eliminar(codigo,nombre) {
    if (confirm('¿Desea eliminar la marca ' + nombre + ' ?')) {
        $.post('../API-REST/controller/marca.php?op=eliminar', { 'idmarca': codigo }, function(data) {
            if (data == 'true') {
                alert('Se elimino la marca.');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }
}



//Función Listar
function listar() {
    tabla = $('#tbllistado_marcas').dataTable({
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
            url: '../API-REST/controller/marca.php?op=listar',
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