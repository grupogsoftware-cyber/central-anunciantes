<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Auth extends CI_Controller {

    /**
     * POR: GENILSON SILVA
     * ATUALIZADO: 16/11/2019
     */
    const CODIGO_LEN = 23;
   
    function __construct() {
        parent::__construct();
        if ($this->router->method != 'logout' && $this->session->userdata('is_logged'))
            redirect('central');
        $this->load->model('AnuncianteModel', '', TRUE);
    }
    public function login() {        
        $this->template->set_css('login', 'assets/painel_admin/_custom/css/');
        $this->template->title("Login");
          if ($this->input->is_post() && $this->form_validation->run()) {    
        //if ($this->input->is_post() ) {
            $usuario = $this->input->post('usuario');
            $senha = encrypt($this->input->post('senha'));

            $resultado = $this->AnuncianteModel->anunciante_verificar($usuario, $senha);
            if ($resultado['message'] == 'db_valid_login') {

                $this->session->set_userdata('ss_user', current($resultado['result']));
                $this->session->set_userdata('is_anunciante', true);
                echo "<script> document.location = '../central' </script>";
            }
            if ($resultado['message'] == 'db_inactive_user') {
                 echo "<div id='login-alert-msg-result'><span class='login-msg-error'><i class='fa fa-exclamation-triangle'></i> Usuário Inativo</span></div>";
            } 
            if ($resultado['message'] == 'db_invalid_data') {
                $this->template->error(lang($resultado['message']));
                echo "<div id='login-alert-msg-result'><span class='login-msg-error'><i class='fa fa-exclamation-triangle'></i> Usuário ou senha inválida</span></div>";
            }
        } else {          
            $this->template->set_layout('painel_admin')->build('admin_0_senha');
        }        
    }    
    public function logout() {
        $this->template->set_css('login', 'assets/painel_admin/_custom/css/');
        $this->session->sess_destroy();
        $this->template->set_layout('painel_admin')->build('admin_0_senha');
    }

}
