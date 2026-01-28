$('#form-informacoes select[name=categoria]').change(function() {
    $.ajax({
        url: base_url + 'subcategorias',
        type: "POST",
        data: {categoria_id: $(this).val()},
        dataType: "html"
    }).done(function(options_json) {
        var options = jQuery.parseJSON(options_json);
        $("select[name=subcategoria]").empty();
        $("select[name=subcategoria]").select2("val", "");
        $.each(options, function(i, obj) {
            $('select[name=subcategoria]').append($("<option />").val(obj.id).text(obj.nome));
        });
    }).fail(function(jqXHR, textStatus) {
        alert("Erro ao selecionar subcategorias: " + textStatus);
    });
});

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
    var qtd_char = $('#descricao').val().length;
    var limite = 300;
    var result = limite - qtd_char;
    var result = result + qtd_char;
    var text_max = result;
    var res = text_max - qtd_char;

    $('#descricao-help').html(res + ' limite de caracteres');
    $('#descricao').keyup(function() {
        var text_length = $('#descricao').val().length;
        var text_remaining = text_max - text_length;

        $('#descricao-help').html(text_remaining + ' limite de caracteres');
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

$('#form-informacoes').bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicondn glyphicon-ok',
            invalid: 'glyphicondn glyphicon-remove',
            validating: 'glyphicondn glyphicon-refresh'
        },
        fields: {
            cep: {
                 validators: {
                    valid: 'glyphicon glyphicon-ok',
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 9,
                        max: 9,
                        message: 'Deve conter 9 dígitos para um CEP válido.'
                    }
                }
            },
            endereco: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            bairro: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            cidade: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            uf: {
                validators: {
                    notEmpty: {
                        message: ' '
                    }
                }
            },
            numero: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 1,
                        max: 12,
                        message: 'Deve conter entre 1 e 12 caracteres.'
                    }
                }
            },
            titulo: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 3,
                        max: 100,
                        message: 'Deve conter entre 3 e 100 caracteres.'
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
        $("#form-informacoes").load("/super/central/dados_iniciais_lista");
        });
        $( '#msgsvs' ).show();
         $(".glyphicon-ok").hide();
    });