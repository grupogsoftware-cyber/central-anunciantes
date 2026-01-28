var NUMERO_MAX_IMAGENS = 1;
var startIndex, endIndex;


$('#logotipo-fotos #file-upload').change(function() {
    var upload_text;
    $("#logotipo-fotos #form-logotipo").ajaxSubmit({
        complete: function(xhr) {
            var result = jQuery.parseJSON(xhr.responseText);
            var current_image_count = NUMERO_MAX_IMAGENS - $("#logotipo-fotos .sub").length;
            $.each(result, function(i, obj) {
                if (i >= current_image_count) {
                    exit;
                } else if ((i + 1) >= current_image_count) {
                    $("#logotipo-fotos .uploadlogotipo").css('display', 'none');
                }
                upload(obj.src, obj.id);
            });
        }
    });
    return false;
});

$("#logotipo-fotos .uploadlogotipo").click(function() {
    $('#msgsvs').fadeOut(1000);
    
    $(document).find('#logotipo-fotos #file-upload').click();

});

$('#form-logotipo input').click(function(e) {
    e.stopPropagation();
});

function deletar() {
    var image_id = $(".container-image").find('img').attr("image_id");
    $.ajax({
        url: base_url + 'ajax/remover_logotipo',
        type: 'post',
        data: {id: image_id},
        dataType: 'html',
        global: false        
    }).done(function(msg) {
        $('#msgsvs').show();
        $('#confirmation358369').hide();
        $('.sub').remove();
        $('#logotipo-fotos .sub').first().addClass('principal');
        $('.uploadlogotipo').show();

    }).fail(function(jqXHR, textStatus) {
        alert("Falha ao excluir a imagem");
    });
}

$('#logotipo-fotos .sub .deletar').click(function(e) {
    e.preventDefault();
    deletar($(this).closest('.sub'));
});

$(".btn-danger").click(function() {
     $("#confirmation358369").hide();
});


function upload(file, id) {

    $(".uploadlogotipo").before('<div class="sub" id="val_add"></div>');
    target = $("div.container .sub").last();
      $(target).append($("<i/>").addClass('deletar').addClass('fa').attr("id","deletar").addClass('fa-times').click(function() {
      
      $("#confirmation358369").show();
      $(".btn-success").on('click',function() {
            deletar();
      });
     
    }));
    $(target).append($('<div />').addClass('container-image').append($("<img />").attr("src", file).attr("image_id", id)));
    return true;
}

$.ajax({
    url: base_url + 'ajax/logotipo',
    dataType: 'json'
}).done(function(json) {
    $.each(json, function(i, obj) {
        upload(base_url + 'resource/' + obj.imagem, obj.id);
    });
    if (json.length >= 1) {
        $('.upload-video').css('display', 'none');
    }
}).fail(function(jqXHR, textStatus) {
    alert("Falhassss ao listar logotipo. Erro: " + textStatus);
});