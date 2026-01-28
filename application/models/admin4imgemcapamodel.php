<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin4ImgemCapaModel extends Super_Model {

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
        
        public function get_imagem_capa() {
            $this->db->select('*');
            $this->db->from('imgcapa');
            $this->db->where('vitrine_id', $this->_vitrine_id);
            $this->db->order_by('ordem ASC');
            $query = $this->db->get();
            if ($query && ($query->num_rows > 0)) {
                return $query->result_array();
            }
            return false;
        }
        
        public function inserir($imagem) {
            $return = null;
            $params = array($this->_vitrine_id, $imagem);
            $result = $this->call('imgcapa_inserir', $params, $return);
            if ($return == 'db_success_photo_insert') {
                return array('message' => $return, 'id' => $result[0]['msgcapa_id']);
            } else {
                return array('message' => $return, 'id' => null);
            }
        }
        
        public function remover($imgcapa_id) {
            $return = null;
            $params = array($this->_vitrine_id, $imgcapa_id);
            $result = $this->call('imgcapa_remover', $params, $return);
            $localizacao = current($result);
            return array('return' => $return, 'localizacao' => $localizacao['localizacao']);
        }


}
