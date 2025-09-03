var dni = $('#key_user').val(); // leemos el dni ubicado en el header

function init() {

    $(document).ready(function() {
        datos_header();
    });

}

function datos_header() {

    $.post('../REST/controller/investigador.php?op=listar_datos', { 'dni': dni },
        function(data) {
            data = JSON.parse(data);
            console.log(data);
            document.getElementById('nombre_header').innerHTML = String(data.nombres);
            document.getElementById('nombre_completo_aside').innerHTML = String(data.nombres) + ' ' + String(data.apellidos);
            document.getElementById('nombre_completo').innerHTML = String(data.nombres) + ' ' + String(data.apellidos);
            document.getElementById("imagen_header1").src = "../files/img/" + data.fotografia + '.' + data.ext;
            document.getElementById("imagen_header2").src = "../files/img/" + data.fotografia + '.' + data.ext;
            document.getElementById("imagen_aside").src = "../files/img/" + data.fotografia + '.' + data.ext;


        });
}

init();