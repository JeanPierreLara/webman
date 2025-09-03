//Función que se ejecuta al inicio
function init() {
    $(document).ready(function() {

        $('#aplicar_busqueda').click(function() {
            aplicar_fecha();
        });

        // cambiamos el valor de origen 
        var origen = $('#val_origen').val();
        $("#origen").val(origen);
    });

    inicio();
}





function inicio() { //funcion iniciara todas las demas funciones al abrir pagina


    porcentaje_interesados();

}


function aplicar_fecha() {
    fecha_ini = $('#fecha_ini').val();
    fecha_fin = $('#fecha_fin').val();
    hora_ini = $('#hora_ini').val();
    hora_fin = $('#hora_fin').val();
    origen = $('#origen').val();
    location.href = "escritorio.php" + "?" + "date_ini=" + fecha_ini + '&date_fin=' + fecha_fin + '&origen=' + origen + '&hora_ini=' + hora_ini + '&hora_fin=' + hora_fin;

}




function porcentaje_interesados() {
    fecha_ini = $('#fecha_ini').val();
    fecha_fin = $('#fecha_fin').val();
    $.post("../ajax/escritorio.php?op=porcentaje_interesados", { "fecha_ini": fecha_ini, "fecha_fin": fecha_fin },
        function(data) {
            data = JSON.parse(data)
            console.log(data.interesados);
            document.getElementById('procentaje_interes').innerHTML = (data.interesados) + '%';
        })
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
            url: '../ajax/admin.php?op=listarAlumnos',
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