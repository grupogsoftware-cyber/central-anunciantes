<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Super_Form_validation extends CI_Form_validation {

    public function __construct($config = array()) {
        parent::__construct($config);
    }

    // get CI instance object 
    public function __get($object) {
        $this->CI = &get_instance();
        return $this->CI->$object;
    }

    public function unique_code($codigo) {
        $return = null;
        $this->db_call('codigo_verificar', array($codigo), $return);
        if ($return == 'db_valid_code') {
            return TRUE;
        } else if ($return != null) {
            $this->CI->form_validation->set_message('unique_code', lang($return));
            return false;
        } else {
            $this->CI->form_validation->set_message('unique_code', lang('fatal_error'));
            return false;
        }
    }

    public function db_call($name, $values, &$return) {
        if (!is_array($values))
            return FALSE;
        $query = "Call $name(";
        foreach ($values as $value) {
            $query .= $value . ", ";
        }
        $query .= "@result);";
        $this->CI->db->trans_start();
        $query_result = $this->CI->db->query($query);
        $result = $this->CI->db->query("Select @result as result;");
        $result = $result->row();
        $return = $result->result;
        $this->CI->db->trans_complete();
        return $query_result;
    }

}
