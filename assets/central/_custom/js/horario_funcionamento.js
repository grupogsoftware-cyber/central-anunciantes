/*inicio masck data timepicker*/
var ids = ".settimepicker ,#input-hora-entrada, #input-intervalo-entrada, #input-entervalo-saida, #input-hora-saida, #ter-input-hora-entrada, #ter-input-intervalo-entrada, #ter-input-intervalo-saida, #ter-input-hora-saida, #qua-input-hora-entrada, #qua-input-intervalo-entrada, #qua-input-intervalo-saida, #qua-input-hora-saida, #qui-input-hora-entrada, #qui-input-intervalo-entrada, #qui-input-intervalo-saida, #qui-input-hora-saida, #sex-input-hora-entrada, #sex-input-intervalo-entrada, #sex-input-intervalo-saida, #sex-input-hora-saida, #sab-input-hora-entrada, #sab-input-intervalo-entrada, #sab-input-intervalo-saida, #sab-input-hora-saida, #dom-input-hora-entrada, #dom-input-intervalo-entrada, #dom-input-intervalo-saida, #dom-input-hora-saida"

$(ids).timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
/*fim - masck data timepicker*/

$('.check-dom').on('click',function() {
  $('.exclamation-dom').fadeOut(400); 
  $('.dom_hora').attr('readonly',false);
  $('.dom_hora').removeAttr('placeholder');
  $('.dom_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-seg').on('click',function() {
  $('.exclamation-seg').fadeOut(400); 
  $('.seg_hora').attr('readonly',false);
  $('.seg_hora').removeAttr('placeholder');
  $('.seg_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-ter').on('click',function() {
  $('.exclamation-ter').fadeOut(400); 
  $('.ter_hora').attr('readonly',false);
  $('.ter_hora').removeAttr('placeholder');
  $('.ter_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-qua').on('click',function() {
  $('.exclamation-qua').fadeOut(400); 
  $('.qua_hora').attr('readonly',false);
  $('.qua_hora').removeAttr('placeholder');
  $('.qua_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-qui').on('click',function() {
  $('.exclamation-qui').fadeOut(400); 
  $('.qui_hora').attr('readonly',false);
  $('.qui_hora').removeAttr('placeholder');
  $('.qui_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-sex').on('click',function() {
  $('.exclamation-sex').fadeOut(400); 
  $('.sex_hora').attr('readonly',false);
  $('.sex_hora').removeAttr('placeholder');
  $('.sex_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});
$('.check-sab').on('click',function() {
  $('.exclamation-sab').fadeOut(400); 
  $('.sab_hora').attr('readonly',false);
  $('.sab_hora').removeAttr('placeholder');
  $('.sab_hora').timepicker({
                showMeridian: false ,
                minuteStep: 5,
                showInputs: false,
                disableFocus: true
            }); 
});


$('.btn-timecancel').click(function(){
  location.reload();
});



$(".plus-intervalo-dom").click(function(){
  $(".intervalo-dom").show();
  $(".btn-intervalo-dom").hide();
  $(".btn-intervalo-remove-dom").show();
});
$(".minus-intervalo-dom").click(function(){
  $(".intervalo-dom").hide();
  $(".btn-intervalo-dom").show();
  $(".btn-intervalo-remove-dom").hide();
});

$(".plus-intervalo-seg").click(function(){
  $(".intervalo-seg").show();
  $(".btn-intervalo-seg").hide();
  $(".btn-intervalo-remove-seg").show();
});
$(".minus-intervalo-seg").click(function(){
  $(".intervalo-seg").hide();
  $(".btn-intervalo-seg").show();
  $(".btn-intervalo-remove-seg").hide();
});

$(".plus-intervalo-ter").click(function(){
  $(".intervalo-ter").show();
  $(".btn-intervalo-ter").hide();
  $(".btn-intervalo-remove-ter").show();
});
$(".minus-intervalo-ter").click(function(){
  $(".intervalo-ter").hide();
  $(".btn-intervalo-ter").show();
  $(".btn-intervalo-remove-ter").hide();
});

$(".plus-intervalo-qua").click(function(){
  $(".intervalo-qua").show();
  $(".btn-intervalo-qua").hide();
  $(".btn-intervalo-remove-qua").show();
});
$(".minus-intervalo-qua").click(function(){
  $(".intervalo-qua").hide();
  $(".btn-intervalo-qua").show();
  $(".btn-intervalo-remove-qua").hide();
});

$(".plus-intervalo-qui").click(function(){
  $(".intervalo-qui").show();
  $(".btn-intervalo-qui").hide();
  $(".btn-intervalo-remove-qui").show();
});
$(".minus-intervalo-qui").click(function(){
  $(".intervalo-qui").hide();
  $(".btn-intervalo-qui").show();
  $(".btn-intervalo-remove-qui").hide();
});

$(".plus-intervalo-sex").click(function(){
  $(".intervalo-sex").show();
  $(".btn-intervalo-sex").hide();
  $(".btn-intervalo-remove-sex").show();
});
$(".minus-intervalo-sex").click(function(){
  $(".intervalo-sex").hide();
  $(".btn-intervalo-sex").show();
  $(".btn-intervalo-remove-sex").hide();
});

$(".plus-intervalo-sab").click(function(){
  $(".intervalo-sab").show();
  $(".btn-intervalo-sab").hide();
  $(".btn-intervalo-remove-sab").show();
});
$(".minus-intervalo-sab").click(function(){
  $(".intervalo-sab").hide();
  $(".btn-intervalo-sab").show();
  $(".btn-intervalo-remove-sab").hide();
});



   var val_dom = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.dom" ).text();
       if (val_dom == 1 ){
            $(".check-dom").attr("checked",true);   
       }
   var val_seg = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.seg" ).text();
       if (val_seg == 2){
           $(".check-seg").attr("checked",true);   
       }
   var val_ter = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.ter" ).text();
       if (val_ter == 3){
           $(".check-ter").attr("checked",true);   
       }
   var val_qua = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.qua" ).text();
       if (val_qua == 4 ){
           $(".check-qua").attr("checked",true);   
       }
   var val_qui = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.qui" ).text();
       if (val_qui == 5 ){
           $(".check-qui").attr("checked",true);   
       }
   var val_sex = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.sex" ).text();
       if (val_sex == 6 ){
           $(".check-sex").attr("checked",true);   
       }
   var val_sab = $( ".container-horafuncionamento .chk-day .note-check  " ).find( "li.sab" ).text();
       if (val_sab == 7 ){
           $(".check-sab").attr("checked",true);   
       }


