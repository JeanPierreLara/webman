var tabla;
var datos;
var band = false;

//Función que se ejecuta al inicio
function init() {

    mostrarform(false);

    listar();

    $('#formularioregistros').on('submit', function(e) {
        $.when(guardar(e)).then(
            function() {
                mostrarform(false);
                tabla.ajax.reload();
                document.getElementById('json').innerHTML = '';
                $('#archivoexcel').val('');

                alert('Los datos fueron cargados al servidor');
            }
        );

    });


}

function guardar(e) {

    e.preventDefault(); // para que no se active el eventro predeterminado



    if (datos['leads'] == undefined) {
        alert('La hoja de calculo debe tener el nombre "leads"');
        band = false;
    } else {
        for (var pair of datos['leads']) { // recorremos el form para verificar que contenga los datos necesarios
            if (pair.length == 0) {
                continue;
            } else {
                var fecha = String(pair[0]);
                fecha = fecha.substring(0, 10);
                fecha = formato(fecha);
                var email = pair[1];
                var nombres = pair[2];
                var telefono = pair[3];
                var observacion = 'Requerimiento de Información desde formulario de facebook.';

                console.log(fecha + ' - ' + email + ' - ' + nombres + ' - ' + telefono + ' - ' + observacion);

                $.post('../API-REST/controller/contacto.php?op=registrar_leads', {
                    'nombres': nombres,
                    'correo': email,
                    'telefono': telefono,
                    'observacion': observacion,
                    'fecha': fecha

                }, function(data) {
                    if (data == 'true') {
                        band = true;

                    }

                });



            }
        }



    }


}

//Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoContactos").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listadoContactos").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
    $('#codigo').prop('disabled', false);
    $("#codigo").val("");
    $("#idusuario").val("")
    $("#tipousuario").val("");
    $("#nombres").val("");
    $("#apellidos").val("");
    $("#correo").val("");
    $("#telefono").val("");
    $("#pass").val("");
}

function cancelarform() {
    mostrarform(false);
    limpiar();
}


function formato(texto) {
    fecha = texto;
    fecha = fecha.split('/');

    fecha = fecha[2] + '-' + fecha[1] + '-' + fecha[0];


    return fecha;
}

//Función Listar contactos
function listar() {
    tabla = $('#tblistadoContactos').dataTable({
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
            url: '../API-REST/controller/contacto.php?op=listar',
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



//xslx


var X = XLSX;
var XW = {
    msg: 'xlsx',
    worker: '../bower_components/excel_to_json/xlsxworker.js'
};

var webworkers;

var ejecutar_webworkers = (function() {
    var OUT = document.getElementById('json');

    var crear_json = (function() {
        var fmt = document.getElementsByName("JSON");
        return function() {
            for (var i = 0; i < fmt.length; ++i)
                if (fmt[i].checked || fmt.length === 1) return fmt[i].value;
        };
    })();

    var to_json = function to_json(workbook) {
        var result = {};
        workbook.SheetNames.forEach(function(sheetName) {
            var roa = X.utils.sheet_to_json(workbook.Sheets[sheetName], { header: 1 });
            if (roa.length) result[sheetName] = roa;
        });
        return JSON.stringify(result, 2, 2);
    };

    return function ejecutar_webworkers(wb) {
        webworkers = wb;
        var output = "";
        switch (crear_json()) {
            default: output = to_json(wb);
        }
        if (OUT.innerText === undefined) OUT.textContent = output;
        else OUT.innerText = output;
        if (typeof console !== 'undefined') console.log("output", new Date());
        datos = JSON.parse(output);
    };
})();


var do_file = (function() {
    var rABS = typeof FileReader !== "undefined" && (FileReader.prototype || {}).readAsBinaryString;
    var domrabs = document.getElementsByName("userabs")[0];

    var use_worker = typeof Worker !== 'undefined';
    var domwork = document.getElementsByName("useworker")[0];

    var xw = function xw(data, cb) {
        var worker = new Worker(XW.worker);
        worker.onmessage = function(e) {
            switch (e.data.t) {
                case 'ready':
                    break;
                case 'e':
                    console.error(e.data.d);
                    break;
                case XW.msg:
                    cb(JSON.parse(e.data.d));
                    break;
            }
        };
        worker.postMessage({ d: data, b: rABS ? 'binary' : 'array' });
    };

    return function do_file(files) {

        var f = files[0];
        var reader = new FileReader();
        reader.onload = function(e) {
            if (typeof console !== 'undefined') console.log("onload", new Date(), rABS, use_worker);
            var data = e.target.result;
            if (!rABS) data = new Uint8Array(data);
            if (use_worker) xw(data, ejecutar_webworkers);
            else ejecutar_webworkers(X.read(data, { type: rABS ? 'binary' : 'array' }));
        };
        if (rABS) reader.readAsBinaryString(f);
        else reader.readAsArrayBuffer(f);
    };
})();

(function() {
    var cargararchivo = document.getElementById('archivoexcel');
    if (!cargararchivo.addEventListener) return;

    function handleFile(e) { do_file(e.target.files); }
    cargararchivo.addEventListener('change', handleFile, false);
})();