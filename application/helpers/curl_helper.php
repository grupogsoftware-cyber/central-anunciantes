<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (!function_exists('run_curl')) {
    function run_curl($paramsNumber, $params, $ci) {
        $username = md5($ci->config->item('username'));
        $password = md5($ci->config->item('password'));
        $curl_handle = curl_init();
        curl_setopt($curl_handle, CURLOPT_URL, $ci->config->item('url'));
        curl_setopt($curl_handle, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($curl_handle, CURLOPT_USERPWD, $username . ':' . $password);
        curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl_handle, CURLOPT_POST, $paramsNumber);
        curl_setopt($curl_handle, CURLOPT_POSTFIELDS, $params);
        $buffer = curl_exec($curl_handle);
        curl_close($curl_handle);
        $return = json_decode($buffer);

        return $return;
    }
}
