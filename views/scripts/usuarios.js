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
        $("#listado_usuarios").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_usuarios").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
    $('#codigo').prop('disabled', false);
    $("#codigo").val("");
    $("#idusuario").val("");
    $("#nombres").val("");
    $("#apellidos").val("");
    $("#correo").val("");
    $("#pass").val("");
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
        url: "../API-REST/controller/usuario.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            console.log("RESPONSE",data);
            if (data == 'true') {
                alert('Se guardaron los datos');
                mostrarform(false);
                tabla.ajax.reload();
            }

        }
    });
}

function buscar(codigo) {
    console.log("USERID",codigo);
    mostrarform(true);
    $.post('../API-REST/controller/usuario.php?op=buscar', { 'idusuario': codigo }, function(data) {
        data = JSON.parse(data);
        console.log("RESPONSE",data);
        $('#codigo').val(data.userLogin);
        $('#idusuario').val(data.userId);
        $('#nombres').val(data.firstName);
        $('#apellidos').val(data.lastName);
        $('#correo').val(data.email);
        $('#pass').val(data.password);
    });

}

function eliminar(codigo) {
    if (confirm('¿Desea eliminar el usuario de codigo: ' + codigo + ' ?')) {
        $.post('../API-REST/controller/usuario.php?op=eliminar', { 'idusuario': codigo }, function(data) {
            if (data == 'true') {
                alert('Se elimino el usuario');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }


}



//Función Listar
function listar() {
    tabla = $('#tbllistado_usuarios').dataTable({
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
            url: '../API-REST/controller/usuario.php?op=listar',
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