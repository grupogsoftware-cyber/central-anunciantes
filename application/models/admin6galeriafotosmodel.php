<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin6GaleriaFotosModel extends Super_Model {

    private $_vitrine_id = 0;

    function __construct() {
        parent::__construct();
        $this->get_vitrine();
    }

    private function get_vitrine() {
        $user_data = $this->session->userdata('ss_user');
        if ($user_data != false && isset($user_data['anunciante_id'])) {
            $anunciante_id = $user_data['anunciante_id'];
        } else {
            return false;
        }
        $this->db->select('id');
        $this->db->from("vitrine");
        $this->db->where("anunciante_id", $anunciante_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            $result = $query->row_array();
        } else {
            return false;
        }
        $this->_vitrine_id = $result['id'];
    }

    public function vitrine_id() {
        return $this->_vitrine_id;
    }

    public function get_fotos() {
        $this->db->select('*');
        $this->db->from('foto');
        $this->db->where('vitrine_id', $this->_vitrine_id);
        $this->db->order_by('ordem ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function selecionar_tags($vitrine_id) {
        $this->db->select('t.nome, r.foto_id');
        $this->db->from('tag t');
        $this->db->join("rel_foto_tag r", "r.tag_id = t.id", "inner");
        $this->db->where('r.vitrine_id', $vitrine_id);
        //$this->db->where('r.foto_id', $foto_id);
        //$this->db->order_by('nome ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function inserir($imagem) {
        $return = null;
        $params = array($this->_vitrine_id, $imagem);
        $result = $this->call('foto_inserir', $params, $return);
        if ($return == 'db_success_photo_insert') {
            return array('message' => $return, 'id' => $result[0]['foto_id']);
        } else {
            return array('message' => $return, 'id' => null);
        }
    }

    public function remover($foto_id) {
        $return = null;
        $params = array($this->_vitrine_id, $foto_id);
        $result = $this->call('foto_remover', $params, $return);
        $localizacao = current($result);
        return array('return' => $return, 'localizacao' => $localizacao['localizacao']);
    }

    public function alterar_ordem($foto_id, $ordem_old, $ordem_new) {
        $return = null;
        $params = array($this->_vitrine_id, $foto_id, $ordem_old, $ordem_new);
        $this->call('foto_alterar_ordem', $params, $return);
        return $return;
    }

    public function inserir_tag($image_id, $tag) {
        $return = null;
        $params = array($image_id, $tag);
        $this->call('tag_inserir', $params, $return);
        return $return;
    }

    public function qb_inserir_tag($image_id, $tag) {
        $return = null;
        $this->db->select (count('*'));
        $this->db->from('rel_foto_tag rft');
        $this->db->where('rft.foto_id', $image_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 3)) {
            $return = null;
        }else{           
            $this->db->select ('t.id');
            $this->db->from('tag t');
            $this->db->where('t.nome', $tag);
            $query = $this->db->get();
                if ($query && ($query->num_rows == null or $query->num_rows == "")) {            
                    $this->db->set('nome', $tag);
                    $this->db->insert('tag');

                    $last_id = $this->db->insert_id();

                    $this->db->set('foto_id', $image_id);
                    $this->db->set('tag_id', $last_id);
                    $this->db->set('vitrine_id', $this->_vitrine_id);
                    $this->db->insert('rel_foto_tag');  
                }                               
        }        
    }
    
    public function remover_tag($image_id,$tagsr_id) {
        $return = null;
        $params = array($image_id, $tagsr_id);
        $this->call('tag_remover', $params, $return);
        return $return;
    }

    public function inserir_descricao($image_id, $tag) {
        $return = null;
        $params = array($image_id, $tag);
        $this->call('foto_inserir_descricao', $params, $return);
        return $return;
    }

    public function tags($image_id) {
        $this->db->select('t.nome,t.id');
        $this->db->from('rel_foto_tag ft');
        $this->db->where('ft.foto_id', $image_id);
        $this->db->join('tag t', 't.id = ft.tag_id', 'inner');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function informacao($image_id) {
        $this->db->select('*');
        $this->db->from('foto');
        $this->db->where('id', $image_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

}
