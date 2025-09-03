// variable para asignar a datatable
var tabla;

function init() {
    mostrarform(false);
    listar();

    $('#formulario').on('submit', function(e) {
        guardar(e);

    });

    $('#imagen').change(function(e){
        addImage(e); 
    });

    $("#tipo").change(function(){
        if($("#tipo").val() == "2"){
            $("#containerEventDate").show();
            $("#containerEventDate #date").prop("required", true); 
        }else{
            $("#containerEventDate").hide();
            $("#containerEventDate #date").prop("required", false); 
        }
    })

}

//Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listado_noticias").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_noticias").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
    $("#idnoticia").val("");
    $("#titulo").val("");
    $("#tipo").val("")
    $("#resumen").val("");
    $("#contenido").val("");
    $("#date").val("");
    $("#headImageUrl").val("");
}

function cancelarform() {
    mostrarform(false);
    limpiar();
}


function guardar(e) {

    e.preventDefault(); // para que no se active el eventro predeterminado

    var desc = CKEDITOR.instances['contenido'].getData();
    console.log("EDITOR",desc);

    var formData = new FormData($("#formulario")[0]);
    formData.append("contenido",desc)

    for (var pair of formData.entries()) { // recorremos el form para verificar que contenga los datos necesarios
        console.log(pair[0] + ', ' + pair[1]);
    }
    $.ajax({
        url: "../API-REST/controller/noticia.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            console.log(data);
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
    $.post('../API-REST/controller/noticia.php?op=search', { 'idnoticia': codigo }, function(data) {
        console.log("SEARCH", data);
        data = JSON.parse(data);
        $("#idnoticia").val(data.newId);
        $("#titulo").val(data.title.replace(/&quot;/g,'"'));
        $("#tipo").val(data.categoryId);
        $("#headImageUrl").val(data.headImageUrl);
        $("#date").val(data.dateOfEvent);
        $("#resumen").val(data.abstract.replace(/&quot;/g,'"'));
        //$("#contenido").val(data.body);
        CKEDITOR.instances['contenido'].setData(data.body);


    });

}

function eliminar(codigo,img_anterior) {
    if (confirm('¿Desea eliminar la noticia?')) {
        $.post('../API-REST/controller/noticia.php?op=eliminar', { 'idnoticia': codigo,'img_ant':img_anterior }, function(data) {
           console.log(data);
            if (data == 'true') {
                alert('Se elimino la noticia/evento');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }


}



//Función Listar
function listar() {
    tabla = $('#tbllistado_noticias').dataTable({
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
            url: '../API-REST/controller/noticia.php?op=listar',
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