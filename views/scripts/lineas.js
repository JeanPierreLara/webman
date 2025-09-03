// variable para asignar a datatable
var tabla;

function init() {
    mostrarform(false);
    listar();

    setMarcas();

    $('#formulario').on('submit', function(e) {
        guardar(e);

    })

}

//Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listado_lineas").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_lineas").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
    $("#nombre").val("");
    $('#idlinea').val("");
    $('#idmarca').val("");
    $('#nombre').val("");
    $('#observacion').val("");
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
        url: "../API-REST/controller/linea.php?op=registrar",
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
    $.post('../API-REST/controller/linea.php?op=buscar', { 'idlinea': codigo }, function(data) {
        data = JSON.parse(data);
        console.log(data);
        $('#idlinea').val(data.idlinea);
        $('#idmarca').val(data.idmarca);
        $('#nombre').val(data.nombre);
        $('#observacion').val(data.observacion);
      
    });

}

function eliminar(codigo,nombre) {
    if (confirm('¿Desea eliminar la linea ' + nombre + ' ?')) {
        $.post('../API-REST/controller/linea.php?op=eliminar', { 'idlinea': codigo }, function(data) {
            if (data == 'true') {
                alert('Se elimino la linea.');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }
}



//Función Listar
function listar() {
    tabla = $('#tbllistado_lineas').dataTable({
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
            url: '../API-REST/controller/linea.php?op=listar',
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

function setMarcas() {
    $.post('../API-REST/controller/linea.php?op=listarMarcas', {},
        function(data) {
            data = JSON.parse(data);
            console.log(data[0][1]);
            for (var i = 0; i < data.length; i++) {
                $("#idmarca").append(new Option(data[i][1], String(data[i][0])));
            }
        });
}


init();