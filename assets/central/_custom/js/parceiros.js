var NUMERO_MAX_IMAGENS = 5;
/*
var image_count = NUMERO_MAX_IMAGENS - $("#parceiros .sub").length;
if (image_count > 4){
    $('.upload-video').css('display', 'none');
}
*/
$('#parceiros #file-upload').change(function() {
    var upload_text;
    $("#parceiros #form-parceiros").ajaxSubmit({
        complete: function(xhr) {
            var result = jQuery.parseJSON(xhr.responseText);
            var current_image_count = NUMERO_MAX_IMAGENS - $("#parceiros .sub").length;
            $.each(result, function(i, obj) {
                if (i >= current_image_count) {
                    exit;
                } else if ((i + 1) >= current_image_count) {
                    $("#parceiros .upload").css('display', 'none');
                }
                upload(obj.src, obj.id);

                var current_image_count = NUMERO_MAX_IMAGENS - $("#parceiros .sub").length ;
                
                if( current_image_count == 1 ){
                    $("#contador").attr("value","Resta a última Imagem");
                }
                else if( current_image_count == 0 ){
                   $("#parceiros .upload").css('display', 'none');
                } else {
                   $("#contador").attr("value","Restam " + current_image_count + " Imagens");   
                }
            });
        }
    });
    return false;
});

$("#parceiros .upload").click(function() {
    $(document).find('#parceiros #file-upload').click();
});

$('#form-parceiros input').click(function(e) {
    e.stopPropagation();
});

function deletar(parent) {
    var image_id = parent.find('img').attr("image_id");
    $.ajax({
        url: base_url + 'remover-parceiros',
        type: 'post',
        data: {id: image_id},
        dataType: 'html',
        global: false  
    }).done(function(msg) {
        if (msg === 'TRUE') {
            parent.remove();
            $('.upload').show();
            var current_image_count = NUMERO_MAX_IMAGENS - $("#parceiros .sub").length ;

            if (current_image_count == 1 ){
                $("#contador").attr("value","Insira a última");
            } if (current_image_count > 1){
                $("#contador").attr("value","Insira " + current_image_count + " Imagens");
            }
        } 
    }).fail(function(jqXHR, textStatus) {
        alert("Falha ao excluir a imagem");
    });
}

$('#parceiros .sub .deletar').click(function(e) {
    e.preventDefault();
    deletar($(this).closest('.sub'));
});

function upload(file, id, descricao) {
    $(".upload").before('<div class="sub"></div>');
    target = $("div.container .sub").last();
    $(target).append($("<i/>").addClass('deletar').addClass('fa').addClass('fa-times').click(function(e) {
           e.preventDefault();
           $(this).closest('.sub').find('#del_galeria').show();
                        $(".btn-success").click(function(e){
                            e.preventDefault();
                            deletar($(this).closest('.sub'));
                        });
                        $('.btn-danger').click(function(){
                            $(this).closest('.sub').find('#del_galeria').hide();
                        });
             }));
    $(target).append($('<div class="popover confirmation fade top in" id="del_galeria" style="top: -105px; left: -1px; width:150px; display: none;"><div class="arrow" style="left: 89%;"></div><h3 class="popover-title"><i class="glyphicon glyphicon-trash"></i> Remover Imagem?</h3><div class="popover-content text-center"><div class="btn-group"><a class="btn btn-xs btn-success" data-apply="confirmation"><i class="glyphicon glyphicon-ok"></i>  Remover</a><a class="btn btn-xs btn-danger" id="btn-cancel" ><i class="glyphicon glyphicon-remove"></i> Cancelar</a></div></div></div>'));
    $(target).append($('<div />').addClass('container-image')
             .append($("<img />").attr("src", file).attr("image_id", id)
             ));
   return true;
}

$.ajax({
    url: base_url + 'get-parceiros',
    dataType: 'json'
}).done(function(json) {
    $.each(json, function(i, obj) {
        upload(base_url + 'resource/' + obj.imagem, obj.id);
    });
    if (json.length >= 5) {
        $('.upload-video').css('display', 'none');
    }
    var current_image_count = NUMERO_MAX_IMAGENS - $("#parceiros .sub").length ;

    if (current_image_count == 5 ){
        $("#contador").attr("value","Insira " + current_image_count + " Imagens");
    }if (current_image_count == 1 ){
        $("#contador").attr("value","Insira mais uma Imagem");
    }else {
         $("#contador").attr("value","Insira " + current_image_count + " Imagens");
    }

}).fail(function(jqXHR, textStatus) {
    alert("Falha ao listar parceiros. Erro: " + textStatus);
});