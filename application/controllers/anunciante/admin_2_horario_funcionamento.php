<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_2_horario_funcionamento extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('VitrineModel', '', TRUE);        
        $this->load->model('Admin2horafuncionamenModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
     
        $this->template->title('Horário de Funcionamento');       
        $this->template->set_css('bootstrap.min', 'assets/central/plugins/bootstrap/css/');
        $this->template->set_css('timepicker', 'assets/central/plugins/bootstrap-timepicker/compiled/');
        $this->template->set_css('horario-funcionamento-v1', 'assets/central/_custom/css/');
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
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_dom , $hora1, $hora2, $hora3, $hora4, 'dom');
            } 
            $chk_seg = $this->input->post('chk-seg');
            if ($chk_seg == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('seg-hora1');              
                   $hora2 =  $this->input->post('seg-hora2');
                   $hora3 =  $this->input->post('seg-hora3');
                   $hora4 =  $this->input->post('seg-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_seg , $hora1, $hora2, $hora3, $hora4, 'seg');
            }
            $chk_ter = $this->input->post('chk-ter');
            if ($chk_ter == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('ter-hora1');              
                   $hora2 =  $this->input->post('ter-hora2');
                   $hora3 =  $this->input->post('ter-hora3');
                   $hora4 =  $this->input->post('ter-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_ter , $hora1, $hora2, $hora3, $hora4, 'ter');
            }
            $chk_qua = $this->input->post('chk-qua');
            if ($chk_qua == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('qua-hora1');              
                   $hora2 =  $this->input->post('qua-hora2');
                   $hora3 =  $this->input->post('qua-hora3');
                   $hora4 =  $this->input->post('qua-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_qua , $hora1, $hora2, $hora3, $hora4, 'qua');
            }
            $chk_qui = $this->input->post('chk-qui');
            if ($chk_qui == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('qui-hora1');              
                   $hora2 =  $this->input->post('qui-hora2');
                   $hora3 =  $this->input->post('qui-hora3');
                   $hora4 =  $this->input->post('qui-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_qui , $hora1, $hora2, $hora3, $hora4, 'qui');
            }
            $chk_sex = $this->input->post('chk-sex');
            if ($chk_sex == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('sex-hora1');              
                   $hora2 =  $this->input->post('sex-hora2');
                   $hora3 =  $this->input->post('sex-hora3');
                   $hora4 =  $this->input->post('sex-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_sex , $hora1, $hora2, $hora3, $hora4, 'sex');
            }
            $chk_sab = $this->input->post('chk-sab');

            if ($chk_sab == 1 ){
              $id_vitrine = $this->VitrineModel->vitrine_id();
                   $hora1 =  $this->input->post('sab-hora1');              
                   $hora2 =  $this->input->post('sab-hora2');
                   $hora3 =  $this->input->post('sab-hora3');
                   $hora4 =  $this->input->post('sab-hora4');
              $result = $this->Admin2horafuncionamenModel->horario_set($id_vitrine ,$chk_sab , $hora1, $hora2, $hora3, $hora4, 'sab');
            }
      }

      $ret_tb_horario = $this->Admin2horafuncionamenModel->get_horario();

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
        $this->template->set_javascript('horario_funcionamento', 'assets/central/_custom/js/');
        $this->template->set_layout('centralanunciante')->build('admin_2_horario_funcionamento',$data);        
    }
}