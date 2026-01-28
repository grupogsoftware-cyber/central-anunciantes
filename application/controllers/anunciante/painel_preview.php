<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Painel_Preview extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
    
        $this->load->model('PainelPreviewModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {     
        $this->template->title("Preview");
        $vitrine = $this->PainelPreviewModel->informacao();
        $url = '../'. string_to_url($vitrine['cidade']) . '/' . string_to_url($vitrine['sub_cat_nome']) . "/{$vitrine['uri']}";
        $this->template->set_layout('centralanunciante')->build('painel_preview', array('url_completa' => $url));
    }

}	