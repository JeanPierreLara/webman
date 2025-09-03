$(document).ready(function() {

    $('#formulario').on('submit', function(e) {
        login(e);

    });
});

function login(e) {
    e.preventDefault(); // para que no se active el eventro predeterminado

    var formData = new FormData($("#formulario")[0]);

    for (var pair of formData.entries()) { // recorremos el form para verificar que contenga los datos necesarios
        console.log(pair[0] + ', ' + pair[1]);
    }
    $.ajax({
        url: "API-REST/controller/usuario.php?op=login",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            console.log("RESPONSE",data);
            if (data === 'false') {
                alert('Los datos son incorrectos.');
            } else {
                location.href = data;
            }


        }
    });
};