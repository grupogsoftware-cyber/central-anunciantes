<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class DistribuidorModel extends Super_Model {
	protected $table_name = "distribuidor";
    protected $primary_key = "id";
    
    public function inserir_distribuidor_s218($nome, $usuario, $senha, $cpf, $data_nasc, $pat_id, $s218_id, $endereco, $bairro, $numero, $compl, $cep, $email, $telefone, $celular) {
		$resultado = null;
        $params = array($nome, $usuario, $senha, $cpf, $data_nasc, $pat_id, $s218_id, $endereco, $bairro, $numero, $compl, $cep, $email, $telefone, $celular);
        $this->call('distribuidor_inserir_s218', $params, $resultado);
        
        return $resultado;
    }
    
    public function usuario_existe($usuario) {
    	$resultado = $this->count(array("usuario" => $usuario));
    	
    	return $resultado["count"];
    }
    
    public function inserir_distribuidor_migracao($nome, $usuario, $senha, $cpf, $data_nasc, $s218_id, $endereco, $bairro, $numero, $compl, $cep, $email, $telefone, $celular) {
    	$resultado = null;
        $params = array($nome, $usuario, $senha, $cpf, $data_nasc, $s218_id, $endereco, $bairro, $numero, $compl, $cep, $email, $telefone, $celular);
        $this->call('distribuidor_inserir_migracao', $params, $resultado);
        
        return $resultado;
    }
                                         
    public function inserir_distribuidor($nome, $usuario, $senha, $cpf, $data_nascimento, $patrocinador_usuario, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $telefone, $celular, $email) {
    	$return = null;
        $params = array($nome, $usuario, $senha, $cpf, $data_nascimento, $patrocinador_usuario, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $telefone, $celular, $email);
        $resultado = $this->call('distribuidor_inserir',  $params, $return);
         return array('message' => $return, 'result' => $resultado);
        //return $resultado;
    }

    // Para Teste
    public function inserir_distribuidor_3($nome, $usuario, $senha, $cpf, $data_nascimento, $patrocinador_usuario, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $telefone, $celular, $email) {
        $resultado = null;
        $params = array($nome, $usuario, $senha, $cpf, $data_nascimento, $patrocinador_usuario, $cidade_id, $endereco, $bairro, $numero, $complemento, $cep, $telefone, $celular, $email);
        $this->call('distribuidor_inserir', $params, $resultado);
        
        return $resultado;
    }
    
    public function alterar_distribuidor_migracao($s218_id, $patrocinador_id) {
    	$resultado = null;
        $this->call('distribuidor_alterar_migracao', array($s218_id, $patrocinador_id), $resultado);
        
        return $resultado;
    }
}
