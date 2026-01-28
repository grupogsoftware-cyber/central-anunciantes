<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin2horafuncionamenModel extends Super_Model {

    protected $table_name = "vitrine";
    protected $primary_key = "id";
    private $_vitrine_id = 0;
    private $_semana = 0;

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

    public function set_vitrine($vitrine_id) {
        $this->db->select('id');
        $this->db->from("vitrine");
        $this->db->where(array("id" => $vitrine_id, 'ativo' => 1, 'publicado' => 1));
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

    public function semana($semana){
        return $this->_semana = $semana ;
    }

    public function get_horario() {  
        $this->db->select('*');
        $this->db->from('horario');
        $this->db->where('vitrine_id', $this->_vitrine_id);
        $this->db->order_by('data_criacao ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function horario_set($vitrine_id, $semana ,$hora1, $hora2, $hora3, $hora4, $procedure){
        $resultado = null;
        $params = array($vitrine_id, $semana, $hora1, $hora2, $hora3, $hora4);
        
        $this->call('horario_'.$procedure.'_ins_upd', $params, $resultado);
        return $resultado;
    }

}
