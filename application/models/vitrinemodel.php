<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Vitrinemodel extends Super_Model {

    protected $table_name = "vitrine";
    protected $primary_key = "id";
    private $_vitrine_id = 0;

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

    public function sendmail($to, $nome, $mensagem, $from){
        
        $result = mail($to, $nome, $mensagem, $from);
        
        if ($result) return 1;
        else return 0;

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


    public function informacoes_vitrines($categoria) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        if (!empty($categoria) ){
        $this->db->where('cat.uri', $categoria);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_categoria_vitrines($categoria) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, cat.descricao as descri_categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        if (!empty($categoria) ){
        $this->db->where('cat.uri', $categoria);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_categoria_ativas($categoria) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        if (!empty($categoria) ){
        $this->db->where('cat.uri', $categoria);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }



    public function informacoes_categoria_slug_keywords($uri_categoria) {
        $this->db->select('c.*');
        $this->db->from("categoria c");
        $this->db->where('c.uri', $uri_categoria);
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;

    }

    public function encontrar_vitrine($buscar) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");

        if (!empty($buscar) ){        
        $this->db->like('v.titulo', $buscar);
        $this->db->or_like('cat.uri', $buscar);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_cidade_vitrines($cod_cidade) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        if (!empty($cod_cidade) ){
        $this->db->where('v.cidade_id', $cod_cidade);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_vitrines_home($categoria = null, $qtd = null, $inicio = null ) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        $this->db->limit($qtd ,$inicio);

        if (!empty($categoria) ){
        $this->db->where('cat.uri', $categoria);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_vitrines_busca($categoria = null, $qtd = null, $inicio = null ) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        $this->db->order_by('v.likes desc ');
        $this->db->limit($qtd ,$inicio);

       
        if (!empty($categoria) ){
        $this->db->like('v.titulo', $categoria);
        $this->db->or_like('cat.uri', $categoria);
        
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }

    public function informacoes_vitrines_destaques($categoria = null, $qtd_des = null, $inicio_des = null ) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "join");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "join");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "join");
        //$this->db->limit($qtd_des ,$inicio_des);
        $this->db->where("v.destaque", 1);
        
        /*if (!empty($categoria) ){
        $this->db->like('v.titulo', $categoria);
        $this->db->or_like('cat.uri', $categoria);
        }*/
        
        $this->db->order_by('v.likes desc ');
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
   
          
    public function informacao() {
        $query = "CALL vitrine_obter_por_id({$this->_vitrine_id});";
        $result = $this->db->query($query);
        $query_result = $result->row_array();
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        return $query_result;
    }

    public function informacaoid($id) {
      
        $query = "CALL vitrine_obter_por_id($id);";
        $result = $this->db->query($query);
        $query_result = $result->row_array();
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        return $query_result;
    }

    public function informacao_nickName($nickname) {   
   
        $query = "CALL vitrine_obter_por_nickname($nickname);";
        $result = $this->db->query($query);
        $query_result = $result->row_array();
        $result->next_result(); // Dump the extra resultset.
        $result->free_result(); // Does what it says.
        return $query_result;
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

    

    

    public function get_subcategorias_full() {
        $this->db->select('*');
        $this->db->from("categoria");        
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
    public function get_categoria($categoria) {
        $this->db->select('*');
        $this->db->from("categoria");
        $this->db->where("pai_id", null);
        $this->db->where("uri", $categoria);
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
    public function get_categorias() {
        $this->db->select('*');
        $this->db->from("categoria");
        $this->db->where("pai_id", null);
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }
    public function get_subcategorias($pai_id) {
        $this->db->select('*');
        $this->db->from("categoria");
        $this->db->where("pai_id", $pai_id );
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {
            return $query->result_array();
        }
        return FALSE;
    }



public function testegege() {
        $this->db->select('*');
        $this->db->from("categoria");        
        $query = $this->db->get();
        if ($query && ($query->num_rows >= 0)) {

        return $query->result();
        }
        return FALSE;

    }

public function testegege2($categoria = null, $qtd = null, $inicio = null ) {
        $this->db->select('v.titulo,v.uri,c.cidade,cat.uri as categoria, l.imagem as logotipo, v.descricao,v.destaque, v.likes');
        $this->db->from("vitrine v");
        //$this->db->join("horario_funcionamento hf", "v.id = hf.vitrine_id", "inner");
        $this->db->join("cidade c", "v.cidade_id = c.id", "inner");
        $this->db->join("categoria cat", "v.categoria_id = cat.id", "inner");
        $this->db->join("logotipo l", "v.id = l.vitrine_id", "inner");
        $this->db->limit($qtd ,$inicio);

        if (!empty($categoria) ){
        $this->db->where('cat.uri', $categoria);
        }

        $this->db->order_by('v.destaque desc ');
        $query = $this->db->get();
        echo $this->db->last_query();
   exit(); // terminar a execução, só para ver o que foi gerado de SQL

   return $query->result();
    }


    
    public function contador_visitas_inserir_por_cookie($ip=null, $id_pagina=null, $pagina=null, $campanha=null, $id_vitrine=null, 
        $id_user=null, $cidade = null, $regionName = null, $countryName = null, $countryCode = null){
        $return = null;        
        $this->db->set('ip', $ip);
        $this->db->set('id_pagina', $id_pagina);
        $this->db->set('pagina', $pagina);
        $this->db->set('id_vitrine', $id_vitrine);
        $this->db->set('campanha', $campanha);
        $this->db->set('id_user', $id_user);
        $this->db->set('cidade', $cidade);
        $this->db->set('estado', $regionName);
        $this->db->set('pais', $countryName);
        $this->db->set('cod_pais', $countryCode);
        $this->db->set('data_visita', 'NOW()',false);                    
        $this->db->insert('contador_visitas');
    }
    //Depreciado 26 05 2017
    public function contador_visitas_inserir($ip=null, $id_pagina=null, $pagina=null, $campanha=null, $id_vitrine=null, 
        $id_user=null, $cidade = null, $regionName = null, $countryName = null, $countryCode = null){
        $return = null;                   
        $this->db->select ('v.ip');
        $this->db->from('contador_visitas v');
        $this->db->where('v.ip', $ip);
        $this->db->where('v.pagina', $pagina);        
        $this->db->where('v.campanha', $campanha);
        $query = $this->db->get();
            if ($query && ($query->num_rows == null or $query->num_rows == "")) {
                $this->db->set('ip', $ip);
                $this->db->set('id_pagina', $id_pagina);
                $this->db->set('pagina', $pagina);
                $this->db->set('id_vitrine', $id_vitrine);
                $this->db->set('campanha', $campanha);
                $this->db->set('id_user', $id_user);
                $this->db->set('cidade', $cidade);
                $this->db->set('estado', $regionName);
                $this->db->set('pais', $countryName);
                $this->db->set('cod_pais', $countryCode);
                $this->db->set('data_visita', 'NOW()',false);                    
                $this->db->insert('contador_visitas');  
            }               
    }

}
			