<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin_6_galeria_fotos extends Anunciante_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin6GaleriaFotosModel', '', TRUE);
        $this->load->library('Image_Upload');

        $this->template->set_javascript('app', 'assets/central/scripts/');
        $this->template->set_css('style', 'assets/central/plugins/galeria-dsu/css/');
    }

    public function index() {
       
        $this->template->title('Galeria de Fotos');
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('galeria_fotos', 'assets/central/_custom/js/');
        $this->template->set_javascript('bootstrap-tagsinput.min', 'assets/central/plugins/bootstrap-tagsinput-master/dist/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_css('bootstrap-tagsinput', 'assets/central/plugins/bootstrap-tagsinput-master/dist/');
        $this->template->set_css('galeria-fotos', 'assets/central/_custom/css/');
        $this->template->set_layout('centralanunciante')->build('admin_6_galeria-fotos');
    }

    public function fotos() {
        echo json_encode($this->Admin6GaleriaFotosModel->get_fotos());
    }

    public function adicionar_foto() {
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

                $upload = $this->image_upload->upload_resize('userfile', 800, 600, TRUE);
                if ($upload['success'] !== FALSE) {
                    $resultado = $this->Admin6GaleriaFotosModel->inserir($upload['content']);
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

    public function alterar_ordem_foto() {
        $foto_id = $this->input->post('image_id');
        $ordem_old = $this->input->post('ordem_old');
        $ordem_new = $this->input->post('ordem_new');
        echo $this->Admin6GaleriaFotosModel->alterar_ordem($foto_id, $ordem_old, $ordem_new);
    }

    public function remover_foto() {
        $id = $this->input->post('id');
        $resultado = $this->Admin6GaleriaFotosModel->remover($id);
        $result = $this->image_upload->delete($resultado['localizacao']);
        echo $result;
    }

    public function informacoes_foto() {
        $id_imagem = $this->input->post('id');
        $result = $this->Admin6GaleriaFotosModel->tags($id_imagem);
        $nomes = array();
        if (is_array($result)) {
            foreach ($result as $tag) {
                $nomes[] = $tag['nome'];
              $tagspan[] = "<input  id='tagspan-input' value='".$tag['nome']."' />";
               $tagsid[] = "<button type='button'  id='tags-btn-remove' value='".$tag['id']."'>X</button>";
            }
        }
       $tags = implode(',', $nomes);
        
        if(!empty($tagspan)){
        $qtd_tags = sizeof($tagsid);
        }

        $informacoes = $this->Admin6GaleriaFotosModel->informacao($id_imagem);

        if(!empty($tagsid)){
        $tagspan = implode('<br>', $tagspan);
        $tagsid = implode('<br>', $tagsid);

        echo json_encode(array('tags' => $tags, 'descricao' => $informacoes['descricao'],'tagspan' => $tagspan,'tagsid' => $tagsid, 'qtd_tags' => $qtd_tags ));      
        }else{
            echo json_encode(array('tags' => $tags, 'descricao' => $informacoes['descricao']));   
            }
        //tosco mas funcionou..  
       
    }

    public function excluir_tag(){
        $id_imagem = $this->input->post('image_id');
        $tagsr_id = $this->input->post('tagsr_id');
        $result = $this->Admin6GaleriaFotosModel->remover_tag($id_imagem,$tagsr_id);
        echo $result;
    }

    public function salvar_informacoes_foto() {
        $id_imagem = $this->input->post('image_id');
        $descricao = $this->input->post('descricao_foto');
        $ptag = $this->input->post('palavra_chave');

        $tags =  preg_split('/,/', $ptag, -1, PREG_SPLIT_NO_EMPTY);
        //$this->GaleriaModel->qb_inserir_tagteste();
        foreach ($tags as $tag) {
            if (trim($tag) != ''){
                $this->Admin6GaleriaFotosModel->qb_inserir_tag($id_imagem, trim($tag));
            }
        }
        $this->Admin6GaleriaFotosModel->inserir_descricao($id_imagem, trim($descricao));
    }

/*
    public function galeria_lista() {
        $anunciante_id = $this->get_user_data('anunciante_id');
        $this->template->title("Galeria de Fotos");
        $this->template->set_javascript('select2.min', 'assets/central/plugins/select2/', true);
        $this->template->set_css('select2_metro', 'assets/central/plugins/select2/', true);
        $this->template->set_css('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/css/', true);
        $this->template->set_javascript('jquery-ui-1.10.4.custom.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.form.min', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('jquery.tagsinput.min', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_javascript('base-galeria', 'assets/central/plugins/galeria-dsu/js/');
        $this->template->set_javascript('bootstrap-tagsinput.min', 'assets/central/plugins/bootstrap-tagsinput-master/dist/');
        $this->template->set_css('jquery-ui-1.10.4.custom', 'assets/central/plugins/galeria-dsu/css/');
        $this->template->set_css('jquery.tagsinput', 'assets/central/plugins/jquery-tags-input/');
        $this->template->set_css('bootstrap-tagsinput', 'assets/central/plugins/bootstrap-tagsinput-master/dist/'); // tag input css
        $this->template->set_javascript('bootstrapValidator.min', 'assets/central/plugins/bootstrap-validation/dist/js/');
        $this->template->set_layout_load('centralanunciante')->build('galeriaft');
    }
*/
   
}	