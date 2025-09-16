var lista;

function init() {
  listar();
  mostrarform(false);

  $('#file_image').on('change', onImageChange);
  $('#file_video').on('change', onVideoChange);

  $('#formulario').on('submit', function(e) {
    guardar(e);
  });
}

function toggleFields() {
  const type = $('input[name="type"]:checked').val();
  if (type === 'image') {
    $('#field-image').show();
    $('#field-video').hide();
    $('#file_image').prop('disabled', false);
    $('#file_video').prop('disabled', true).val('');
    $('#videoPreview,#thumbCanvas').hide();
    $('#imgPreview').show();
  } else {
    $('#field-image').hide();
    $('#field-video').show();
    $('#file_image').prop('disabled', true).val('');
    $('#file_video').prop('disabled', false);
    $('#imgPreview').hide();
    $('#videoPreview').show();
  }
  $('#previewArea').hide();
  $('#previewInfo').text('');
  $('#thumbData').val('');
}

function mostrarform(flag){
  limpiar();
  if (flag) {
    $("#galleryImagesList,#galleryVideosList").hide();
    $("#formularioregistros").show();
    $("#btnGuardar").prop("disabled", false);
  } else {
    $("#galleryImagesList,#galleryVideosList").show();
    $("#formularioregistros").hide();
  }
}

function limpiar(){
  $("#fileName").val("");
  $("#file_image").val("");
  $("#file_video").val("");
  $("#thumbData").val("");
  $("#previewArea").hide();
  $("#imgPreview,#videoPreview,#thumbCanvas").hide();
  $("#previewInfo").text('');
  $('input[name="type"][value="image"]').prop('checked', true);
  toggleFields();
}

function onImageChange(e){
  const file = e.target.files[0];
  if (!file) return;
  $('#previewArea').show();
  const url = URL.createObjectURL(file);
  $('#imgPreview').attr('src', url).show();
  $('#previewInfo').text(`${file.name} • ${(file.size/1024).toFixed(1)} KB • ${file.type}`);
}

async function onVideoChange(e){
  const file = e.target.files[0];
  if (!file) return;

  const MAX = 10 * 1024 * 1024;
  if (file.size > MAX) {
    alert('El video supera 10MB. Selecciona uno más pequeño.');
    e.target.value = '';
    return;
  }

  $('#previewArea').show();
  const url = URL.createObjectURL(file);
  const video = document.getElementById('videoPreview');
  video.src = url;
  video.load();
  $('#videoPreview').show();
  $('#previewInfo').text(`${file.name} • ${(file.size/1024/1024).toFixed(2)} MB • ${file.type}`);

  video.addEventListener('loadeddata', function captureOnce() {
    try {
      const canvas = document.getElementById('thumbCanvas');
      const ctx = canvas.getContext('2d');
      const w = 320, h = Math.round((video.videoHeight / video.videoWidth) * 320) || 180;
      canvas.width = 320; canvas.height = h;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
      $('#thumbData').val(dataUrl);
      $('#thumbCanvas').show();
    } catch (err) {
      console.warn('No se pudo capturar miniatura', err);
    } finally {
      video.removeEventListener('loadeddata', captureOnce);
    }
  });
}

function guardar(e) {
  e.preventDefault();
  const type = $('input[name="type"]:checked').val();

  const fd = new FormData();
  fd.append('type', type);
  fd.append('fileName', $('#fileName').val());

  const input = (type === 'image') ? $('#file_image')[0] : $('#file_video')[0];
  if (!input.files || input.files.length === 0) {
    alert('Selecciona un archivo.');
    return;
  }
  fd.append('file', input.files[0]);
  if (type === 'video') fd.append('thumbData', $('#thumbData').val() || '');

  $.ajax({
    url: "../API-REST/controller/galeria.php?op=registrar",
    type: "POST",
    data: fd,
    contentType: false,
    processData: false,
    success: function(resp) {
      if (resp === 'true') {
        alert('Se guardaron los datos');
        mostrarform(false);
        listar();
      } else {
        alert(resp || 'No se pudo guardar');
      }
    }
  });
}

function listar(){
  $("#galleryImagesContainer,#galleryVideosContainer").empty();

  $.ajax({
    url : "../API-REST/controller/galeria.php?op=listar",
    type : "GET",
    dataType: "json",
    success: function(data) {
      if (!Array.isArray(data) || data.length === 0) {
        $("#galleryImagesContainer").html('<div class="col-xs-12" style="color:#888;">No hay recursos.</div>');
        $("#galleryVideosContainer").empty();
        return;
      }

      const appBase = window.location.origin + (window.location.pathname.includes('/webman/') ? '/webman' : '');
      const fixUrl = (u) => {
        if (!u) return u;
        if (u.startsWith('assets/')) return appBase + '/' + u;
        return u;
      };

      data.forEach(element => {
        const [id, name, path, url, type, thumb] = element;
        const finalUrl  = fixUrl(url);
        const posterUrl = thumb ? fixUrl(thumb) : '';

        if (type === 'image') {
          $("#galleryImagesContainer").append(`
            <div class="col-sm-3 col-md-2" style="margin-bottom:14px;">
              <div class="imageView" style="height:140px;border-radius:8px;overflow:hidden;border:1px solid #e5e5e5;">
                <img src="${finalUrl}" alt="${name}" loading="lazy" style="width:100%;height:100%;object-fit:cover;">
              </div>
              <div style="display:flex;gap:6px;margin-top:6px;">
                <button onclick="viewFile('${finalUrl}')" class="btn btn-success btn-xs"><i class="fas fa-eye"></i></button>
                <button onclick="deleteFile('${id}','${name}','image')" class="btn btn-danger btn-xs"><i class="fas fa-trash-alt"></i></button>
              </div>
              <div class="elipsis">${name}</div>
            </div>
          `);
        } else {
          $("#galleryVideosContainer").append(`
            <div class="col-sm-3 col-md-2" style="margin-bottom:14px;">
              <div class="video-card">
                <video class="vid-thumb"
                       src="${finalUrl}"
                       ${posterUrl ? `poster="${posterUrl}"` : ""}
                       preload="metadata" muted playsinline></video>
                <i class="fa fa-play play-overlay"></i>
              </div>
              <div style="display:flex;gap:6px;margin-top:6px;">
                <button onclick="viewFile('${finalUrl}')" class="btn btn-success btn-xs"><i class="fas fa-eye"></i></button>
                <button onclick="deleteFile('${id}','${name}','video')" class="btn btn-danger btn-xs"><i class="fas fa-trash-alt"></i></button>
              </div>
              <div class="elipsis">${name}</div>
            </div>
          `);
        }
      });

      enhanceVideoThumbs();
    },
    error: function(xhr){
      console.error('listar() error', xhr.responseText);
      $("#galleryImagesContainer").html('<div class="col-xs-12" style="color:#c00;">No se pudo cargar la galería.</div>');
      $("#galleryVideosContainer").empty();
    }
  });
}

function enhanceVideoThumbs(){
  document.querySelectorAll('.vid-thumb').forEach(v => {
    let start = 0, timer = null;

    v.addEventListener('mouseenter', () => {
      try {
        start = v.currentTime || 0;
        v.play().catch(()=>{});
        clearTimeout(timer);
        timer = setTimeout(() => { v.pause(); }, 3000);
      } catch(e){}
    });

    v.addEventListener('mouseleave', () => {
      v.pause();
      v.currentTime = 0;
      clearTimeout(timer);
    });

    v.addEventListener('click', (e) => {
      e.preventDefault();
      if (v.paused) {
        start = v.currentTime || 0;
        v.play().catch(()=>{});
        clearTimeout(timer);
        timer = setTimeout(() => { v.pause(); }, 3000);
      } else {
        v.pause();
      }
    });
  });
}

function viewFile(url){
  window.open(url, '_blank');
}

function deleteFile(id, name, type){
  $.post("../API-REST/controller/galeria.php?op=eliminar",
    { "fileNameExtension": name, "galleryId": id, "type": type },
    function(data){
      if (data == 'true') {
        alert('Eliminado correctamente');
        listar();
      } else {
        alert(data || 'No se pudo eliminar');
      }
    });
}

function cancelarform(){ mostrarform(false); }

init();