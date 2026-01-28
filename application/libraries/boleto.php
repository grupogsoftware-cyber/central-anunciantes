<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Boleto {

    private $_CI;

    function __construct() {
        $this->_CI = & get_instance();
        $this->_CI->load->config('boleto', TRUE);
    }

    public function make($cliente, $endereco, $cidade, $estado, $cep, $valor, $numero) {
        $dadosboleto["sacado"] = $cliente;
        $dadosboleto["endereco1"] = $endereco;
        $dadosboleto["endereco2"] = "{$cidade} - {$estado} -  CEP: {$cep}";
        $dadosboleto["valor_boleto"] = number_format($valor, 2);  // Valor do Boleto - REGRA: Com vírgula e sempre com duas casas depois da virgula
        $dadosboleto["nosso_numero"] = $numero;  // Nosso numero sem o DV - REGRA: Máximo de 11 caracteres!
        $dadosboleto["numero_documento"] = $dadosboleto["nosso_numero"]; // Num do pedido ou do documento = Nosso numero
        $dadosboleto = array_merge($dadosboleto, $this->_CI->config->item('boleto'));

        include 'boletophp/boleto_bradesco.php';
    }
}
