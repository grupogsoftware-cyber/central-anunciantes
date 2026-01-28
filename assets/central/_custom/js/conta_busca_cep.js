$('#cep').change(function() {
    var $this = $(this);
    var cep = $this.val();
    setTimeout(function() {
        if (cep.length === 9) {
            $.ajax({
                url: base_url + "cep/buscar",
                type: "post",
                data: {cep: $('#cep').val()},
                dataType: "html"
            }).done(function(msg) {
                var obj = jQuery.parseJSON(msg);
                var res_obj = obj.cidade_id;
                if (res_obj == null){
                     $("#valida_cep").show();
                     $("input[name='cep']").val( '' );
                     $(".glyphicon-ok").hide();
                     $("#slvform").attr('disabled','disabled');
                     $("#cep").css("background-color", "rgb(252, 255, 205)");
                     $("#cep").css("border-color", "#b94a48");
                }
                $('#endereco').val(obj.endereco);
                $('#bairro').val(obj.bairro);
                $('#cidade').val(obj.cidade);
                $('#cidade_id').val(obj.cidade_id);
                $('#uf').val(obj.uf);
            }).fail(function(jqXHR, textStatus) {
               $("#conecta_cep").show();
            });
        }
    }, 500);
});
   
$('#cep').click(function() {
    $("#conecta_cep").hide();
    $("#valida_cep").hide();

});

$('#cep').dblclick(function() {
    $("input[name='cep']").val( '' );
    $("input[name='endereco']").val( '' );
    $("input[name='bairro']").val( '' );
    $("input[name='cidade']").val( '' );
    $("input[name='uf']").val( '' );
    $("input[name='numero']").val( '' );
    $("input[name='complemento']").val( '' );
    $(".glyphicon-ok").hide();
    $("#conecta_cep").hide();
    $("#valida_cep").hide();
    $("#cep").css("background-color", "#fff");
    $("#cep").css("border-color", "#ccc");
    $("#msgsvs").fadeOut(1000);
});

$("#numero").click(function() {
   $("#msgsvs").fadeOut(1000);
});

$("#complemento").click(function() {
   $("#msgsvs").fadeOut(1000);
});

function formatar(mascara, documento){
  var i = documento.value.length;
  var saida = mascara.substring(0,1);
  var texto = mascara.substring(i)
  var tecla;
  
  if (texto.substring(0,1) != saida){
            documento.value += texto.substring(0,1);
  }
}

$(function() {
    $('#cep').keypress(function(event) {
        var tecla = (window.event) ? event.keyCode : event.which;
        if ((tecla > 47 && tecla < 58)) return true;
        else {
            if (tecla != 8) return false;
            else return true;
        }
    });
});


$("#form-anunciantes").bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicondn glyphicon-ok',
            invalid: 'glyphicondn glyphicon-remove',
            validating: 'glyphicondn glyphicon-refresh'
        },
        fields: {
            numero: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 1,
                        max: 6,
                        message: 'Deve conter entre 1 e 6 caracteres.'
                    }
                }
            },
            complemento: {
                validators: {
                    
                    stringLength: {                        
                        max: 50,
                        message: 'Essa informação deve ter no máximo 50 caracteres.'
                    }
                }
            }
        }
    })
    .on('success.form.bv', function(e){
        e.preventDefault();
        var $form = $(e.target);
        var bv = $form.data('bootstrapValidator');
        $.post($form.attr('action'), $form.serialize() , function(result)  {
        $( '#msgsvs' ).show();
        });
        $( '#msgsvs' ).show();
        $(".glyphicon-ok").hide();
    });

