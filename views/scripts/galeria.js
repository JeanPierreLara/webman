var lista;

//Función que se ejecuta al inicio
function init() {

    listar();
    mostrarform(false);
    $('#formulario').on('submit', function(e) {
        guardar(e);

    })
}

function mostrarform(flag){
    limpiar();
    if (flag) {
        $("#galleryImagesList").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#galleryImagesList").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

function limpiar(){
    $("#fileName").val("");
    $("#file").val("");
}


function guardar(e) {

    e.preventDefault(); // para que no se active el eventro predeterminado

    var formData = new FormData($("#formulario")[0]);

    for (var pair of formData.entries()) { // recorremos el form para verificar que contenga los datos necesarios
        console.log(pair[0] + ', ' + pair[1]);
    }
    $.ajax({
        url: "../API-REST/controller/galeria.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            console.log("RESPONSE",data);
            if (data == 'true') {
                alert('Se guardaron los datos');
                mostrarform(false);
                listar();
            }
        }
    });
}


function listar(){
    $("#galleryContainer").empty();
    $.ajax({
        url : "../API-REST/controller/galeria.php?op=listar",
        type : "GET",
        contentType : false,
        processData : false,
        success: function(data) {
            data = JSON.parse(data);
            console.log(data);
            data.forEach(element => {
                $("#galleryContainer").append(`
                    <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4">
                        <div class="imageView" style="background-image: url(${element[3]});background-size:cover;">
                            <div class="optionImageView">
                                <button onclick="viewFile('${element[1]}')" title="Ver" class="btn btn-success"><i class="fas fa-eye"></i></button>
                                <button onclick="deleteImage('${element[0]}','${element[1]}')" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                        ${element[1]}
                    </div>
                `)
            });
            
        }

    })
}


function viewFile(name){
    window.open("../assets/galeria/"+name);

}

function deleteImage(id, name){
    $.post("../API-REST/controller/galeria.php?op=eliminar",{"fileNameExtension" : name, "galleryId" : id}
    ,function(data){
        console.log(data);
        if (data == 'true') {
            alert('Se elimino el imagen');
            mostrarform(false);
            listar();
        }
    })
}

init();