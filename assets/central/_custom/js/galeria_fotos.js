var NUMERO_MAX_IMAGENS = 25;
var startIndex, endIndex;

$("#galeria-fotos #sortable").sortable({
    start: function(event, ui) {
        startIndex = $(ui.item).parent().children().index(ui.item);
    },
    stop: function(event, ui) {
        endIndex = $(ui.item).parent().children().index(ui.item);
        if (endIndex === startIndex)
            exit;
        $.ajax({
            url: base_url + 'alterar-ordem-galeria-fotos',
            type: 'post',
            data: {ordem_old: startIndex, ordem_new: endIndex, image_id: $(ui.item).find('img').attr("image_id")},
            dataType: 'html'
        }).done(function(msg) {
            if (msg !== 'db_success_photo_order_altered')
                alert(msg);
            var current_image_count = NUMERO_MAX_IMAGENS - $("#galeria-fotos .sub").length - 1;
            if (current_image_count == 5 ){
                $("#contador").attr("value","Insira " + current_image_count + " Imagens");
            }if (current_image_count == 1 ){
                $("#contador").attr("value","Insira mais uma Imagem");
            }else {
                $("#contador").attr("value","Insira " + current_image_count + " Imagens");
            }

        }).fail(function(jqXHR, textStatus) {
            alert("Falha ao excluir a imagem");
        });

        if (endIndex === 0 || startIndex === 0) {
            $('#galeria-fotos .principal').removeClass('principal');
            $('#galeria-fotos .sub').first().addClass('principal');
        }
    },
    cancel: "div.upload",
    items: ".sub",
    placeholder: "sub-placeholder"
});

$("#galeria-fotos #sortable").disableSelection();

$('#galeria-fotos #file-upload').change(function() {
    var upload_text;
    $("#galeria-fotos #form-galeria").ajaxSubmit({
        complete: function(xhr) {
            var result = jQuery.parseJSON(xhr.responseText);
            var current_image_count = NUMERO_MAX_IMAGENS - $("#galeria-fotos .sub").length;
               
            $.each(result, function(i, obj) {
                if (i >= current_image_count) {
                    exit;
                } else if ((i + 1) >= current_image_count - 1 ) {
                    $("#galeria-fotos .upload").css('display', 'none');
                }
                upload(obj.src, obj.id);
               
                var current_image_count = NUMERO_MAX_IMAGENS - $("#galeria-fotos .sub").length - 1;
                
                if( current_image_count == 1 ){
                    $("#contador").attr("value","Insira a última Imagem");
                }
                else if( current_image_count == 0 ){
                   $("#galeria-fotos .upload").css('display', 'none');
                } else {
                   $("#contador").attr("value","Restam " + current_image_count + " Imagens");   
                }

            });
        }
    });
    return false;
});

$("#galeria-fotos .upload").click(function() {
    $(document).find('#galeria-fotos #file-upload').click();
});

$('#form-galeria input').click(function(e) {
    e.stopPropagation();
});

function deletar(parent) {
    var image_id = parent.find('img').attr("image_id");
    $.ajax({
        url: base_url + 'remover-galeria-de-fotos',
        type: 'post',
        data: {id: image_id},
        dataType: 'html',
        global: false
    }).done(function(msg) {
        parent.remove();
        $('#galeria-fotos .sub').first().addClass('principal');
        $('.upload-video').css('display', 'block');
        var current_image_count = NUMERO_MAX_IMAGENS - $("#galeria-fotos .sub").length - 1;

        if (current_image_count == 1 ){
                $("#contador").attr("value","Insira a última");
            } if (current_image_count > 1){
                $("#contador").attr("value","Insira " + current_image_count + " Imagens");
            }
    }).fail(function(jqXHR, textStatus) {
        alert("Falha ao excluir a imagem");
    });
}

$('#galeria-fotos .sub .deletar').click(function(e) {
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

     if (descricao == undefined || descricao == "" ){
        var texto = "Adicionar Texto";
        var set_color = "btn-desc";
    }else{
        var set_color = "btn-primary";
        var texto = "Editar texto";
        }

    $(target).append($("<button/>").addClass('btn btn-foto-informacoes').addClass( set_color ).attr('id','set-color').text(texto).click(function(e) {
        show_informacoes(id);
    }));

    return true;
}

function show_informacoes(image_id) {
    $('#modal-informacoes #cadastrar-tag, #cadastrar-descricao').hide();
    $.ajax({
        url: base_url + 'informacoes-galeria-de-fotos',
        type: 'post',
        data: {id: image_id},
        dataType: 'html'
    }).done(function(json) {
        var result = jQuery.parseJSON(json);

        $('#modal-informacoes #palavra-chave').val(result.tags);
        $('#modal-informacoes #descricao-foto').val(result.descricao);
        $('#modal-informacoes #image-id').val(image_id);
        $('#modal-informacoes').modal('show');

        /* 
        var cons_chave = $("#palavra-chave").val();
        $("#input-chave input").attr("value",cons_chave);
        $("#modal-informacoes input").trigger('click');*/
    
        var qtd_element_tag = $(result.qtd_tags);
       
        if (result.qtd_tags == null ) {
            $('#lbl-tags').text('Adicione 3 palavra-chave.');
            var rs_qtd_tag = 3;
        }
        if (result.qtd_tags == 1 ) {
            $('#lbl-tags').text('Para melhorar o nível de busca adicione mais 2 palavra-chave.');
            var rs_qtd_tag = 2;
        }
        if (result.qtd_tags == 2 ) {
            $('#lbl-tags').text('Adicione a última palavra chave.');
            var rs_qtd_tag = 1;
        }
        if (result.qtd_tags == 3) {
            $("#input-chave input").attr("readonly",true);
            $('#lbl-tags').text('Para adicionar outra palavra-chave remova quaiquer uma das palavras abaixo.');
        }

        /*
        $('.bootstrap-tagsinput input').tagsinput({
            maxTags: rs_qtd_tag
        }); */

        $('.bootstrap-tagsinput input').attr('maxlength','30').attr('id','input_tag').attr('style','width:220px');

        target = $("#retorno-tagspan");
        $(target).append($(result.tagspan));
        targetid = $("#retorno-tagspanid");
        $(targetid).append($(result.tagsid).click(function(e){
            e.preventDefault;
             var tagsr_id = ($(this).closest('#tags-btn-remove')).val();
             deletar_tag(image_id,tagsr_id); 
             $('#modal-informacoes').modal('hide');
             $('#galeria-fotos').load('/central/galeria_lista');
             $('#galeria-fotos').load('/central/galeriaft');

        }));

        var qtd_char = $("#modal-informacoes #descricao-foto").val().length;
        var limite = 1000;
        var result = limite - qtd_char;
        var result = result + qtd_char;
        var text_max = result;
        var res = text_max - qtd_char;

            $('#descricao-qtd').html(res + ' limite de caracteres');
            $('#modal-informacoes #descricao-foto').keyup(function() {

                var text_length = $('#modal-informacoes #descricao-foto').val().length;
                var text_remaining = text_max - text_length;

                $('#descricao-qtd').html(text_remaining + 'limite de caracteres');
            });
    });
}

function deletar_tag(image_id,tagsr_id) {
    $.ajax({
        url: base_url + 'tags-excluir-galeria-de-fotos',
        type: 'post',
        data: {image_id: image_id, tagsr_id: tagsr_id},
        dataType: 'html',
        global: false
    }).done(function(msg) {
              show_informacoes(image_id);
    }).fail(function(jqXHR, textStatus) {
        alert("Falha ao excluir tag");
    });
}

$('.btn-foto-informacoes').click(function() {
    var image_id = $(this).closest('.sub').children('img').attr("image_id");
    show_informacoes(image_id);
    $('#modal-backdrop').remove();
});

$('#fechar_modal').click(function(){
$('#galeria-fotos').load('/central/galeria_lista');
$('#galeria-fotos').load('/central/galeriaft');
});

$('#form-modal-informacoes-foto .btn-submit').click(function() {
    $.ajax({
        url: base_url + 'salvar-informacoes-galeria-de-fotos',
        type: 'post',
        dataType: 'html',
        data: $('#form-modal-informacoes-foto').serialize()
    }).done(function(json) {
        console.log(json);
        $('#galeria-fotos').load('/central/galeria_lista');
        $('#modal-informacoes').modal('hide');
        $('.modal-backdrop').remove();
    }).fail(function(jqXHR, textStatus) {
        alert("Request failed: System" + textStatus);
    });
});

$("#titulo-tag").click(function() {
    $("#cadastrar-tag").slideToggle(200);
});

$("#titulo-descricao").click(function() {
    $("#cadastrar-descricao").slideToggle(200);
});

$("#fechar_modal").click(function() {
    $(".label-info").hide();
});

$.ajax({
    url: base_url + 'get-galeria-de-fotos',
    dataType: 'json'
}).done(function(json) {
    $.each(json, function(i, obj) {
        upload(base_url + 'resource/' + obj.imagem, obj.id , obj.descricao);
    });
    if (json.length >= 24) {
        $('.upload-video').css('display', 'none');
    }
    var current_image_count = NUMERO_MAX_IMAGENS - $("#galeria-fotos .sub").length - 1;
   
    if (current_image_count == 5 ){
        $("#contador").attr("value","Insira " + current_image_count + " Imagens");
    }if (current_image_count == 1 ){
        $("#contador").attr("value","Insira mais uma Imagem");
    }else {
         $("#contador").attr("value","Insira " + current_image_count + " Imagens");
    }

}).fail(function(jqXHR, textStatus) {
    alert("Falha ao listar imagens. Erro: " + textStatus);
});   