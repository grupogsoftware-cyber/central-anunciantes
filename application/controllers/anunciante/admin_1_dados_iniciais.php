<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_1_dados_iniciais extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin1CategoriaModel', '', TRUE);
        $this->load->model('VitrineModel', '', TRUE);
        $this->load->model('Admin1DadosIniciaisModel', '', TRUE);
        

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
        $anunciante_id = $this->get_user_data('anunciante_id');

        $this->template->title("Dados Iniciais");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $this->template->set_css('dados-iniciais', 'assets/central/_custom/css/');

        //$vitrine = $this->VitrineModel->informacao();
        $vitrine = $this->Admin1DadosIniciaisModel->informacoes(); 
        $data = array('categorias' => $this->Admin1CategoriaModel->get_categorias(), 
                                 'vitrine' => $vitrine, 
                              'vitrine_id' => $this->VitrineModel->vitrine_id()
                );

        $alert='' ; 
  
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
            $result = $this->Admin1DadosIniciaisModel->inserir_informacao($anunciante_id, $categoria_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $adulto, $exibir_endereco, $descricao, $titulo);

            if ($result == 'db_success_showcase_update') {
                $alert = '<div class="note note-success"  id="msg-alt-pass">
                              <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i>Alterado com Sucesso</h4>
                              <p> Os dados de acesso foram atualizados.  </p>
                            </div>';    
                $data = array('categorias' => $this->Admin1CategoriaModel->get_categorias(), 
                                 'vitrine' => $vitrine, 
                              'vitrine_id' => $this->VitrineModel->vitrine_id(),
                                     'alert'=> $alert
                          );
                
            } else {
                $alert = '<div id="msg-alt-pass-error" class="alert alert-warning" >
                                <h4>
                                  <i class="fa fa-group" style="font-size:26px;"></i>
                                  <strong> OPS...</strong>
                                </h4>
                                Erro na gravação dos dados!      
                             </div>';
                $data = array('categorias' => $this->Admin1CategoriaModel->get_categorias(), 
                                 'vitrine' => $vitrine, 
                              'vitrine_id' => $this->VitrineModel->vitrine_id(),
                                     'alert'=> $alert
                );
            }
        }


        $this->template->set_javascript('dados_iniciais', 'assets/central/_custom/js/');
        $this->template->set_layout('centralanunciante')->build('admin_1_dados_iniciais', $data);
    }

    public function subcategorias() {
        $categoria_id = $this->input->post('categoria_id');
        $subcategorias = $this->Admin1CategoriaModel->get_subcategorias($categoria_id);
        echo json_encode($subcategorias);
    }

}	