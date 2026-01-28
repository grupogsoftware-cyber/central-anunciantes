<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin5ContatoModel extends Super_Model {

    public function contatos_by_vitrine($vitrine_id) {
        $this->db->select('c.*, tp.nome');
        $this->db->from('rel_vitrine_contato vc');
        $this->db->join('contato c', 'vc.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('vc.vitrine_id', $vitrine_id);
        $this->db->order_by('c.id');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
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

    public function qtd_telcontato2($vitrine_id) {
        $this->db->select('c.*, tp.nome', 'tp.telefone');
        $this->db->from('rel_vitrine_contato vc');
        $this->db->join('contato c', 'vc.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('vc.vitrine_id', $vitrine_id);
        $this->db->where('tp.telefone', 1 );
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function qtd_contato($vitrine_id) {
        $this->db->select('c.tipo_contato_id');
        $this->db->from('rel_vitrine_contato vc');
        $this->db->join('contato c', 'vc.contato_id = c.id', 'inner');
        $this->db->join('tipo_contato tp', 'tp.id = c.tipo_contato_id', 'inner');
        $this->db->where('vc.vitrine_id', $vitrine_id);
        $this->db->where('tp.telefone', 0 );
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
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

    public function contato_inserir($dono_id, $tipo_contato_id, $valor, $dono_contato) {
        $return = null;
        $params = array($dono_id, $tipo_contato_id, $valor, $dono_contato);
        $this->call('contato_inserir', $params, $return);
        if ($return == 'db_success_contact_insert') {
            return TRUE;
        } else {
            return $return;
        }
    }

}
