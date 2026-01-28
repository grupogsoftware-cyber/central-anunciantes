<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin9VideosModel extends Super_Model {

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

    public function videos() {
        $this->db->select('*');
        $this->db->from("video");
        $this->db->where("vitrine_id", $this->_vitrine_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function remover_video($video_id) {
        $resultado = null;
        $this->call('video_remover', array($video_id), $resultado);
        return $resultado;
    }
    
    public function inserir_video($url) {
        $resultado = null;
        $this->call('video_inserir', array($this->_vitrine_id, $url), $resultado);
        return $resultado;
    }

}