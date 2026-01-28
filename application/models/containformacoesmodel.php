<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class ContainformacoesModel extends Super_Model {

    protected $table_name = "anunciante";
    protected $primary_key = "id";
    
    private $_anunciante_id = 0;
    
    function __construct() {
        parent::__construct();
        $this->get_anunciante();
    }
    
    private function get_anunciante(){
        $user_data = $this->session->userdata('ss_user');
        if ($user_data != false && isset($user_data['anunciante_id'])) {
            $this->_anunciante_id = $user_data['anunciante_id'];
        }
    }
    
    public function anunciante_id(){
        return $this->_anunciante_id;
    }

    public function informacoes(){
        $this->db->select('a.*, c.cidade, e.uf');
        $this->db->from('anunciante a');
        $this->db->join("cidade c", "a.cidade_id = c.id", "inner");
        $this->db->join("estado e", "c.estado_id = e.id", "inner");
        $this->db->where('a.id', $this->_anunciante_id);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

    public function inserir_informacao($cidade_id, $endereco, $bairro, $numero, $complemento, $cep){
        $return = null;
        $params = array($this->_anunciante_id, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep);
        $this->call('anunciante_alterar_informacao', $params, $return);
        return $return;
    }

}