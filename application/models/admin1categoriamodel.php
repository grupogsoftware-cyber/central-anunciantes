<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin1CategoriaModel extends Super_Model {

    protected $table_name = "categoria";
    protected $primary_key = "id";
    
    public function get_categorias() {
        return $this->get_where(array('pai_id' => NULL));
    }
    
    public function get_subcategorias($categoria_id) {
        return $this->get_where(array('pai_id' => $categoria_id));
    }
}