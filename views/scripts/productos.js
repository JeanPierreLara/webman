// variable para asignar a datatable
var tabla;

function init() {
    mostrarform(false);
    listar();

    setLineasMarcas();
    setCateogorias();
    setColores();

    $('#pantalla_espera').hide();

    $('#formulario').on('submit', function(e) {
        guardar(e);

    });


    $('#img').change(function(e){

        addImage(e); 
    });

}


function addImage(e){
    var file = e.target.files[0],
    imageType = /image.*/;
  
    if (!file.type.match(imageType))
     return;

    var reader = new FileReader();
    reader.onload = fileOnload;
    reader.readAsDataURL(file);
   }

   function fileOnload(e) {
    var result=e.target.result;
    $('#foto_a_mostrar').attr("src",result);
   }

//Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listado_productos").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listado_productos").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//Función limpiar
function limpiar() {
        $('#idproducto').val("");
        $('#codigo').val("");
        $('#idlinea').val("");
        $('#idtipo_producto').val("");
        $('#nombre').val("");
        $('#descripcion').val("");
        $('#foto_a_mostrar').prop('src','../dist/img/avatar5.png');
        $('#img_ant').val("");
        $('#img').val("");
        $('#precio').val("");
        $('#color').val("");
        $('#sexo').val("");
        $('#detalles').val("");
}

function cancelarform() {
    mostrarform(false);
    limpiar();
}


function guardar(e) {
    $('#pantalla_espera').show();
    $('html, body').animate({scrollTop:0}, 'slow');

    e.preventDefault(); // para que no se active el eventro predeterminado

    var xxs,xs,s,m,l,xl;

    if($('#xxs').is(':checked')) {
        xxs='si';
    }
    else{
        xxs='no';
    }

    if($('#xs').is(':checked')) {
        xs='si';
    }
    else{
        xs='no';
    }

    if($('#s').is(':checked')) {
        s='si';
    }
    else{
        s='no';
    }

    if($('#m').is(':checked')) {
        m='si';
    }
    else{
        m='no';
    }

    if($('#l').is(':checked')) {
        l='si';
    }
    else{
        l='no';
    }

    if($('#xl').is(':checked')) {
        xl='si';
    }
    else{
        xl='no';
    }

    var formData = new FormData($("#formulario")[0]);

    for (var pair of formData.entries()) { // recorremos el form para verificar que contenga los datos necesarios
        console.log(pair[0] + ', ' + pair[1]);
    }

    formData.append('xxs',xxs);
    formData.append('xs',xs);
    formData.append('s',s);
    formData.append('m',m);
    formData.append('l',l);
    formData.append('xl',xl);

    $.ajax({
        url: "../API-REST/controller/producto.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data == 'true') {
                $('#pantalla_espera').hide();
                alert('Se guardaron los datos');
                mostrarform(false);
                tabla.ajax.reload();
            
            }


        }
    });

}

function buscar(codigo) {
    alert('Si desea editar, debe volver a cargar la imagen del producto');
    mostrarform(true);
    $.post('../API-REST/controller/producto.php?op=buscar', { 'idproducto': codigo }, function(data) {
        data = JSON.parse(data);
        console.log(data);
        $('#idproducto').val(data.idproducto);
        $('#codigo').val(data.codigo);
        $('#idlinea').val(data.idlinea);
        $('#idtipo_producto').val(data.idtipo_producto);
        $('#nombre').val(data.nombre);
        $('#descripcion').val(data.descripcion);
        $('#foto_a_mostrar').prop('src','../assets/galeria/'+data.img);
        $('#img_ant').val(data.img);
        $('#precio').val(data.precio);
        $('#color').val(data.idcolor);

        if(data.xxs=='si'){
            $("#xxs").prop("checked", true);  
        }
        if(data.xs=='si'){
            $("#xs").prop("checked", true);  
        }
        if(data.s=='si'){
            $("#s").prop("checked", true);  
        }
        if(data.m=='si'){
            $("#m").prop("checked", true);  
        }
        if(data.l=='si'){
            $("#l").prop("checked", true);  
        }
        if(data.xl=='si'){
            $("#xl").prop("checked", true);  
        }
        $('#sexo').val(data.sexo);
        $('#detalles').val(data.detalles);
    });

}



function activar(codigo) {
    $.post('../API-REST/controller/producto.php?op=activar', { 'idproducto': codigo }, function(data) {
        if (data == 'true') {
            tabla.ajax.reload();
        
        }
         
    });

}


function desactivar(codigo) {
    $.post('../API-REST/controller/producto.php?op=desactivar', { 'idproducto': codigo }, function(data) {
        if (data == 'true') {
            tabla.ajax.reload();
        }
         
    });

}

function eliminar(codigo,nombre,img) {
    if (confirm('¿Desea eliminar el producto ' + nombre + ' ?')) {
        $.post('../API-REST/controller/producto.php?op=eliminar', { 'idproducto': codigo, 'img_ant':img }, function(data) {
            if (data == 'true') {
                alert('Se elimino el producto.');
                mostrarform(false);
                tabla.ajax.reload();
            }
        });
    }
}



//Función Listar
function listar() {
    tabla = $('#tbllistado_productos').dataTable({
        "aProcessing": true, //Activamos el procesamiento del datatables
        "aServerSide": true, //Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', //Definimos los elementos del control de tabla
        buttons: [ // botones de exportacion de datos de la tabla
            'copyHtml5',
            'excelHtml5',
            'csvHtml5'
        ],
        "ajax": {
            url: '../API-REST/controller/producto.php?op=listar',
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



function setLineasMarcas() {
    $.post('../API-REST/controller/linea.php?op=listarLineasMarcas', {},
        function(data) {
            data = JSON.parse(data);
            console.log(data[0][1]);
            for (var i = 0; i < data.length; i++) {
                $("#idlinea").append(new Option(data[i][1]+" - "+data[i][2], String(data[i][0])));
            }
        });
}


function setCateogorias() {
    $.post('../API-REST/controller/categoria.php?op=listarCategorias', {},
        function(data) {
            data = JSON.parse(data);
            console.log(data[0][1]);
            for (var i = 0; i < data.length; i++) {
                $("#idtipo_producto").append(new Option(data[i][1], String(data[i][0])));
            }
        });
}

function setColores() {
    $.post('../API-REST/controller/color.php?op=listarColores', {},
        function(data) {
            data = JSON.parse(data);
            console.log(data[0][1]);
            for (var i = 0; i < data.length; i++) {
                $("#color").append(new Option(data[i][1], String(data[i][0])));
                
            }
        });
}


init();