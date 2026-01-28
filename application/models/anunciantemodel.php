<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class AnuncianteModel extends Super_Model {

    protected $table_name = "anunciante";
    protected $primary_key = "id";
    
    private $_anunciante_id = 0;
    
    function __construct() {
        parent::__construct();
        $this->get_anunciante();
    }
    
    private function get_anunciante(){
        $user_data = $this->session->userdata('ss_user');
        if ($user_data != false && isset($user_data['anunciante_id'])) {
            $this->_anunciante_id = $user_data['anunciante_id'];
        }
    }
    
    public function anunciante_id(){
        return $this->_anunciante_id;
    }

    public function cadastro_fisico($usuario, $senha, $nome, $cpf, $dtnasc, $nome_exibicao, $codigo, $telefone, $celular, $email, $uri, $timer) {
        $return = null;
        $params = array($usuario, $senha, $nome, $cpf, $dtnasc, $nome_exibicao, $codigo, $telefone, $celular, $email, $uri, $timer);
        $resultado = $this->call('cadastro_fisico', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }

    public function cadastro_juridico($usuario, $senha, $razao_social, $nome_fantasia, $cnpj, $codigo, $nome_contato, $telefone, $celular, $email, $uri, $timer) {
        $return = null;
        $params = array($usuario, $senha, $razao_social, $nome_fantasia, $cnpj, $codigo, $nome_contato, $telefone, $celular, $email, $uri, $timer);
        $resultado = $this->call('cadastro_juridico', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }
    
    public function contato_inserir($anunciante_id, $tipo_contato_id, $valor){
        $return = null;
        $params = array($anunciante_id, $tipo_contato_id, $valor);
        $resultado = $this->call('contato_inserir', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }
    
    public function anunciante_verificar($usuario, $senha){
        $return = 'null';
        $params = array($usuario, $senha);
        $resultado = $this->call('anunciante_verificar', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }

public function anunciante_verificar3($usuario, $senha){
        $return = 'null';
        $params = array($usuario, $senha);
        $resultado = $this->call('anunciante_verificar3', $params, $return);
        return array('message' => $return, 'result' => $resultado);
       
    }

    public function testeprocedure1(){
      $return = null;
        
        $resultado = $this->call('testeprocedure', $return);
        return array('result' => $resultado);
    }

    
    
    
    
    
   
    public function email_user_popular_inserir($email=null, $ip=null ){
        $return = null;
        $params = array($email, $ip);
        $resultado = $this->call('email_user_popular_inserir', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }
    public function email_campanha_prospecto_inserir($email=null, $ip=null, $campanha=null){
        $return = null;
        $params = array($email, $ip, $campanha);
        $resultado = $this->call('email_campanha_prospecto_inserir', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }
    public function usuario_net_promo($usuario=null, $sexo=null, $dtnascimento=null, $cep=null, $email=null, $senha=null, $maildescpromo=null, $mailpublicidade=null ){
        $return = null;
        $params = array($usuario, $sexo, $dtnascimento, $cep, $email, $senha, $maildescpromo, $mailpublicidade);
        $resultado = $this->call('usuario_popular_inserir', $params, $return);
        return array('message' => $return, 'result' => $resultado);
    }


    
}
	