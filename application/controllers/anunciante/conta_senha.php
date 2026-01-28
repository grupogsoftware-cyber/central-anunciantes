<!--
Desativar login ajax
-->
<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Conta_senha extends Anunciante_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model('ContaUsuarioModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
    }
    public function index() {
    }
    //Login Ajax Home Portal
    public function login() {
        $this->template->title("Login");
        //  if ($this->input->is_post() && $this->form_validation->run()) {    
        if ($this->input->is_post() ) {
            $usuario = $this->input->post('usuario');
            $senha = encrypt($this->input->post('senha'));
            $resultado = $this->AnuncianteModel->anunciante_verificar($usuario, $senha);
            if ($resultado['message'] == 'db_valid_login') {
                $this->session->set_userdata('ss_user', current($resultado['result']));
                $this->session->set_userdata('is_anunciante', true);
                echo "<script> document.location = 'central' </script>";
            }
            if ($resultado['message'] == 'db_inactive_user') {
                 echo "<div id='login-alert-msg-result'><span class='login-msg-error'><i class='fa fa-exclamation-triangle'></i> UsuÃ¡rio Inativo</span></div>";
            } 
             if ($resultado['message'] == 'db_invalid_data') {
                $this->template->error(lang($resultado['message']));
                echo "<div id='login-alert-msg-result'><span class='login-msg-error'><i class='fa fa-exclamation-triangle'></i> UsuÃ¡rio ou senha invÃ¡lida</span></div>";
             }        
        } else {          
            redirect('vitrine');
        }
    }
    public function login_associado0() {
        $this->template->title("Login");        
        if ($this->input->is_post() && $this->form_validation->run()) {
            $usuario = $this->input->post('usuario');
            //$senha = encrypt($this->input->post('senha'));
            $senha = $this->input->post('senha');
            $resultado = $this->AnuncianteModel->anunciante_verificar($usuario, $senha);            
            if ($resultado['message'] == 'db_valid_login') {
                $this->session->set_userdata('ss_user', current($resultado['result']));
                $this->session->set_userdata('is_anunciante', true);
                redirect('central');
            } else {
                $this->template->error(lang($resultado['message']));
                redirect('vitrine');
            }        
        } else {
           redirect('vitrine');
        }
    }    
    public function alterar_senha() {   
        $this->template->title("Alterar Senha");
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
           if ($this->input->is_post() ) {
            $senha_atual = encrypt($this->input->post('senha_atual'));
            $senha_nova =  encrypt($this->input->post('senha_nova'));             
            $retorno = $this->ContaUsuarioModel->alterar_senha($senha_atual, $senha_nova);
                    if ($retorno == 'db_success_alter_password') {
                        $mensagem = '<div class="note note-success"  id="msg-alt-pass">
                                      <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i>Alterado com Sucesso</h4>
                                        <p>
                                       Os dados de acesso foram atualizados. 
                                        </p>
                                      </div>';    

                        $data = array('mensagem'=> $mensagem);
                        $this->template->set_layout('centralanunciante')->build('senha',$data);
                    } else {
                        $mensagem = '<div id="msg-alt-pass-error" class="alert alert-warning" >
                                        <h4>
                                          <i class="fa fa-group" style="font-size:26px;"></i>
                                          <strong> OPS...</strong>
                                        </h4>
                                        Senha atual inválida, os dados não foram atualizados.      
                                     </div>';
                          $data = array('mensagem'=> $mensagem);
                           
                        $this->template->set_layout('centralanunciante')->build('conta_senha',$data);
                    }
          }

        $pass = 'past';
        $descripty = ($this->ContaUsuarioModel->informacoes());
        $data = array('pass' => $pass , 'vitrine' => $descripty);
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_javascript('conta_senha', 'assets/central/_custom/js/');
        $this->template->set_layout('centralanunciante')->build('conta_senha',$data);
    }
    public function logout() {
        if ($this->session->userdata('is_logged'))
            $this->session->sess_destroy();
        redirect('http://naonde.com.br');
    }
}		