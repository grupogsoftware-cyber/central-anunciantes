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

    /*Genilson 11/01/2016*/
    public function horario_set($vitrine_id, $semana ,$hora1, $hora2, $hora3, $hora4, $procedure){
        $resultado = null;
        $params = array($vitrine_id, $semana, $hora1, $hora2, $hora3, $hora4);
        
        $this->call('horario_'.$procedure.'_ins_upd', $params, $resultado);
        return $resultado;
    }
     /*Genilson 11/01/2016*/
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

    // function deprecated 
    public function get_horarios() { 
        $query = "CALL horarios_fun_obter_por_id({$this->_vitrine_id},{$this->_semana} );";
        $result = $this->db->query($query);
        $query_result = $result->row_array();
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        return $query_result;
    }

    // 16/10/2015 Micração Stored Procedure para Active Record. (Genilson)
    public function get_horarios_activeRecord($id) {  
        $this->db->select('*');
        $this->db->from('horario_funcionamento');
        $this->db->where('vitrine_id', $id);
        $this->db->order_by('data_criacao ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function inserir_hora_funcionamento($vitrine_id , $chk_semana,$imput_hora_entrada,$imput_intervalo_entrada,$imput_intervalo_saida,$imput_hora_saida) {
        $resultado = null;
       $params = array(''.$vitrine_id.'' ,''.$chk_semana.'' , ''.$imput_hora_entrada.'', ''.$imput_intervalo_entrada.'', ''.$imput_intervalo_saida.'', ''.$imput_hora_saida.'');
        
        $this->call('horario_funcionamento_ins', $params, $resultado);
        return $resultado;
    }

    public function inserir_logotipo($file_location) {
        $resultado = null;
        $this->call('vitrine_inserir_logotipo', array($this->_vitrine_id, $file_location), $resultado);
        return $resultado;
    }

    public function logotipo() {
        $result = $this->get_by_id($this->_vitrine_id, 'logotipo');
        return $result['logotipo'];
    }

    public function inserir_video($url) {
        $resultado = null;
        $this->call('video_inserir', array($this->_vitrine_id, $url), $resultado);
        return $resultado;
    }

    public function remover_video($video_id) {
        $resultado = null;
        $this->call('video_remover', array($video_id), $resultado);
        return $resultado;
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

    public function parceiros() {
        $this->db->select('*');
        $this->db->from('parceiro');
        $this->db->where('vitrine_id', $this->_vitrine_id);
        $this->db->order_by('data_criacao ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function inserir_parceiro($url) {
        $return = null;
        $result = $this->call('parceiro_inserir', array($this->_vitrine_id, $url), $return);
        if ($return == 'db_success_partner_insert') {
            return array('message' => $return, 'id' => $result[0]['parceiro_id']);
        } else {
            return array('message' => $return, 'id' => null);
        }
    }

    public function remover_parceiro($parceiro_id) {
        $return = null;
        $result = $this->call('parceiro_remover', array($parceiro_id), $return);
        $localizacao = current($result);
        return array('return' => $return, 'localizacao' => $localizacao['localizacao']);
    }

    public function publicar() {
        $return = null;
        $this->call('vitrine_publicar', array($this->_vitrine_id), $return);
        return $return;
    }

}
