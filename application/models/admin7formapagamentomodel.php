<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin7FormaPagamentoModel extends Super_Model {

    protected $table_name = "forma_pagamento";
    protected $primary_key = "id";
    
    public function listar_all(){
        $this->db->select('*');
        $this->db->from($this->table_name);
        $this->db->where('ativo', 1);
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
    
    public function inserir($forma_pagamento_id){
        $return = null;
        $this->call('forma_pagamento_inserir', array($this->VitrineModel->vitrine_id(), $forma_pagamento_id), $return);
        return $return;                
    }
    
    public function remover($forma_pagamento_id){
        $return = null;
        $this->call('forma_pagamento_remover', array($this->VitrineModel->vitrine_id(), $forma_pagamento_id), $return);
        return $return;                
    }
    
    public function listar($fields = '*') {
        $this->db->select($fields);
        $this->db->from('rel_vitrine_forma_pagamento rvfp');
        $this->db->join('forma_pagamento fp', 'rvfp.forma_pagamento_id = fp.id', 'inner');
        $this->db->where('rvfp.vitrine_id', $this->VitrineModel->vitrine_id());
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
}