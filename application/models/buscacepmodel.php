<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class BuscacepModel extends Super_Model {
  
    function __construct() {
        parent::__construct();
        $this->db = $this->load->database('buscacep', TRUE); 
    }   
    public function slug_cidade($slug_cidade) {
        $this->db->select('*');
        $this->db->from('oc_t_city');
        $this->db->where('s_slug', $slug_cidade);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }
        
}
