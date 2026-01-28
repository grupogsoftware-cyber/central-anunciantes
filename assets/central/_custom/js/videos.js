$('#form-video').bootstrapValidator({
    message: 'This value is not valid',
    feedbackIcons: {
        valid: 'glyphicon glyphicon-ok',
        invalid: 'glyphicon glyphicon-remove',
        validating: 'glyphicon glyphicon-refresh'
    },
    fields: {
        video_url: {
            message: 'Gplus invalido',
            validators: {
                notEmpty: {
                    message: 'Este campo não pode estar vazio'
                },
                stringLength: {
                    min: 19,
                    max: 200,
                    message: 'Inserir usuário após endereço http://plus.google.com/USUÁRIO'
                },
                regexp: {
                    regexp: /(?:(?:http|https):\/\/)?(?:www.)?youtube.com\//,
                    message: 'Erro endereço. Google Plus inválido.'
                }
            }
        },
    }
})
.on('success.form.bv', function(e) {
    e.preventDefault();
  
    var form = $(this).closest('form');
    $.ajax({
        url: window.location.href,
        type: "POST",
        data: {video_url: form.find('#video_url').val()},
        dataType: "html"
    }).done(function(msg) {
        if (msg !== 'success')
            alert(msg);
        else {
            location.reload();
            $('#video_url').val('');
            
        }
    }).fail(function(jqXHR, textStatus) {
        alert("Request failed: " + textStatus);
    });
});

$('.btn-delete').click(function(){
    var div = $(this).closest('.video-container');
    $(div).append($('.video-container #del_video').show() );
});

$('.btn-danger').click(function(){
    $('.video-container #del_video').hide() ;
});

$('.video-container .btn-success').click(function() {
    var div = $(this).closest('.video-container');
    $.ajax({
        url: window.location.href + '/delete',
        type: "POST",
        data: {id: div.find('input[type="hidden"]').val()},
        dataType: "html"
    }).done(function(msg) {
        if (msg === 'success') {
            div.remove();
            $(".add-video-container").show();
        } else
            alert('Não foi possivel remover esse contato.');
    }).fail(function(jqXHR, textStatus) {
        alert("Request failed: " + textStatus);
    });
});

if ($('.video-container').length >= 3) {
    $('.add-video-container').css('display', 'none');
}