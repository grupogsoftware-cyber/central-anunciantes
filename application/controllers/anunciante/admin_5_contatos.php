<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_5_contatos extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('VitrineModel', '', TRUE);
        $this->load->model('Admin5ContatoModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }
    public function index() {
    }
    public function contatos() {
        session_start("telefone");
        $this->template->title('Contatos Vitrine');
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $this->template->set_css('contatos', 'assets/central/_custom/css/');

        if ($this->input->post() ) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $id_contato = $this->input->post('id');
                $id_anunciante = $this->get_user_data('anunciante_id');
                $return = $this->Admin5ContatoModel->contato_remover($id_contato, 1);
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
                $return = $this->Admin5ContatoModel->contato_inserir($this->VitrineModel->vitrine_id(), $tipo_contato_id, $valor, $dono_contato);
                }  
            }            
            if ($return === TRUE) {
                echo 'success';
            }
            else{
                 echo ($return == FALSE) ? 'failure' : lang($return);
            }
        } else {
            $contatos = $this->Admin5ContatoModel->contatos_by_vitrine($this->VitrineModel->vitrine_id());
            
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

            $qtdtelefone = $this->Admin5ContatoModel->qtd_telcontato2($this->VitrineModel->vitrine_id());
            $resqtdtela = count($qtdtelefone);
          
            if($resqtdtela >= 5){
                $valida_tel = array(
                    'readonly' => 'readonly' ,
                    'msg_alert' => 'Você excedeu a quantidade de números cadastrados' ,
                    'color_alert' => 'color:red;',
                    'display' => '',
                    'displaydiv'  => ''
                    );
            }else{
                $valida_tel = array(
                    'readonly' => '' ,
                    'msg_alert' => 'Insira seu número.' ,
                    'color_alert' => '',
                    'display' => '',
                    'displaydiv'  => '',
                    'contador' => $resqtdtela
                    );
            }
            $tipos = $this->Admin5ContatoModel->tipos_contato();
            $data = array('contatos' => $contatos, 'tipos' => $tipos, 'tipos_icon' => $tipos_icon, 'valida_tel' => $valida_tel);
            $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
            $this->template->set_javascript('admin_contatos', 'assets/central/_custom/js/');
            $this->template->set_layout('centralanunciante')->build('admin_5_contatos', $data);
        }
    }

    public function contatos_lista() {
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
         $this->template->set_javascript('admin_contatos', 'assets/central/_custom/js/');
        if ($this->input->post() ) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $id_contato = $this->input->post('id');
                $id_anunciante = $this->get_user_data('anunciante_id');
                $return = $this->Admin5ContatoModel->contato_remover($id_contato, 1);
            }
        } else {
            $contatos = $this->Admin5ContatoModel->contatos_by_vitrine($this->VitrineModel->vitrine_id());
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
            $qtdtelefone = $this->Admin5ContatoModel->qtd_telcontato2($this->VitrineModel->vitrine_id());
            $resqtdtela = count($qtdtelefone);
            if($resqtdtela > 4){
                 $valida_tel = array(
                    'readonly' => 'readonly',
                    'username' => 'null' 
                    );
            }else {
               $valida_tel = array(
                    'readonly' => 'null'
                    );
            }
            $qtdcontato = $this->Admin5ContatoModel->qtd_contato($this->VitrineModel->vitrine_id());
            $resqtdcont = count($qtdcontato);
            if($qtdcontato == 5){
                 $valida_contato = array(
                    'readonly' => 'readonly'
                    );
            }else {
               $valida_contato = array(
                    'readonly' => 'null' 
                    );
            }
            $tipos = $this->Admin5ContatoModel->tipos_contato();
            $data = array('contatos' => $contatos, 'tipos' => $tipos, 'tipos_icon' => $tipos_icon , 'valida_tel' => $valida_tel, 'valida_contato' => $valida_contato);
            $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
            $this->template->set_javascript('admin_contatos', 'assets/central/_custom/js/');
            $this->load->view('centralanunciante/admin_5_contatos-lista', $data);
        }
    }
}	