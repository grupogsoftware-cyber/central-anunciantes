<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ajax extends Super_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('GaleriaModel', '', TRUE);
        $this->load->model('LogotipoModel', '', TRUE);
        $this->load->model('VitrineModel', '', TRUE);
        $this->load->model('CategoriaModel', '', TRUE);        
        $this->load->model('ImgcapaModel', '', TRUE);
        $this->load->library('Image_Upload');


    }

    

    public function subcategorias() {
        $categoria_id = $this->input->post('categoria_id');
        $subcategorias = $this->CategoriaModel->get_subcategorias($categoria_id);
        echo json_encode($subcategorias);
    }

    

     

    

}
	