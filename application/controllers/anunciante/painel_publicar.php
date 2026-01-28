<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Painel_Publicar extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('PainelPublicarModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {      

        $this->template->title("Publicar");
        if ($this->input->is_post()) {
            $db_message = $this->PainelPublicarModel->publicar();
            if ($db_message == 'db_success_publish_showcase') {
                redirect('central');
            }
            $this->template->error($db_message);
        }
        $this->template->set_layout('centralanunciante')->build('painel_publicar');
    }

}	