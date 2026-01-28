<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_9_videos extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin9VideosModel', '', TRUE);

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }
    public function index() {

    }
    public function videos() {
        $this->template->title("Vídeos");
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $this->template->set_css('videos', 'assets/central/_custom/css/');
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_javascript('videos', 'assets/central/_custom/js/');

        $data = array('videos' => $this->Admin9VideosModel->videos());
        if ($this->input->is_post()) {
            $segmentos = $this->uri->segment_array();
            if (end($segmentos) == 'delete') {
                $video_id = $this->input->post('id');
                $return = $resultado = $this->Admin9VideosModel->remover_video($video_id);
                if ($return == 'db_success_video_delete') {
                    echo 'success';
                } else {
                    echo lang($return);
                }
            } else {
                $video_url = $this->input->post('video_url');
                $resultado = $this->Admin9VideosModel->inserir_video($video_url);
                if ($resultado != 'db_success_video_insert') {
                    echo lang($resultado);
                } else {
                    echo 'success';
                }
            }
        } else {
            $this->template->set_layout('centralanunciante')->build('admin_9_videos', $data);
        }
    }
}	