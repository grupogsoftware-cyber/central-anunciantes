<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ContaContatoModel extends Super_Model {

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

    public function contato_remover($id_contato, $dono_contato) {
        $return = null;
        $params = array($id_contato, $dono_contato);
        $this->call('contato_remover', $params, $return);
        if ($return == 'db_success_contact_delete') {
            return TRUE;
        } else {
            return $return;
        }
    }

    public function contato_inserir($tipo_contato_id, $valor, $dono_contato) {
        $return = null;
        $params = array($this->_vitrine_id, $tipo_contato_id, $valor, $dono_contato);
        $this->call('contato_inserir', $params, $return);
        if ($return == 'db_success_contact_insert') {
            return TRUE;
        } else {
            return $return;
        }
    }

    public function contatos_by_anunciante($anunciante_id) {
        $this->db->select('c.*, tp.nome');
        $this->db->from('rel_anunciante_contato ac');
        $this->db->join('contato c', 'ac.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('ac.anunciante_id', $anunciante_id);
        $this->db->order_by('c.id');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }      

    public function qtd_telcontato2() {
        $this->db->select('c.*, tp.nome', 'tp.telefone');
        $this->db->from('rel_vitrine_contato vc');
        $this->db->join('contato c', 'vc.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('vc.vitrine_id', $this->_vitrine_id);
        $this->db->where('tp.telefone', 1 );
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function tipos_contato() {
        $this->db->select('*');
        $this->db->from('tipo_contato');
        $this->db->order_by('nome');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function qtd_contato() {
        $this->db->select('c.tipo_contato_id');
        $this->db->from('rel_vitrine_contato vc');
        $this->db->join('contato c', 'vc.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('vc.vitrine_id', $this->_vitrine_id);
        $this->db->where('tp.telefone', 0 );
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

}