<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TestModel extends Super_Model {

    protected $table_name = "categoria";
    protected $primary_key = "pk_id";
    
    public function teste(){
        $return = null;
        $this->call('teste', array(15), $return);
        
        echo "<pre>";
        print_r($return);
        echo "</pre>";
        die();
    }
}