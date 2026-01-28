<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (!function_exists('existe_usuario')) {
    function existe_usuario($usuario) {
        $_CI = & get_instance();
        $_CI->load->helper('curl_helper');
        $_CI->config->load('curl');
        $result = run_curl(2, array("acao" => $_CI->config->item('existe_usuario'), "usuario" => $usuario), $_CI);

        if (isset($result->response)) {
            /*if (!$result->response) {
                return $result->error;
            } else {*/
                return $result->response;
            //}
        } else {
            return 'Something has gone wrong';
        }
    }
}

if (!function_exists('inserir_distribuidor')) {
    function inserir_distribuidor($sa_id, $pat_id, $nome, $cpf, $email, $telefone, $celular, $cidade, $estado, $valor) {
        $_CI = & get_instance();
        $_CI->load->helper('curl_helper');
        $_CI->config->load('curl');
        
        $params = array(
            "acao" => $_CI->config->item('inserir_distribuidor')
           ,"sa_id" => $sa_id
           ,"pat_id" => $pat_id
           ,"nome" => $nome
           ,"cpf" => $cpf
           ,"email" => $email
           ,"telefone" => $telefone
           ,"celular" => $celular
           ,"cidade" => $cidade
           ,"estado" => $estado
           ,"valor" => $valor
        );
        
        $result = run_curl(11, $params, $_CI);

        if (isset($result->response)) {
            if (!$result->response) {
                return $result->error;
            } else {
                return $result->response;
            }
        } else {
            return 'Something has gone wrong';
        }
    }
}
