<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Super_Model extends CI_Model {

    /** Preencha essa variável com o nome da tabela */
    protected $table_name;

    /** Preencha essa variável com o nome da chave primária dessa tabela */
    protected $primary_key;

    /** Array com os codigos de erro e seu respectivos mensagem */
    protected $error = array();

    function __construct() {
        parent::__construct();
    }

    /** Retorna todas as linhas da tabela */
    function get_all($fields = "*", $orderby = "", $limit = 0) {
        $this->db->select($fields, false);
        $this->db->from($this->table_name);
        if ($orderby != "")
            $this->db->order_by($orderby);
        if ($limit > 0)
            $this->db->limit($limit);
        $query = $this->db->get();
        if ($query) {
            return $query->result_array();
        }
        return false;
    }

    /** Retorna a linha da tabela de acordo com sua chave primária */
    function get_by_id($id, $fields = "*", $orderby = "", $limit = 0) {
        $this->db->select($fields);
        $this->db->from($this->table_name);
        $this->db->where($this->primary_key, $id);
        if ($orderby != "")
            $this->db->order_by($orderby);
        if ($limit > 0)
            $this->db->limit($limit);
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->row_array();
        }
        return false;
    }

    function get_where($data, $fields = "*", $orderby = "", $limit = 0) {
        $this->db->select($fields);
        $this->db->from($this->table_name);
        $this->db->where($data);
        if ($orderby != "")
            $this->db->order_by($orderby);
        if ($limit > 0)
            $this->db->limit($limit);
        $query = $this->db->get();
        if ($query) {
            return $query->result_array();
        }
        return false;
    }

    function count($where, $fields = "Count(*) as count") {
        $this->db->select($fields);
        $this->db->from($this->table_name);
        $this->db->where($where);
        return $this->db->get()->row_array();
    }

    public function delete($where) {
        $this->db->delete($this->table_name, $where);
    }

    public function call($name, $values, &$return) {
        if (!is_array($values))
            return FALSE;

        $query = "Call $name(";
        foreach ($values as $value) {
            if (is_string($value))
                $query .= "'" . $value . "', ";
            else
                $query .= $value . ", ";
        }
        $query .= "@result);";
        $this->db->trans_start();
        $result = $this->db->query($query);
        $query_result = $result->result_array();
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        $result = $this->db->query("Select @result as result;");
        $return = $result->row();
        $return = $return->result;
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        $this->db->trans_complete();


        return $query_result;
    }

}
