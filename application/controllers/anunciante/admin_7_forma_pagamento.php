<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_7_forma_pagamento extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();       
        $this->load->model('VitrineModel', '', TRUE);
        $this->load->model('Admin7FormaPagamentoModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
       
        $this->template->title("Forma de Pagamento");
        $todos = $this->Admin7FormaPagamentoModel->listar_all();
        $cadastrados = $this->forma_pagamento_selecionadas();
        $data = array('forma_pagamentos' => $todos, 'selecionados' => $cadastrados);

        if ($this->input->is_post()) {
            $selecionados = $this->input->post('forma_pagamento');
            $selecionados = ($selecionados == null) ? array() : $selecionados;
            $deletar = array_diff($cadastrados, $selecionados);
            $inserir = array_diff($selecionados, $cadastrados);
            foreach ($inserir as $item) {
                $this->Admin7FormaPagamentoModel->inserir($item);
            }
            foreach ($deletar as $item) {
                $this->Admin7FormaPagamentoModel->remover($item);
            }           
            $alert = '<div class="note note-success"  id="msg-alt-pass">
                              <h4 class="block"><i class="fa fa-check" style="font-size:20px;"></i>Dados Gravado com Sucesso</h4>
                              <p> Os dados de pagamentos foram atualizados.  </p>
                            </div>';
            $data = array('forma_pagamentos' => $todos, 'selecionados' => $cadastrados,  'alert'=> $alert);
             $this->template->set_layout('centralanunciante')->build('admin_7_forma_pagamento', $data);

        } else {
            $this->template->set_layout('centralanunciante')->build('admin_7_forma_pagamento', $data);
        }
    }

    private function forma_pagamento_selecionadas() {
        $this->template->set_css('forma_pagamento', 'assets/central/_custom/css/');
        $this->template->set_javascript('forma_pagamento', 'assets/central/_custom/js/');
        $this->template->set_javascript('jquery.fancybox.pack', 'assets/central/plugins/fancybox/source/', true);
        $this->template->set_javascript('jquery.mixitup.min', 'assets/central/plugins/jquery-mixitup/', true);
        $selecionados = array();
        $result = $this->Admin7FormaPagamentoModel->listar('forma_pagamento_id');
        foreach ($result as $forma_pagamento) {
            $selecionados[] = $forma_pagamento['forma_pagamento_id'];
        }
        return $selecionados;
    }
}	