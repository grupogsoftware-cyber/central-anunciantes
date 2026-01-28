<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin1DadosIniciaisModel extends Super_Model {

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

    public function informacoes() {
        $this->db->select('v.*, c.cidade, e.uf, ct.id sub_cat_id, ct.nome sub_cat_nome, ct.id cat_id, ct.nome cat_nome');
        $this->db->from('vitrine v');
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("estado e", "c.estado_id = e.id", "inner");
        $this->db->join("categoria ct", "ct.id = v.categoria_id", "inner");
        $this->db->where('v.id', $this->_vitrine_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

     public function inserir_informacao($anunciante_id, $categoria_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $adulto, $exibir_endereco, $descricao, $titulo) {
        $resultado = null;
        $params = array($anunciante_id, $categoria_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $adulto, $exibir_endereco, $descricao, $titulo);
        $this->call('vitrine_inserir_informacao', $params, $resultado);
        return $resultado;
    }
    
    
}
