<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Distribuidor extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('CorreioModel', '', TRUE);
    }

    public function index() {
        $cep = '12310-230';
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
