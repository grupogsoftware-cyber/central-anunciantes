<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_0_central extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();        

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
        $this->template->title("Central");
        $this->template->set_layout('centralanunciante')->build('admin_0_central');
    }

}	