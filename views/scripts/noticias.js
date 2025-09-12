// variable para asignar a datatable
var tabla;
var quill;
const BASE = (window.env && window.env.BASE_URL) ? window.env.BASE_URL : "";

function init() {
    mostrarform(false);
    listar();

    $('#formulario').on('submit', function(e) {
        guardar(e);

    });

    $('#imagen').change(function(e){
        addImage(e); 
    });

    setCategorias();

    $("#tipo").change(function(){
        const txt = $("#tipo option:selected").text().toUpperCase();
        if (txt.includes("EVENTO")) {
            $("#containerEventDate").show();
            $("#containerEventDate #date").prop("required", true);
        } else {
            $("#containerEventDate").hide();
            $("#containerEventDate #date").prop("required", false);
            $("#date").val("");
        }
    });

    quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Escribe el contenido de la página...',
        modules: {
            toolbar: [
                [{ header: [1,2,3,false] }],
                ['bold','italic','underline','strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link','image','blockquote','code-block'],
                [{ align: [] }], [{ color: [] }, { background: [] }],
                ['clean']
            ]
        }
    });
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
    if (quill) quill.setContents([]);
    $("#date").val("");
    $("#headImageUrl").val("");
}

function cancelarform() {
    mostrarform(false);
    limpiar();
}


function guardar(e) {

    e.preventDefault(); // para que no se active el eventro predeterminado

    var desc = quill.root.innerHTML;
    console.log("EDITOR (quill HTML)", desc);

    var formData = new FormData($("#formulario")[0]);
    formData.set("contenido", desc);

    let head = ($("#headImageUrl").val() || "").trim();
    if (BASE && head.startsWith(BASE)) {
        head = head.slice(BASE.length);
    }
    formData.set("headImageUrl", head);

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
        $("#tipo").val(data.categoryId).trigger('change');
        $("#headImageUrl").val(BASE + (data.headImageUrl || ""));
        $("#date").val(data.dateOfEvent);
        $("#resumen").val(data.abstract.replace(/&quot;/g,'"'));
        //$("#contenido").val(data.body);
        if (quill) quill.clipboard.dangerouslyPasteHTML(data.body || '');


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

function setCategorias() {
  $.ajax({url: '../API-REST/controller/category.php?op=listar',type: 'GET',dataType: 'json'})
  .done(function(resp){
    console.log('categorias resp:', resp);
    const $sel = $('#tipo');
    $sel.empty().append('<option value="">Selecciona ítem</option>');
    if (Array.isArray(resp) && resp.length) {
      resp.forEach(c => {
        $sel.append(`<option value="${c.categoryId}">${c.name}</option>`);
      });
    } else {
      $sel.append('<option value="" disabled>(Sin ítems)</option>');
    }
  })
  .fail(function(xhr){
    console.error('Error cargando categorías', xhr.status, xhr.responseText);
    alert('No se pudieron cargar los ítems de navegación.');
  });
}

init();