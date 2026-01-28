<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Cep extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('CorreioModel', '', TRUE);
    }

    public function buscar() {
        $cep = $this->input->post('cep');
        $resultado = $this->CorreioModel->get_all_by_cep($cep);
        echo json_encode(
                array(
                    'cidade' => $resultado['cidade'],
                    'cidade_id' => $resultado['id_cidade'],
                    'uf' => $resultado['uf'],
                    'bairro' => $resultado['bairro'],
                    'endereco' => $resultado['endereco_completo']
                )
        );
    }

}
