<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Central extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('CategoriaModel', '', TRUE);
        $this->load->model('VitrineModel', '', TRUE);
        $this->load->model('ContatoModel', '', TRUE);
        $this->load->model('FormaPagamentoModel', '', TRUE);
        $this->load->model('GaleriaModel', '', TRUE);
        $this->load->model('LogotipoModel', '', TRUE);
        $this->load->model('ImgcapaModel', '', TRUE);
        $this->load->model('HorariofuncionamentoModel', '', TRUE);


        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
        $this->template->title("Central");
       $this->template->set_layout('centralanunciante')->build('central-home');
    }

    public function galeria() {
        $this->template->title('Galeria de fotos');
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('base-galeria', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('bootstrap-tagsinput.min', 'assets/central/plugins/bootstrap-tagsinput-master/dist/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_css('bootstrap-tagsinput', 'assets/central/plugins/bootstrap-tagsinput-master/dist/'); // tag input css
        $this->template->set_layout('centralanunciante')->build('galeria-fotos');
    }

    public function galeria_lista() {
        $anunciante_id = $this->get_user_data('anunciante_id');
        $this->template->title("Dados Iniciais");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('base-galeria', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('bootstrap-tagsinput.min', 'assets/central/plugins/bootstrap-tagsinput-master/dist/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_css('bootstrap-tagsinput', 'assets/central/plugins/bootstrap-tagsinput-master/dist/'); // tag input css
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_layout_load('centralanunciante')->build('galeriaft');
    }

     public function horario_de_funcionamento() {
        //header("Content-Type: text/html;  charset=UTF-8",true); 
        $this->template->title('Horário de Funcionamento');       
        $this->template->set_css('bootstrap.min', 'assets/central/plugins/bootstrap/css/');
        $this->template->set_css('timepicker', 'assets/central/plugins/bootstrap-timepicker/compiled/');
        $this->template->set_css('horario', 'assets/central/css/');
        $this->template->set_javascript('bootstrap.min', 'assets/central/plugins/bootstrap/js/');
        $this->template->set_javascript('bootstrap-timepicker', 'assets/central/plugins/bootstrap-timepicker/js/');

        

      if ($this->input->is_post() ) {           
           
            $chk_dom = $this->input->post('chk-dom');
            if ($chk_dom == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('dom-hora1');              
                   $hora2 =  $this->input->post('dom-hora2');
                   $hora3 =  $this->input->post('dom-hora3');
                   $hora4 =  $this->input->post('dom-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_dom , $hora1, $hora2, $hora3, $hora4, 'dom');
            } 
            $chk_seg = $this->input->post('chk-seg');
            if ($chk_seg == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('seg-hora1');              
                   $hora2 =  $this->input->post('seg-hora2');
                   $hora3 =  $this->input->post('seg-hora3');
                   $hora4 =  $this->input->post('seg-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_seg , $hora1, $hora2, $hora3, $hora4, 'seg');
            }
            $chk_ter = $this->input->post('chk-ter');
            if ($chk_ter == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('ter-hora1');              
                   $hora2 =  $this->input->post('ter-hora2');
                   $hora3 =  $this->input->post('ter-hora3');
                   $hora4 =  $this->input->post('ter-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_ter , $hora1, $hora2, $hora3, $hora4, 'ter');
            }
            $chk_qua = $this->input->post('chk-qua');
            if ($chk_qua == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('qua-hora1');              
                   $hora2 =  $this->input->post('qua-hora2');
                   $hora3 =  $this->input->post('qua-hora3');
                   $hora4 =  $this->input->post('qua-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_qua , $hora1, $hora2, $hora3, $hora4, 'qua');
            }
            $chk_qui = $this->input->post('chk-qui');
            if ($chk_qui == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('qui-hora1');              
                   $hora2 =  $this->input->post('qui-hora2');
                   $hora3 =  $this->input->post('qui-hora3');
                   $hora4 =  $this->input->post('qui-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_qui , $hora1, $hora2, $hora3, $hora4, 'qui');
            }
            $chk_sex = $this->input->post('chk-sex');
            if ($chk_sex == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('sex-hora1');              
                   $hora2 =  $this->input->post('sex-hora2');
                   $hora3 =  $this->input->post('sex-hora3');
                   $hora4 =  $this->input->post('sex-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_sex , $hora1, $hora2, $hora3, $hora4, 'sex');
            }
            $chk_sab = $this->input->post('chk-sab');

            if ($chk_sab == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('sab-hora1');              
                   $hora2 =  $this->input->post('sab-hora2');
                   $hora3 =  $this->input->post('sab-hora3');
                   $hora4 =  $this->input->post('sab-hora4');
              $result = $this->HorariofuncionamentoModel->horario_set($id_vitrine ,$chk_sab , $hora1, $hora2, $hora3, $hora4, 'sab');
            }           

      }

      $ret_tb_horario = $this->HorariofuncionamentoModel->get_horario();

            $_dom = $ret_tb_horario[0]['dom'];
            $_dom_hora_1 = $ret_tb_horario[0]['dom_hora_1'];
            $_dom_hora_2 = $ret_tb_horario[0]['dom_hora_2'];
            $_dom_hora_3 = $ret_tb_horario[0]['dom_hora_3'];
            $_dom_hora_4 = $ret_tb_horario[0]['dom_hora_4'];

            $_seg = $ret_tb_horario[0]['seg'];
            $_seg_hora_1 = $ret_tb_horario[0]['seg_hora_1'];
            $_seg_hora_2 = $ret_tb_horario[0]['seg_hora_2'];
            $_seg_hora_3 = $ret_tb_horario[0]['seg_hora_3'];
            $_seg_hora_4 = $ret_tb_horario[0]['seg_hora_4'];

            $_ter = $ret_tb_horario[0]['ter'];
            $_ter_hora_1 = $ret_tb_horario[0]['ter_hora_1'];
            $_ter_hora_2 = $ret_tb_horario[0]['ter_hora_2'];
            $_ter_hora_3 = $ret_tb_horario[0]['ter_hora_3'];
            $_ter_hora_4 = $ret_tb_horario[0]['ter_hora_4'];
            
            $_qua = $ret_tb_horario[0]['qua'];
            $_qua_hora_1 = $ret_tb_horario[0]['qua_hora_1'];
            $_qua_hora_2 = $ret_tb_horario[0]['qua_hora_2'];
            $_qua_hora_3 = $ret_tb_horario[0]['qua_hora_3'];
            $_qua_hora_4 = $ret_tb_horario[0]['qua_hora_4'];

            $_qui = $ret_tb_horario[0]['qui'];
            $_qui_hora_1 = $ret_tb_horario[0]['qui_hora_1'];
            $_qui_hora_2 = $ret_tb_horario[0]['qui_hora_2'];
            $_qui_hora_3 = $ret_tb_horario[0]['qui_hora_3'];
            $_qui_hora_4 = $ret_tb_horario[0]['qui_hora_4'];

            $_sex = $ret_tb_horario[0]['sex'];
            $_sex_hora_1 = $ret_tb_horario[0]['sex_hora_1'];
            $_sex_hora_2 = $ret_tb_horario[0]['sex_hora_2'];
            $_sex_hora_3 = $ret_tb_horario[0]['sex_hora_3'];
            $_sex_hora_4 = $ret_tb_horario[0]['sex_hora_4'];

            $_sab = $ret_tb_horario[0]['sab'];
            $_sab_hora_1 = $ret_tb_horario[0]['sab_hora_1'];
            $_sab_hora_2 = $ret_tb_horario[0]['sab_hora_2'];
            $_sab_hora_3 = $ret_tb_horario[0]['sab_hora_3'];
            $_sab_hora_4 = $ret_tb_horario[0]['sab_hora_4'];

            
            
            $data = array(
                           '_dom_hora_1'=> $_dom_hora_1
                           ,'_dom_hora_2'=> $_dom_hora_2 
                           ,'_dom_hora_3'=> $_dom_hora_3 
                           ,'_dom_hora_4'=> $_dom_hora_4

                           ,'_seg_hora_1'=> $_seg_hora_1
                           ,'_seg_hora_2'=> $_seg_hora_2 
                           ,'_seg_hora_3'=> $_seg_hora_3 
                           ,'_seg_hora_4'=> $_seg_hora_4  

                           ,'_ter_hora_1'=> $_ter_hora_1
                           ,'_ter_hora_2'=> $_ter_hora_2 
                           ,'_ter_hora_3'=> $_ter_hora_3 
                           ,'_ter_hora_4'=> $_ter_hora_4 

                           ,'_qua_hora_1'=> $_qua_hora_1
                           ,'_qua_hora_2'=> $_qua_hora_2 
                           ,'_qua_hora_3'=> $_qua_hora_3 
                           ,'_qua_hora_4'=> $_qua_hora_4

                           ,'_qui_hora_1'=> $_qui_hora_1
                           ,'_qui_hora_2'=> $_qui_hora_2 
                           ,'_qui_hora_3'=> $_qui_hora_3 
                           ,'_qui_hora_4'=> $_qui_hora_4  

                           ,'_sex_hora_1'=> $_sex_hora_1
                           ,'_sex_hora_2'=> $_sex_hora_2 
                           ,'_sex_hora_3'=> $_sex_hora_3 
                           ,'_sex_hora_4'=> $_sex_hora_4

                           ,'_sab_hora_1'=> $_sab_hora_1
                           ,'_sab_hora_2'=> $_sab_hora_2 
                           ,'_sab_hora_3'=> $_sab_hora_3 
                           ,'_sab_hora_4'=> $_sab_hora_4  
                           ,'_dom'=>$_dom
                           ,'_seg'=>$_seg
                           ,'_ter'=>$_ter
                           ,'_qua'=>$_qua
                           ,'_qui'=>$_qui
                           ,'_sex'=>$_sex
                           ,'_sab'=>$_sab



            );  


        $this->template->set_javascript('horario', 'assets/central/scripts/');
        $this->template->set_layout('centralanunciante')->build('horario-funcionamento',$data);
        
    }

     public function horario_de_funcionamentoOLD() {
        $this->template->title('Horario de Funcionamento');       
        $this->template->set_css('bootstrap.min', 'assets/central/plugins/bootstrap/css/');
        $this->template->set_css('timepicker', 'assets/central/plugins/bootstrap-timepicker/compiled/');
        $this->template->set_javascript('bootstrap.min', 'assets/central/plugins/bootstrap/js/');
        $this->template->set_javascript('bootstrap-timepicker', 'assets/central/plugins/bootstrap-timepicker/js/');
           
        

      //  if ($this->input->is_post() && $this->form_validation->run('informacao_vitrine')) {
            
            //SEGUNDA            
              $chk_seg = $this->input->post('chk-seg');
            if ($chk_seg == 2 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $seg_hora_entrada = $this->input->post('seg-hora-entrada');
              $seg_intervalo_entrada = $this->input->post('seg-intervalo-entrada');
              $seg_intervalo_saida = $this->input->post('seg-intervalo-saida');
              $seg_hora_saida = $this->input->post('seg-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($id_vitrine ,$chk_seg ,$seg_hora_entrada, $seg_intervalo_entrada, $seg_intervalo_saida, $seg_hora_saida);

             

            }

            //TERÃ‡A
            $chk_ter = $this->input->post('chk-ter');
            if ($chk_ter == 3 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $ter_hora_entrada = $this->input->post('ter-hora-entrada');
              $ter_intervalo_Entrada = $this->input->post('ter-intervalo-entrada');
              $ter_intervalo_saida = $this->input->post('ter-intervalo-saida');
              $ter_hora_saida = $this->input->post('ter-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_ter ,$ter_hora_entrada, $ter_intervalo_entrada, $ter_intervalo_saida, $ter_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }
            }
              
            //QUARTA
            $chk_qua = $this->input->post('chk-qua');
            if ($chk_qua == 4 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $qua_hora_entrada = $this->input->post('qua-hora-entrada');
              $qua_intervalo_Entrada = $this->input->post('qua-intervalo-entrada');
              $qua_intervalo_saida = $this->input->post('qua-intervalo-saida');
              $qua_hora_saida = $this->input->post('qua-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_qua ,$qua_hora_entrada, $qua_intervalo_entrada, $qua_intervalo_saida, $qua_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }
            }

             //QUINTA
            
            $chk_qui = $this->input->post('chk-qui');
            if ($chk_qui == 5 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $qui_hora_entrada = $this->input->post('qui-hora-entrada');
              $qui_intervalo_Entrada = $this->input->post('qui-intervalo-entrada');
              $qui_intervalo_saida = $this->input->post('qui-intervalo-saida');
              $qui_hora_saida = $this->input->post('qui-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_qui ,$qui_hora_entrada, $qui_intervalo_entrada, $qui_intervalo_saida, $qui_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }
            }

            //SEXTA
            $chk_sex = $this->input->post('chk-sex');
            if ($chk_sex == 5 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $sex_hora_entrada = $this->input->post('sex-hora-entrada');
              $sex_intervalo_Entrada = $this->input->post('sex-intervalo-entrada');
              $sex_intervalo_saida = $this->input->post('sex-intervalo-saida');
              $sex_hora_saida = $this->input->post('sex-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_sex ,$sex_hora_entrada, $sex_intervalo_entrada, $sex_intervalo_saida, $sex_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }

            }

            //SABADO
            $chk_sab = $this->input->post('chk-sab');
            if ($chk_sab == 6 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $sab_hora_entrada = $this->input->post('sab-hora-entrada');
              $sab_intervalo_Entrada = $this->input->post('sab-intervalo-entrada');
              $sab_intervalo_saida = $this->input->post('sab-intervalo-saida');
              $sab_hora_saida = $this->input->post('sab-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_sab ,$sab_hora_entrada, $sab_intervalo_entrada, $sab_intervalo_saida, $sab_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }
            }

            //DOMINGO
            $chk_dom = $this->input->post('chk-dom'); 
            if ($chk_dom == 6 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
              $dom_hora_entrada = $this->input->post('dom-hora-entrada');
              $dom_intervalo_Entrada = $this->input->post('dom-intervalo-entrada');
              $dom_intervalo_saida = $this->input->post('dom-intervalo-saida');
              $dom_hora_saida = $this->input->post('dom-hora-saida');

              $result = $this->HorariofuncionamentoModel->inserir_hora_funcionamento($_vitrine_id ,$chk_dom ,$dom_hora_entrada, $dom_intervalo_entrada, $dom_intervalo_saida, $dom_hora_saida);

              if ($result == 'db_success_showcase_update') {
                  redirect('central/horario_de_funcionamento');
              } else {
                  $this->template->error(lang($result));
              }

            }

    


            /* DIA DA SEMANA = 1 -> DOMINGO               4 -> QUARTA-FEIRA      7 -> SÃBADO
                               2 -> SEGUNDA-FEIRA         5 -> QUINTA-FEIRA         
                               3 -> TERÃ‡A-FEIRA           6 -> SEXTA-FEIRA
                               */
        
        
        $semana = $this->HorariofuncionamentoModel->semana(1);
        $time_domingo = $this->HorariofuncionamentoModel->get_horarios();
            $semana = $this->HorariofuncionamentoModel->semana(2);
            $time_segunda = $this->HorariofuncionamentoModel->get_horarios();
        $semana = $this->HorariofuncionamentoModel->semana(3);
        $time_terca = $this->HorariofuncionamentoModel->get_horarios();
            $semana = $this->HorariofuncionamentoModel->semana(4);
            $time_quarta = $this->HorariofuncionamentoModel->get_horarios();
        $semana = $this->HorariofuncionamentoModel->semana(5);
        $time_quinta = $this->HorariofuncionamentoModel->get_horarios();
            $semana = $this->HorariofuncionamentoModel->semana(6);
            $time_sexta = $this->HorariofuncionamentoModel->get_horarios();
        $semana = $this->HorariofuncionamentoModel->semana(7);
        $time_sabado = $this->HorariofuncionamentoModel->get_horarios();


        if ($time_domingo == null){
            $time_domingo = 0;
            $label_ent1 = 'Entrada de:' ;   
            $label_int_ent1 = 'Intervalo de:' ;
            $label_int_fim1 = 'Intervalo atÃ©:' ;
            $label_fim1 = 'SaÃ­da:' ;    
        }else{$label_ent1 = '';
              $label_int_ent1 = '';
              $label_int_fim1 = '';
              $label_fim1 = '';  
             }
        
        if ($time_segunda == null){
            $time_segunda = 0;
            $label_ent2 = 'Entrada de:' ;   
            $label_int_ent2 = 'Intervalo de:' ;
            $label_int_fim2 = 'Intervalo atÃ©:' ;
            $label_fim2 = 'SaÃ­da:' ;
        }else{$label_ent2 = '';
              $label_int_ent2 = '';
              $label_int_fim2 = '';
              $label_fim2 = '';  
             }

         if ($time_terca == null){
            $time_terca = 0;
            $label_ent3 = 'Entrada de:' ;   
            $label_int_ent3 = 'Intervalo de:' ;
            $label_int_fim3 = 'Intervalo atÃ©:' ;
            $label_fim3 = 'SaÃ­da:' ;    
        }else{$label_ent3 = '';
              $label_int_ent3 = '';
              $label_int_fim3 = '';
              $label_fim3 = '';  
             }


         if ($time_quarta == null){
            $time_quarta = 0; 
            $label_ent4 = 'Entrada de:' ;   
            $label_int_ent4 = 'Intervalo de:' ;
            $label_int_fim4 = 'Intervalo atÃ©:' ;
            $label_fim4 = 'SaÃ­da:' ;       
        }else{$label_ent4 = '';
              $label_int_ent4 = '';
              $label_int_fim4 = '';
              $label_fim4 = '';  
             }

         if ($time_quinta == null){
            $time_quinta = 0; 
            $label_ent5 = 'Entrada de:' ;   
            $label_int_ent5 = 'Intervalo de:' ;
            $label_int_fim5 = 'Intervalo atÃ©:' ;
            $label_fim5 = 'SaÃ­da:' ;     
        }else{$label_ent5 = '';
              $label_int_ent5 = '';
              $label_int_fim5 = '';
              $label_fim5 = '';  
             }

         if ($time_sexta == null){
            $time_sexta = 0;  
            $label_ent6 = 'Entrada de:' ;   
            $label_int_ent6 = 'Intervalo de:' ;
            $label_int_fim6 = 'Intervalo atÃ©:' ;
            $label_fim6 = 'SaÃ­da:' ;       
        }else{$label_ent6 = '';
              $label_int_ent6 = '';
              $label_int_fim6 = '';
              $label_fim6 = '';  
             }

         if ($time_sabado == null){
            $time_sabado = 0;  
            $label_ent7 = 'Entrada de:' ;   
            $label_int_ent7 = 'Intervalo de:' ;
            $label_int_fim7 = 'Intervalo atÃ©:' ;
            $label_fim7 = 'SaÃ­da:' ;        
        }else{$label_ent7 = '';
              $label_int_ent7 = '';
              $label_int_fim7 = '';
              $label_fim7 = '';  
             }


        $data = array('time_domingo'=> $time_domingo,  
                      'time_segunda'=> $time_segunda,  
                      'time_terca' => $time_terca,
                      'time_quarta'=> $time_quarta,  
                      'time_quinta'=> $time_quinta,  
                      'time_sexta'=> $time_sexta,  
                      'time_sabado'=> $time_sabado, 

                      'label_ent1' => $label_ent1,
                      'label_int_ent1' => $label_int_ent1,
                      'label_int_fim1' => $label_int_fim1,
                      'label_fim1' => $label_fim1,

                      'label_ent2' => $label_ent2,
                      'label_int_ent2' => $label_int_ent2,
                      'label_int_fim2' => $label_int_fim2,
                      'label_fim2' => $label_fim2,

                      'label_ent3' => $label_ent3,
                      'label_int_ent3' => $label_int_ent3,
                      'label_int_fim3' => $label_int_fim3,
                      'label_fim3' => $label_fim3,

                      'label_ent4' => $label_ent4,
                      'label_int_ent4' => $label_int_ent4,
                      'label_int_fim4' => $label_int_fim4,
                      'label_fim4' => $label_fim4,

                      'label_ent5' => $label_ent5,
                      'label_int_ent5' => $label_int_ent5,
                      'label_int_fim5' => $label_int_fim5,
                      'label_fim5' => $label_fim5,

                      'label_ent6' => $label_ent6,
                      'label_int_ent6' => $label_int_ent6,
                      'label_int_fim6' => $label_int_fim6,
                      'label_fim6' => $label_fim6,

                      'label_ent7' => $label_ent7,
                      'label_int_ent7' => $label_int_ent7,
                      'label_int_fim7' => $label_int_fim7,
                      'label_fim7' => $label_fim7,

                      'vitrine_id' => $this->VitrineModel->vitrine_id());


        $this->template->set_javascript('horario', 'assets/central/scripts/');
        $this->template->set_layout('centralanunciante')->build('horario-funcionamento',$data);
        
    }

    public function logotipo() {
        $this->template->title('Logotipo');
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('base-logotipo', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_layout('centralanunciante')->build('logotipo');
    }

    public function imagens_de_capa() {
        $this->template->title('Imagem de capa');
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('base-img-capa', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_layout('centralanunciante')->build('imgcapa');
    }

    public function formas_de_pagamento() {
        $this->template->title("Central");
        $todos = $this->FormaPagamentoModel->listar_all();
        $cadastrados = $this->forma_pagamento_selecionadas();
        $data = array('forma_pagamentos' => $todos, 'selecionados' => $cadastrados);

        if ($this->input->is_post()) {
            $selecionados = $this->input->post('forma_pagamento');
            $selecionados = ($selecionados == null) ? array() : $selecionados;
            $deletar = array_diff($cadastrados, $selecionados);
            $inserir = array_diff($selecionados, $cadastrados);
            foreach ($inserir as $item) {
                $this->FormaPagamentoModel->inserir($this->VitrineModel->vitrine_id(), $item);
            }
            foreach ($deletar as $item) {
                $this->FormaPagamentoModel->remover($this->VitrineModel->vitrine_id(), $item);
            }
            redirect('central/formas_de_pagamento');
        } else {
            $this->template->set_layout('centralanunciante')->build('forma-pagamento', $data);
        }
    }

    private function forma_pagamento_selecionadas() {
        $this->template->set_css('portfolio', 'assets/central/css/pages/');
        $this->template->set_javascript('portfolio', 'assets/central/scripts/');
        $this->template->set_javascript('jquery.fancybox.pack', 'assets/central/plugins/fancybox/source/', true);
        $this->template->set_javascript('jquery.mixitup.min', 'assets/central/plugins/jquery-mixitup/', true);
        $selecionados = array();
        $result = $this->FormaPagamentoModel->listar($this->VitrineModel->vitrine_id(), 'forma_pagamento_id');
        foreach ($result as $forma_pagamento) {
            $selecionados[] = $forma_pagamento['forma_pagamento_id'];
        }
        return $selecionados;
    }

    public function parceiros() {
        $this->template->title("Parceiros");
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('base-parceiro', 'assets/central/plugins/galeria-dsu/js/');
//      $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_layout('centralanunciante')->build('parceiro');
    }

    public function videos() {
        $this->template->title("VÃ­deos");
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_javascript('videos', 'assets/central/scripts/');

        $data = array('videos' => $this->VitrineModel->videos());
        if ($this->input->is_post()) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $video_id = $this->input->post('id');
                $return = $resultado = $this->VitrineModel->remover_video($video_id);
                if ($return == 'db_success_video_delete') {
                    echo 'success';
                } else {
                    echo lang($return);
                }
            } else {
                $video_url = $this->input->post('video_url');
                $resultado = $this->VitrineModel->inserir_video($video_url);
                if ($resultado != 'db_success_video_insert') {
                    echo lang($resultado);
                } else {
                    echo 'success';
                }
            }
        } else {
            $this->template->set_layout('centralanunciante')->build('videos', $data);
        }
    }

    public function dados_iniciais() {
        $anunciante_id = $this->get_user_data('anunciante_id');

        $this->template->title("Dados Iniciais");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);

        //$vitrine = $this->VitrineModel->informacao();
        $vitrine = $this->VitrineModel->informacao_teste(); 

//echo ('</br>');echo ('</br>');echo ('</br>');echo ('</br>');echo ('</br>');echo ('</br>');echo ('informacao()');echo ('</br>');
//print_r($vitrine_1);
//echo ('</br>');echo ('</br>');echo ('informacao_teste');echo ('</br>');

//print_r($vitrine);

  

        $data = array('categorias' => $this->CategoriaModel->get_categorias(), 'vitrine' => $vitrine, 'vitrine_id' => $this->VitrineModel->vitrine_id());
   
  
        if ($this->input->is_post() && $this->form_validation->run('informacao_vitrine')) {

            $anunciante_id = $this->get_user_data('anunciante_id');
            $categoria_id = $this->input->post('subcategoria');
            $cidade_id = $this->input->post('cidade_id');
            $endereco = $this->input->post('endereco');
            $bairro = $this->input->post('bairro');
            $numero = $this->input->post('numero');
            $complemento = $this->input->post('complemento');
            $cep = $this->input->post('cep');
            $adulto = ($this->input->post('adulto') != null) ? 1 : 0;
            $exibir_endereco = ($this->input->post('visualizar_endereco') != null) ? 1 : 0;
            $descricao = $this->input->post('descricao');
            $titulo = $this->input->post('titulo');
            $result = $this->VitrineModel->inserir_informacao($anunciante_id, $categoria_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $adulto, $exibir_endereco, $descricao, $titulo);

            if ($result == 'db_success_showcase_update') {
                redirect('central/dados_iniciais');
            } else {
                $this->template->error(lang($result));
            }
        }

        //$this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_javascript('info-vitrine', 'assets/central/scripts/');
        $this->template->set_layout('centralanunciante')->build('informacoes-vitrine', $data);
    }

    public function dados_iniciais_lista() {
        $anunciante_id = $this->get_user_data('anunciante_id');
        $this->template->title("Dados Iniciais");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $vitrine = $this->VitrineModel->informacao();
        $data = array('categorias' => $this->CategoriaModel->get_categorias(), 'vitrine' => $vitrine, 'vitrine_id' => $this->VitrineModel->vitrine_id());
        if ($this->input->is_post() && $this->form_validation->run('informacao_vitrine')) {
            $anunciante_id = $this->get_user_data('anunciante_id');
            $categoria_id = $this->input->post('subcategoria');
            $cidade_id = $this->input->post('cidade_id');
            $endereco = $this->input->post('endereco');
            $bairro = $this->input->post('bairro');
            $numero = $this->input->post('numero');
            $complemento = $this->input->post('complemento');
            $cep = $this->input->post('cep');
            $adulto = ($this->input->post('adulto') != null) ? 1 : 0;
            $exibir_endereco = ($this->input->post('visualizar_endereco') != null) ? 1 : 0;
            $descricao = $this->input->post('descricao');
            $result = $this->VitrineModel->inserir_informacao($anunciante_id, $categoria_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $adulto, $exibir_endereco, $descricao);

            if ($result == 'db_success_showcase_update') {
                redirect('central/dados_iniciais');
            } else {
                $this->template->error(lang($result));
            }
        }
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->load->view('centralanunciante/dados_iniciais-lista', $data);
    }

    /**
     * @todo Description
     */
    public function preview() {
        $this->template->title("Preview");
        $vitrine = $this->VitrineModel->informacao();
        $url = '../'. string_to_url($vitrine['cidade']) . '/' . string_to_url($vitrine['sub_cat_nome']) . "/{$vitrine['uri']}";

        $this->template->set_layout('centralanunciante')->build('preview', array('url_completa' => $url));
    }

    public function publicar() {
        $this->template->title("Publicar");
        if ($this->input->is_post()) {
            $db_message = $this->VitrineModel->publicar();
            if ($db_message == 'db_success_publish_showcase') {
                redirect('central');
            }
            $this->template->error($db_message);
        }
        $this->template->set_layout('centralanunciante')->build('publicar');
    }

    public function contatos() {
        session_start("telefone");
        $this->template->title('Contatos Vitrine');
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
       
        if ($this->input->post() ) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $id_contato = $this->input->post('id');
                $id_anunciante = $this->get_user_data('anunciante_id');
                $return = $this->ContatoModel->contato_remover($id_contato, 1);
            } else if (end($segmentos) == 'new' ) {
                $tipo_contato_id = $this->input->post('tipo_contato');
                $valor = $this->input->post('valor');
                $dono_contato = 1;  // 0: Anunciante, 1: Vitrine

                $user = "true";

                if ($tipo_contato_id == 5 ){
                    $position_url = strpos($valor, "facebook.com/");
                    if ($position_url < 11){
                        $masc_url = 'http://www.';
                        $masc_url_full = substr($valor, $position_url, 50);
                        $masc_url_middle = substr($valor, $position_url, 13); 
                        $masc_url_user = substr($masc_url_full, 13);
                        $valor = $masc_url . $masc_url_middle . $masc_url_user ;
                        if ($masc_url_user == ""){
                            $user = "false";
                            $return = "error";
                            echo "URL incompleta, precisa informar usuário! ( facebook.com/USUÁRIO )";
                        }
                    }
                }

                if ($tipo_contato_id == 6 ){
                    $position_url = strpos($valor, "twitter.com/");
                    if ($position_url < 11){
                        $masc_url = 'http://www.';
                        $masc_url_full = substr($valor, $position_url, 50);
                        $masc_url_middle = substr($valor, $position_url, 12); 
                        $masc_url_user = substr($masc_url_full, 12);
                        $valor = $masc_url . $masc_url_middle . $masc_url_user ;
                        if ($masc_url_user == ""){
                            $user = "false";
                            $return = "error";
                            echo "URL incompleta, precisa informar usuário! ( twitter.com/USUÁRIO )";
                        }
                    }
                }

                if ($tipo_contato_id == 8 ){
                    $position_url = strpos($valor, "plus.google.com/");
                    if ($position_url < 7){
                        $masc_url = 'http://';
                        $masc_url_full = substr($valor, $position_url, 50);
                        $masc_url_middle = substr($valor, $position_url, 16); 
                        $masc_url_user = substr($masc_url_full, 16);
                        $valor = $masc_url . $masc_url_middle . $masc_url_user ;
                        if ($masc_url_user == ""){
                            $user = "false";
                            $return = "error";
                            echo "URL incompleta, precisa informar usuário! ( plus.google.com/USUÁRIO )";
                        }
                    }
                }

                if ($tipo_contato_id == 9 ){
                    $position_http = strpos($valor, "http");
                    $position_cpm = strpos($valor, "://");
                    $str_masc = substr($valor, $position_http, $position_cpm);

                        if ($position_http == 0 and $position_cpm == 4){
                            $masc_url_full = substr($valor, 0, 50);
                               $valor =  $masc_url_full ;
                        }
                        if ($position_cpm < 4){
                            $masc_url = 'http://';
                            $masc_url_full = substr($valor, 0, 50);
                               $valor = $masc_url . $masc_url_full ;
                        }
                        if ($str_masc <> "http" and $position_cpm < 4 and $position_http <> 0 ){
                            $masc_url = 'http://';
                            $masc_url_full = substr($valor, 0, 50);
                               $valor = $masc_url . $masc_url_full ;

                        }
                        
                         
                         
                }



                if ($user == 'true'){   
 
$testee = 2;

// vitrine_id()
                $return = $this->ContatoModel->contato_inserir($this->VitrineModel->vitrine_id(), $tipo_contato_id, $valor, $dono_contato);
                }  
            }
            
            if ($return === TRUE) {
                echo 'success';
            }
            else{
                 echo ($return == FALSE) ? 'failure' : lang($return);
            }


        } else {
            $contatos = $this->ContatoModel->contatos_by_vitrine($this->VitrineModel->vitrine_id());
            
            $tipos_icon = array(
                'Email' => 'fa-envelope',
                'Facebook' => 'fa-facebook',
                'Google-Plus' => 'fa-google-plus',
                'Nome' => 'fa-user',
                'Site' => 'fa-globe',
                'Youtube' => 'fa-youtube-play',
                'Skype' => 'fa-skype',
                'Fax' => 'fa-phone',
                'Telefone' => 'fa-phone',
                'Telefone (0800)' => 'fa-phone',
                'Twitter' => 'fa-twitter',
                'Celular TIM' => 'fa-mobile-phone',
                'Celular Oi' => 'fa-mobile-phone',
                'Celular Vivo' => 'fa-mobile-phone',
                'Celular Claro' => 'fa-mobile-phone',
                'Celular Nextel' => 'fa-mobile-phone',
                'Celular Outros' => 'fa-mobile-phone'
            );

            $qtdtelefone = $this->ContatoModel->qtd_telcontato2($this->VitrineModel->vitrine_id());
            $resqtdtela = count($qtdtelefone);
          
            if($resqtdtela >= 5){
                $valida_tel = array(
                    'readonly' => 'readonly' ,
                    'msg_alert' => 'Você excedeu a quantidade de números cadastrados' ,
                    'color_alert' => 'color:red;',
                    'display' => '',
                    'displaydiv'  => ''
                    //'btn-submit-color'  => 'default'
                    );
            }else{
                $valida_tel = array(
                    'readonly' => '' ,
                    'msg_alert' => 'Insira seu número.' ,
                    'color_alert' => '',
                    'display' => '',
                    'displaydiv'  => '',
                    //'btn-submit-color'  => 'green',
                    'contador' => $resqtdtela
                   // 'username' => $valida_username
                    );
            }

          
            $tipos = $this->ContatoModel->tipos_contato();
            $data = array('contatos' => $contatos, 'tipos' => $tipos, 'tipos_icon' => $tipos_icon, 'valida_tel' => $valida_tel);
            $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
            $this->template->set_javascript('contatos', 'assets/central/scripts/');
            $this->template->set_layout('centralanunciante')->build('contatos', $data);


        }
    }

    public function contatos_lista() {
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
         $this->template->set_javascript('contatos', 'assets/central/scripts/');
        if ($this->input->post() ) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $id_contato = $this->input->post('id');
                $id_anunciante = $this->get_user_data('anunciante_id');
                $return = $this->ContatoModel->contato_remover($id_contato, 1);
            }


        } else {
            $contatos = $this->ContatoModel->contatos_by_vitrine($this->VitrineModel->vitrine_id());
            $tipos_icon = array(
                'Email' => 'fa-envelope',
                'Facebook' => 'fa-facebook',
                'Google-Plus' => 'fa-google-plus',
                'Nome' => 'fa-user',
                'Site' => 'fa-globe',
                'Youtube' => 'fa-youtube-play',
                'Skype' => 'fa-skype',
                'Fax' => 'fa-phone',
                'Telefone' => 'fa-phone',
                'Telefone (0800)' => 'fa-phone',
                'Twitter' => 'fa-twitter',
                'Celular TIM' => 'fa-mobile-phone',
                'Celular Oi' => 'fa-mobile-phone',
                'Celular Vivo' => 'fa-mobile-phone',
                'Celular Claro' => 'fa-mobile-phone',
                'Celular Nextel' => 'fa-mobile-phone',
                'Celular Outros' => 'fa-mobile-phone'
            );

            $qtdtelefone = $this->ContatoModel->qtd_telcontato2($this->VitrineModel->vitrine_id());
            $resqtdtela = count($qtdtelefone);

            if($resqtdtela > 4){
                 $valida_tel = array(
                    'readonly' => 'readonly',
                    'username' => 'null' 
                    );
            }else {
               $valida_tel = array(
                    'readonly' => 'null'
                    //'username' => $valida_username 
                    );
            }

            $qtdcontato = $this->ContatoModel->qtd_contato($this->VitrineModel->vitrine_id());
            $resqtdcont = count($qtdcontato);

            //$qtdcontato = $qtdcontato[0]['tipo_contato_id'];
                       
            if($qtdcontato == 5){
                 $valida_contato = array(
                    'readonly' => 'readonly'
                    );
            }else {
               $valida_contato = array(
                    'readonly' => 'null' 
                    );
            }

            $tipos = $this->ContatoModel->tipos_contato();
            $data = array('contatos' => $contatos, 'tipos' => $tipos, 'tipos_icon' => $tipos_icon , 'valida_tel' => $valida_tel, 'valida_contato' => $valida_contato);
            $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
            $this->template->set_javascript('contatos', 'assets/central/scripts/');
            $this->load->view('centralanunciante/contatos-lista', $data);
            
        }
    }

}	