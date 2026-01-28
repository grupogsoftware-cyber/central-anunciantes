<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_8_parceiros extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin8ParceiroModel', '', TRUE);
        $this->load->library('Image_Upload');
        
        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {     
        $this->template->title("Parceiros");
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('parceiros', 'assets/central/_custom/js/');
        $this->template->set_css('parceiros', 'assets/central/_custom/css/');
        $this->template->set_layout('centralanunciante')->build('admin_8_parceiro');
    }

    public function parceiros() {
        echo json_encode($this->Admin8ParceiroModel->get_parceiros());
    }
    
    public function adicionar_parceiro() {
        if ($this->input->is_post()) {
            $config['upload_path'] = '.' . UPLOAD_PATH . date("Y/m/d/") . $this->get_user_data("anunciante_id");
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = '1024';
            $config['file_name'] = md5(microtime() . $this->get_user_data("anunciante_id"));
            recursive_mkdir($config['upload_path']);
            $this->load->library('upload', $config);
            $files = $_FILES;
            $cpt = count($_FILES['file']['name']);
            $files_location = array();
            for ($i = 0; $i < $cpt; $i++) {
                $_FILES['userfile']['name'] = $files['file']['name'][$i];
                $_FILES['userfile']['type'] = $files['file']['type'][$i];
                $_FILES['userfile']['tmp_name'] = $files['file']['tmp_name'][$i];
                $_FILES['userfile']['error'] = $files['file']['error'][$i];
                $_FILES['userfile']['size'] = $files['file']['size'][$i];
                $upload = $this->image_upload->upload_resize('userfile', 800, 600, TRUE);
                if ($upload['success'] !== FALSE) {
                    $resultado = $this->Admin8ParceiroModel->inserir_parceiro($upload['content']);
                    if ($resultado['message'] == 'db_success_partner_insert') {
                        $files_location[] = array('src' => base_url(UPLOAD_PATH . $upload['content']), 'id' => $resultado['id']);
                    } else {
                        $this->image_upload->delete($upload['content']);
                    }
                }
            }
            echo json_encode($files_location);
        }
    }
    
    public function remover_parceiro() {
        $id = $this->input->post('id');
        $resultado = $this->Admin8ParceiroModel->remover_parceiro($id);
        if ($resultado['return'] == 'db_success_partner_delete') {
            $result = $this->image_upload->delete($resultado['localizacao']);
        }
        echo isset($result) ? (($result) ? 'TRUE' : 'FALSE' ) : 'FALSE';
    }
}	