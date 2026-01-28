$("#form-alter-senha").bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicondn glyphicon-ok',
            invalid: 'glyphicondn glyphicon-remove',
            validating: 'glyphicondn glyphicon-refresh'
        },
        fields: {
            senha_atual: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 5,
                        max: 10,
                        message: 'Deve conter entre 1 e 6 caracteres.'
                    }/*,
                    regexp: {
                        regexp: backpass
                        ,
                        message: 'Senha inválida.'
                    }*/
                }
            },
            senha_nova: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 5,
                        max: 10,
                        message: 'Deve conter entre 1 e 6 caracteres.'
                    }
                }
            },
            resenha_nova: {
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 5,
                        max: 10,
                        message: 'Deve conter entre 1 e 6 caracteres.'
                    }
                }
            }
        }
    })
    .on('success.form.bv', function(e){
            var $form = $(e.target);
            var bv = $form.data('bootstrapValidator');
            $.post($form.attr('action'), $form.serialize() , function(result)  {            
            
            var pass_atual = $('#senha_atual').val();
            var pass_nova = $("#senha_nova").val();
            var pass_resenha = $("#resenha_nova").val();

            if (pass_atual == pass){
                $('#msg-alt-pass').show();
                $('#senha_atual').attr('readonly','true');
                $('#senha_nova').attr('readonly','true');
                $('#resenha_nova').attr('readonly','true');
                $("#asdf").hide();

            }else{
                $('#msg-alt-pass-error').show();
                $('#senha_atual').attr('style','color:#b94a48;border-color:#b94a48;');
                $('#label-class-atual').attr('style','color:#b94a48;');        
                }

            if (pass_resenha != pass_nova){
               $('#msg-compare-pass-error').show();
               $('#msg-alt-pass').hide();
               $('#senha_nova').attr('style','color:#b94a48;border-color:#b94a48;');
               $('#label-class-nova').attr('style','color:#b94a48;'); 
               $('#resenha_nova').attr('style','color:#b94a48;border-color:#b94a48;');
               $('#label-class-rnova').attr('style','color:#b94a48;'); 
            }
        $("#asdf").hide();        
        });
        $("#asdf").hide();
        $(".glyphicon-ok").hide(); 
    });

    $('#senha_atual').dblclick(function(){
        $(this).load("conta-alterar-senha");        
        $('#msg-alt-pass-error').hide();
        $('#msg-alt-pass').hide();   
        $('#msg-compare-pass-error').hide();
        $('#senha_atual').removeAttr('style');
        $('#label-class-atual').removeAttr('style');
        $('#senha_atual').val('');
        $('#senha_nova').val('');
        $('#resenha_nova').val('');
        $('#senha_atual').removeAttr('readonly');
        $('#senha_nova').removeAttr('readonly');
        $('#resenha_nova').removeAttr('readonly');        
        $("#asdf").show();        
    });
    $('#senha_nova').dblclick(function(){
        $('#msg-alt-pass-error').hide();
        $('#msg-alt-pass').hide();
        $('#msg-compare-pass-error').hide();   
        $('#senha_nova').removeAttr('style');
        $('#resenha_nova').removeAttr('style');
        $('#senha_atual').removeAttr('readonly');
        $('#senha_nova').removeAttr('readonly');
        $('#resenha_nova').removeAttr('readonly');  
        $('#label-class-nova').removeAttr('style');        
        $('#label-class-rnova').removeAttr('style'); 
        $("#asdf").show();
    });
    $('#resenha_nova').dblclick(function(){
        $('#msg-alt-pass-error').hide();
        $('#msg-alt-pass').hide();
        $('#msg-compare-pass-error').hide();
        $('#senha_nova').removeAttr('style');
        $('#senha_atual').removeAttr('readonly');
        $('#senha_nova').removeAttr('readonly');
        $('#resenha_nova').removeAttr('readonly');  
        $('#resenha_nova').removeAttr('style');
        $('#label-class-nova').removeAttr('style');        
        $('#label-class-rnova').removeAttr('style'); 
        $("#asdf").show();
    });
    /*
    function validarSenha(){
        senha_nova = document.formsenha.senha_nova.value
        resenha_nova = document.formsenha.resenha_nova.value
     
        if (senha_nova == resenha_nova)
            alert("SENHAS IGUAIS")
        else
            alert("SENHAS DIFERENTES")
    }*/
   $('#dv-back-pass').hide();