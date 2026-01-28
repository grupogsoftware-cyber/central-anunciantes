<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Conta_informacoes extends Anunciante_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('ContainformacoesModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
    }

    public function index() {
        
        $this->template->title("Informações Anunciante");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);


        if ($this->input->is_post() && $this->form_validation->run('informacao_anunciante')) {
            $cidade_id = $this->input->post('cidade_id');
            $endereco = $this->input->post('endereco');
            $bairro = $this->input->post('bairro');
            $numero = $this->input->post('numero');
            $complemento = $this->input->post('complemento');
            $cep = $this->input->post('cep');
            $result = $this->ContainformacoesModel->inserir_informacao($cidade_id, $endereco, $bairro, $numero, $complemento, $cep);
            
            if($result == 'db_success_alter_user_info'){

               $mensagem = '<div class="note note-success"  id="msg-alt-pass">
                              <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i>Alterado com Sucesso</h4>
                              <p> Os dados de acesso foram atualizados.  </p>
                            </div>';
    
                        $data = array('mensagem'=> $mensagem);  

                        $this->template->set_layout('centralanunciante')->build('conta_informacoes_anunciante',$data);

            }else{
                $mensagem = '<div id="msg-alt-pass-error" class="alert alert-warning" >
                                        <h4>
                                          <i class="fa fa-group" style="font-size:26px;"></i>
                                          <strong> OPS...</strong>
                                        </h4>
                                        Erro na gravação dos dados!      
                                     </div>';

                          $data = array('mensagem'=> $mensagem);
                           
                       $this->template->set_layout('centralanunciante')->build('informacoes-anunciante',$data);
            }
        }
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_javascript('conta_busca_cep', 'assets/central/_custom/js/');
        $this->template->set_layout('centralanunciante')->build('conta_informacoes_anunciante', array('vitrine' => $this->ContainformacoesModel->informacoes()));
    }
}
		