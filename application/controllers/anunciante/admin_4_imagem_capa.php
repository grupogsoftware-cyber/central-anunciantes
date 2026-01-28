<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_4_imagem_capa extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin4ImgemCapaModel', '', TRUE);
        $this->load->library('Image_Upload');

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {

        $this->template->title('Imagem de capa');
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('imagem_capa', 'assets/central/_custom/js/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_css('imagem-capa', 'assets/central/_custom/css/');
        $this->template->set_layout('centralanunciante')->build('admin_4_imagem_capa');
    }

    public function imagem_capa() {
       echo json_encode($this->Admin4ImgemCapaModel->get_imagem_capa());
    }
    
    public function adicionar_imgcapa() {
        if ($this->input->is_post()) {
            $files = $_FILES;
            $files_count = count($_FILES['file']['name']);
            $files_location = array();
            for ($i = 0; $i < $files_count; $i++) {
                $_FILES['userfile']['name'] = $files['file']['name'][$i];
                $_FILES['userfile']['type'] = $files['file']['type'][$i];
                $_FILES['userfile']['tmp_name'] = $files['file']['tmp_name'][$i];
                $_FILES['userfile']['error'] = $files['file']['error'][$i];
                $_FILES['userfile']['size'] = $files['file']['size'][$i];

                $upload = $this->image_upload->upload_resize('userfile', 1800, 1100, TRUE);
                if ($upload['success'] !== FALSE) {
                    $resultado = $this->Admin4ImgemCapaModel->inserir($upload['content']);
                    if ($resultado['message'] == 'db_success_photo_insert') {
                        $files_location[] = array('src' => base_url(UPLOAD_PATH . $upload['content']), 'id' => $resultado['id']);
                    } else {
                        $this->image_upload->delete($upload['content']);
                    }
                }
            }
            echo json_encode($files_location);
        }
    }

    public function remover_imagem_capa() {
        $id = $this->input->post('id');
        $resultado = $this->Admin4ImgemCapaModel->remover($id);
        $result = $this->image_upload->delete($resultado['localizacao']);
        echo $result;
    }

}	