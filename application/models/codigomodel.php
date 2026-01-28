<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class CodigoModel extends Super_Model {

    protected $table_name = "codigo";
    protected $primary_key = "id";
    
    
    public function codigo_verificar($codigo) {
        $resultado = null;
        $this->call('codigo_verificar', array($codigo), $resultado);
        return $resultado;
    }
    
    /*
     * O parâmetro $s218 serve para indicar se os códigos vão ser criados a partir do SA, ou do S218.
     * Caso sejam criados a partir do S218, é passado o valor 1 no parâmetro $s218, caso contrário,
     * é só deixar como 0.
     * */
    public function codigo_inserir($distribuidor_id, $quantidade, $s218 = 0) {
    	$resultado = null;
    	$this->call('codigo_inserir', array($distribuidor_id, $quantidade, $s218), $resultado);
    	
    	return $resultado;
    }
}