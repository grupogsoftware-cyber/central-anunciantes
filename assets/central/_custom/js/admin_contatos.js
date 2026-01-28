$(document).ready(function(){
    $("#lista-contatos").load("contatos-lista");
    var msg_cont = $(".contact-group").find('.control-label').text();
        if (msg_cont == ''){
        $("#msg_add_cont").show();}  
});

$("#plus-contact").click(function() {
    $(".new-contacts").fadeIn();
    var add_content_bank = $('.new-contacts').offset().top;
    $('body').animate({scrollTop: add_content_bank}, 'fadeIn');
    $('#tipo_contato').select2('open');
    $('#dsp-valor').hide();
});

$('#modal-exclusao').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget);
  var valorModal = button.data('valor'); 
  var idModal = button.data('id');
  var nomeLabel = button.data('nome');
  var modal = $(this);
  modal.find('#valormodal').val(valorModal);
  modal.find('#idmodal').val(idModal);
  modal.find('#nomemodaltxt').text(nomeLabel);
});

$('#removerContato').click(function(){
  var msg_cont = $(".contact-group").find('.control-label').size();
    if (msg_cont == 1){
    $("#msg_add_cont").show();}
});

$('#removerContato').click(function() { 
  var idDelete = $('#idmodal').val();
  $.ajax({
    url: window.location.href + '/delete',
    type: "POST",
    data: {id: idDelete},
    dataType: "html"
  }).done(function(msg) {
    if (msg === 'success')
      //div.css('display', 'none');
      //location.reload();  
      $("#lista-contatos").load("contatos-lista");
      //location.reload();
    else
      alert('Não foi possivel remover esse contato.');
  }).fail(function(jqXHR, textStatus) {
      alert("Request failed: " + textStatus);
  });
});

$('#plus-contact').click(function(){
  $("#lista-contatos").load("contatos-lista");
  $('#tipo_contato option')[0].selected = true;
});

$("#tipo_contato").on("change",function(e) {
    e.preventDefault();
    var option = $('option:selected', this).attr('telefone');
    var select = $('option:selected', this).text();
    var selectdefault = $('option:selected', this).attr('.form-group');
    var readonly = $('#contador_telefone').text();
    select = select.trim();
    replace = select.replace(" ", "");
    readonly = readonly.trim();
    if (readonly === "readonly"){
        var readonly = readonly;
    }else if( readonly === "null"){
        var readonly = "null";
    }
    var lblfacebook = $("#Facebook").find('#Facebook').text();
    lblfacebook = lblfacebook.trim();
    if (lblfacebook === "Facebook") {
    var rdyfacebook = "readonly";
    }else {
    var rdyfacebook = "null";
    }

    var lblnome = $("#Nome").find('#Nome').text();
    lblnome = lblnome.trim();
    if (lblnome === "Nome") {
    var rdynome = "readonly";
    }else {
    var rdynome = "null";
    }

    var lblemail = $("#Email").find('#Email').text();
    lblemail = lblemail.trim();
    if (lblemail === "Email") {
    var rdyemail = "readonly";
    }else {
    var rdyemail = "null";
    }

    var lblgplus = $("#Google-Plus").find('#Google-Plus').text();
    lblgplus = lblgplus.trim();
    if (lblgplus === "Google-Plus") {
    var rdygplus = "readonly";
    }else {
    var rdygplus = "null";
    }    

    var lblsite = $("#Site").find('#Site').text();
    lblsite = lblsite.trim();
    if (lblsite === "Site") {
    var rdysite = "readonly";
    }else {
    var rdysite = "null";
    }    

    var lblskype = $("#Skype").find('#Skype').text();
    lblskype = lblskype.trim();
    if (lblskype === "Skype") {
    var rdyskype = "readonly";
    }else {
    var rdyskype = "null";
    }   

    var lbltwitter = $("#Twitter").find('#Twitter').text();
    lbltwitter = lbltwitter.trim();
    if (lbltwitter === "Twitter") {
    var rdytwitter = "readonly";
    }else {
    var rdytwitter = "null";
    }  
    
    $(this).closest(".form-group").next(".form-group").find(".control-label").text(select);
    var value = $(this).closest(".form-group").next(".form-group").find(".form-control");

    $(".form-group").show();
    $(".form-actions.fluid").show();
        value.attr('placeholder', select);
        value.attr('name', replace);
        value.attr('class', readonly);
        value.focus().val("");

    if (select === "Selecione um tipo"){
       value.removeClass();
       value.addClass("form-control")
       value.addClass("selecionetipo")
       $("#dsp-valor").fadeOut();
       $("#botoes").fadeOut();
    }
    else if (select === "Celular Claro") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone"); 
       value.attr(readonly,'true');
       value.unmask("9999 999999");

       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }
    else if (select === "Celular Nextel") {
       
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone");
       value.attr(readonly,'true');
       value.unmask("9999 999999");

       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }
    else if (select === "Celular Oi") {
       value.removeClass();
       value.addClass("form-control")
       value.attr(readonly,'true');
       value.unmask("9999 999999");
       
       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }
    else if (select === "Celular Outros") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone"); 
       value.attr(readonly,'true');
       value.unmask("9999 999999");
       
       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
   }
    else if (select === "Celular TIM") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone"); 
       value.attr(readonly,'true');
       value.unmask("9999 999999");
      
       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }
    else if (select === "Celular Vivo") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone"); 
       value.attr(readonly,'true');
       value.unmask("9999 999999");
       
       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }
    else if (select === "Email") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr(readonly,false);
       value.attr(rdyemail,'true'); 
       value.unmask("9999 999999");
      
       
       $( "#inputcelular" ).hide();

       $( "#inputemail" ).show();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();

       if (rdyemail === 'readonly'){
       var lblemail2 = $("#Email").find('#valor_remover').val();
       lblemail2 = lblemail2.trim(); 
       value.attr('placeholder',lblemail2); 
       $( "#lbl-email" ).hide();
       $( "#div-lbl-email" ).show();
       $( "#lbl-email2" ).text('Há uma conta  (' + lblemail2 +') cadastrada, caso queira inserir uma nova conta deverá remover o existente');
       $( "#lbl-email2" ).show();
       }else if (rdyemail === 'null'){
       $( "#lbl-email" ).show();
       $( "#lbl-email2" ).hide();
       }

       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
       
    }
    else if (select === "Facebook") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr('type', 'url');
       value.attr(readonly,false);
       value.attr(rdyfacebook,'true'); 
       value.unmask("9999 999999");

       $( "#inputcelular" ).hide();      

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).show();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       
       if (rdyfacebook === 'readonly'){
           var lblfacebook2 = $("#Facebook").find('#valor_remover').val();
           lblfacebook2 = lblfacebook2.trim();
           value.attr('placeholder',lblfacebook2); 
           $( "#lbl-facebook" ).hide();
           $( "#div-lbl-facebook" ).show();
           $( "#lbl-facebook2" ).text('Há uma conta  (' + lblfacebook2 +') cadastrada, caso queira inserir uma nova conta deverá remover o existente');
           $( "#lbl-facebook2" ).show();
           $( ".help-contato-fb" ).hide();
       }else if (rdyfacebook === 'null'){
       $( "#lbl-facebook" ).show();
       $( "#lbl-facebook2" ).hide();
       $( ".help-contato-fb" ).show();
       }

       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();

    }
     else if (select === "Fax") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass("phone");
       value.attr(readonly,'true');
       value.unmask("9999 999999");

       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
           var lblfax2 = $("#Fax").find('#valor_remover').val();
           lblfax2 = lblfax2.trim();
           $( "#lbl-telefone" ).hide();
           $( "#div-lbl-telefone" ).show();
           $( "#lbl-telefone2" ).text(lblfax2);
           $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-googleplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
     
    }
    else if (select === "Google-Plus") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr('type', 'url');
       value.attr(readonly,false);
       value.attr(rdygplus,'true');
       value.unmask("9999 999999");  
       
       $( "#inputcelular" ).hide();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).show();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
        
       if (rdygplus === 'readonly'){
            var lblgplus2 = $("#Google-Plus").find('#valor_remover').val();
            lblgplus2 = lblgplus2.trim();
            value.attr('placeholder',lblgplus2); 
            $( "#lbl-googleplus" ).hide();
            $( "#div-lbl-googleplus" ).show();
            $( "#lbl-googleplus2" ).text( 'Há uma conta  (' + lblgplus2 +') cadastrada, caso queira inserir uma nova conta deverá remover o existente');
            $( "#lbl-googleplus2" ).show();
            
       }else if (rdygplus === 'null'){
       $( "#lbl-goplus" ).show();
       $( "#lbl-googleplus2" ).hide();
       $( "#help-contato-gp" ).show();
       }

       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
     
    }
    else if (select === "Nome") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr(readonly,false);
       value.attr(rdynome,'true'); 
       value.unmask("9999 999999");

       $( "#inputcelular" ).hide();
      
       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).show();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();

       if (rdynome === 'readonly'){
            var lblnome2 = $("#Nome").find('#valor_remover').val();
            lblnome2 = lblnome2.trim();
            value.attr('placeholder',lblnome2); 
            $( "#lbl-nome" ).hide();
            $( "#div-lbl-nome" ).show();
            $( "#lbl-nome2" ).text('Há um nome  (' + lblnome2 +') cadastrado, caso queira inserir um novo nome deverá remover o existente');
            $( "#lbl-nome2" ).show();
       }else if (rdynome === 'null'){
       $( "#lbl-nome" ).show();
       $( "#lbl-nome2" ).hide();
       }

       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
    }

    else if (select === "Site") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr('type', 'url'); 
       value.attr(readonly,false);
       value.attr(rdysite,'true'); 
       value.unmask("9999 999999");
       
       $( "#inputcelular" ).hide();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).show();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       
       if (rdysite === 'readonly'){
            var lblsite2 = $("#Site").find('#valor_remover').val();
            lblsite2 = lblsite2.trim();
            value.attr('placeholder',lblsite2); 
            $( "#lbl-site" ).hide();
            $( "#div-lbl-site" ).show();
            $( "#lbl-site2" ).text('Há um endereço  (' + lblsite2 +') cadastrado, caso queira inserir um novo endereço deverá remover o existente');
            $( "#lbl-site2" ).show();
       }else if (rdysite === 'null'){
       $( "#lbl-site" ).show();
       $( "#lbl-site2" ).hide();
       }

       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
     
    }
    else if (select === "Skype") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr('type', 'url'); 
       value.attr(readonly,false);
       value.attr(rdyskype,'true');
       value.unmask("9999 999999");

       $( "#inputcelular" ).hide();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).show();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
              
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();

       if (rdyskype === 'readonly'){
            var lblskype2 = $("#Skype").find('#valor_remover').val();
            lblskype2 = lblskype2.trim();
            value.attr('placeholder',lblskype2); 
            $( "#lbl-skype" ).hide();
            $( "#div-lbl-skype" ).show();
            $( "#lbl-skype2" ).text('Há uma conta  (' + lblskype2 +') cadastrada, caso queira inserir uma nova conta deverá remover a existente');
            $( "#lbl-skype2" ).show();
       }else if (rdyskype === 'null'){
       $( "#lbl-skype" ).show();
       $( "#lbl-skype2" ).hide();
       }

       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
      
    }
    else if (select === "Telefone") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr(readonly,'true');
       value.unmask("9999 999999");
       
       $( "#inputcelular" ).show();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).hide();

       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
     
    }
     else if (select === "Telefone (0800)") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass('telefonefree');
       value.attr(readonly,'true');
       //value.attr('name', 'telefonefree'); 
       //$(".telefonefree").mask("9999 999999"); 

       $( "#inputcelular" ).hide();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtwitter" ).hide();
       $( "#inputtelefonefree" ).show();
       
       if (readonly === 'readonly'){
       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).show();
       }else if (readonly === 'null'){
       $( "#lbl-telefone" ).show();
       $( "#lbl-telefone2" ).hide();
       }
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       $( "#lbl-twitter" ).hide();
       $( "#lbl-twitter2" ).hide();
     
    }
    else if (select === "Twitter") {
       value.removeClass();
       value.addClass("form-control")
       value.addClass(replace);
       value.attr('type', 'url');
       value.attr(readonly,false);
       value.attr(rdytwitter,'true');
       value.unmask("9999 999999");

       $( "#inputcelular" ).hide();

       $( "#inputemail" ).hide();
       $( "#inputfacebook" ).hide();
       $( "#inputfax" ).hide();
       $( "#inputgoogleplus" ).hide();
       $( "#inputnome" ).hide();
       $( "#inputsite" ).hide();
       $( "#inputskype" ).hide();
       $( "#inputtelefone" ).hide();
       $( "#inputtwitter" ).show();
       $( "#inputtelefonefree" ).hide();

       $( "#lbl-telefone" ).hide();
       $( "#lbl-telefone2" ).hide();
       $( "#lbl-telefonefree" ).hide();
       $( "#lbl-email" ).hide();
       $( "#lbl-email2" ).hide();
       $( "#lbl-facebook" ).hide();
       $( "#lbl-facebook2" ).hide();
       $( "#lbl-goplus" ).hide();
       $( "#lbl-googleplus2" ).hide();
       $( "#lbl-nome" ).hide();
       $( "#lbl-nome2" ).hide();
       $( "#lbl-site" ).hide();
       $( "#lbl-site2" ).hide();
       $( "#lbl-skype" ).hide();
       $( "#lbl-skype2" ).hide();
       
       if (rdytwitter === 'readonly'){
            var lbltwitter2 = $("#Twitter").find('#valor_remover').val();
            lbltwitter2 = lbltwitter2.trim();
            value.attr('placeholder',lbltwitter2); 
       $( "#lbl-twitter" ).hide();
       $( "#div-lbl-twitter" ).show();
       $( "#lbl-twitter2" ).text('Há uma conta  (' + lbltwitter2 +') cadastrada, caso queira inserir uma nova conta deverá remover a existente');
       $( "#lbl-twitter2" ).show();
       $( ".help-contato-tw").hide();
       }else if (rdytwitter === 'null'){
       $( "#lbl-twitter" ).show();
       $( "#lbl-twitter2" ).hide();
       $( ".help-contato-tw").show();
       }

    }
    else {
        value.addClass("form-control")
        value.removeClass();
        value.unmask();
    }
});

    $('#form-contato').bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
             Nome: {
                message: 'Nome não é valido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 6,
                        max: 30,
                        message: 'Seu nome completo contendo de 6 à 8 caracteres.'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z]/,
                        message: 'Remova caracteres inválidos'
                    }
                }
            },
            Email: {
                validators: {
                    notEmpty: {
                        message: 'Campo email não pode estar vazio'
                    },
                    emailAddress: {
                        message: 'Insira um número válido'
                    }
                }
            },
            celular: {
                message: 'Este número não é válido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 14,
                        max: 15,
                        message: 'Número inválido, não deve conter menos 14 caracteres.'
                    },
                    Celular: {
                        message: 'Remova caracteres inválidos'

                    }
                }
            },

            Skype: {
                message: 'Skype não é válido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 5,
                        max: 35,
                        message: 'Skype inválido, não deve conter menos 5 caracteres.'
                    },
                    Celular: {
                        message: 'Remova caracteres inválidos'

                    }
                }
            },

            telefonefree: {
                message: 'Skype não é válido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 5,
                        max: 35,
                        message: 'Skype inválido, não deve conter menos 5 caracteres.'
                    },
                    Celular: {
                        message: 'Remova caracteres inválidos'

                    }
                }
            },
            Facebook: {
                message: 'Facebook valido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 16,
                        max: 150,
                        message: 'Inserir usuário após endereço http://www.facebook.com.br/USUÁRIO'
                    },
                    regexp: {
                        regexp: /(?:(?:http|https):\/\/)?(?:www.)?facebook.com\//
                        ,
                        message: 'Endereço de facebook não válido.'
                    }
                }
            },

            Twitter: {
                message: 'Nome não é valido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 15,
                        max: 50,
                        message: 'Inserir usuário após endereço http://www.twitter.com/USUÁRIO'
                    },
                    regexp: {
                        regexp: /(?:(?:http|https):\/\/)?(?:www.)?twitter.com\//
                        ,
                        message: 'Endereço do Twitter não válido.'
                    }
                }
            },
            googleplus: {
                message: 'Gplus não é valido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 19,
                        max: 50,
                        message: 'Inserir usuário após endereço http://plus.google.com/USUÁRIO'
                    },
                    regexp: {
                        regexp: /(?:(?:http|https):\/\/)?(?:www.)?plus.google.com\//
                        ,
                        message: 'Endereço do Google Plus não válido.'
                    }
                }
            },

            Site: {
                message: 'Site não é valido',
                validators: {
                    notEmpty: {
                        message: 'Este campo não pode estar vazio'
                    },
                    stringLength: {
                        min: 4,
                        max: 50,
                        message: 'sdfd'
                    },
                    regexp: {
                        regexp: /^[\/\/:a-zA-Z0-9\-\.]+\.(com|org|gov|me|io|net|mil|edu)/ 
                        ,
                        message: 'Endereço site não válido.'
                    }
                }
            },



           
        }
    })
    .on('success.form.bv', function(e) {
            e.preventDefault();

            var select = $('option:selected', this).text();
            select = select.trim();
            
            if (select === "Celular Claro") {
            var valorinput = "#inputcelular";
            }else if(select === "Celular Nextel") {
            var valorinput = "#inputcelular";
            }else if(select === "Celular Oi") {
            var valorinput = "#inputcelular";
            }else if(select === "Celular Outros") {
            var valorinput = "#inputcelular";
            }else if(select === "Celular TIM") {
            var valorinput = "#inputcelular";
            }else if(select === "Celular Vivo") {
            var valorinput = "#inputcelular";
            }else if(select === "Email") {
            var valorinput = "#inputemail";
            }else if (select === "Facebook") {
            var valorinput = "#inputfacebook";
            }else if (select === "Fax") {
            var valorinput = "#inputcelular";
            }else if (select === "Google-Plus") {
            var valorinput = "#inputgoogleplus";
            }else if (select === "Nome") {
            var valorinput = "#inputnome";
            }else if (select === "Site") {
            var valorinput = "#inputsite";
            }else if (select === "Skype") {
            var valorinput = "#inputskype";
            }else if (select === "Telefone") {
            var valorinput = "#inputcelular";
            }else if (select === "Telefone (0800)") {
            var valorinput = "#inputtelefonefree";
            }else if (select === "Twitter") {
            var valorinput = "#inputtwitter";
            }

            $.ajax({
            url: window.location.href + '/new',
            type: "POST",
            data: {valor: $(valorinput).find('#valor').val(), tipo_contato: $(this).find('#tipo_contato').val()},
                    dataType: "html"
                }).done(function(msg) {
                    if (msg !== 'success' && msg === 'failure')
                        alert('Não foi possivel inserir esse contato.');
                    else if (msg !== 'success'){
                       //alert(msg);
                    $("#lbl-fc-user").text(msg);
                    $(".alert-danger").show();
                    }else {
                       $("#lista-contatos").load("contatos-lista");
                       $("#msg_add_cont").hide();

                    }
                }).fail(function(jqXHR, textStatus) {
                    alert("Request failed: " + textStatus);
                });
        });

//caso o submit seja acionado pela tecla enter.
$(document).keypress(function(e){
  if(e.wich == 13 || e.keyCode == 13){
    $( ".new-contacts" ).fadeOut(1000); 
    $( ".col-md-4l").hide();
  }
}); 

$("#cancelar,#btn-submit,.remover-contato-modal-lista").live('click focus', function() {                 
  $( ".new-contacts" ).fadeOut(1000); 
  $( ".col-md-4l").hide();
});

function mascara(o,f){
  v_obj=o
  v_fun=f
  setTimeout("execmascara()",1)
}
function execmascara(){
  v_obj.value=v_fun(v_obj.value)
}
function mtel(v){
  v=v.replace(/\D/g,"");
  v=v.replace(/^(\d{2})(\d)/g,"($1) $2");
  v=v.replace(/(\d)(\d{4})$/,"$1-$2");
  return v;
}
function mtelfree(v){
  v=v.replace(/\D/g,"");
  v=v.replace(/^(\d{4})(\d)/g,"$1 $2");
 // v=v.replace(/(\d)(\d{4})$/,"$1-$2");
  return v;
}
function id( el ){
  return document.getElementById( el ); 
}

window.onload = function(){
  id('valor').onkeyup = function(){
    mascara( this, mtel );
  }
}
$(".telefonefree").live("keypress",function(){
  mascara( this, mtelfree );
});