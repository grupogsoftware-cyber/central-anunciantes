<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CorreioModel extends Super_Model {

    protected $table_name = "tend_endereco";
    protected $primary_key = "pk_id";

    function __construct() {
        parent::__construct();
        $this->db = $this->load->database('correio', TRUE); // the TRUE paramater tells CI that you'd like to return the database object.
    }

    function get_all_by_cep($cep, $fields = "*") {
        $this->db->select($fields);
        $this->db->from($this->table_name);
        $this->db->join("tend_bairro", "tend_bairro.id_bairro = tend_endereco.id_bairro", "inner");
        $this->db->join("tend_cidade", "tend_cidade.id_cidade = tend_endereco.id_cidade", "inner");
        $this->db->join("tend_estado", "tend_estado.id_estado = tend_cidade.id_estado", "inner");
        $this->db->where("cep", $cep);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

    function get_all_estados($fields = "*") {
        $this->db->select($fields);
        $this->db->from("tend_estado");
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
                return $query->result_array();
        }
        return false;
    }

    function get_id_estado_by_uf($uf, $fields = "*") {
        $this->db->select($fields);
        $this->db->from("tend_estado");
        $this->db->where("uf", $uf);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

    function get_all_cidades_by_id_estado($id_estado, $fields = "*") {
        $this->db->select($fields);
        $this->db->from("tend_cidade");
        $this->db->where("id_estado", $id_estado);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
                return $query->result_array();
        }
        return false;
    }

}
