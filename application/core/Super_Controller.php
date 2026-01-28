<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Super_Controller extends CI_Controller {

    private $user;

    function __construct() {
        parent::__construct();
    }

    protected function is_logged_in() {
        if ($this->session->userdata('is_logged'))
            return true;
        return false;
    }

    public function get_user_data($key = "") {
        $user_data = $this->session->userdata('ss_user');
        if ($key != "" && $user_data != false)
            return (isset($user_data[$key])) ? $user_data[$key] : false;
        else
            return $user_data;
    }

    public function set_user($user) {
        $this->user = $user;
    }

    public function uri_parameter($key) {
        $uri_array = $this->uri->uri_to_assoc();
        if (array_key_exists($key, $uri_array)) {
            return $uri_array[$key];
        }
        return false;
    }

}

class Anunciante_Controller extends Super_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->is_logged_in())
            redirect('auth/login');
    }

    protected function is_logged_in() {
        if ($this->session->userdata('is_anunciante'))
            return true;
        return false;
    }

}

class Distribuidor_Controller extends Super_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->is_logged_in())
            redirect('auth/login');
    }

    protected function is_logged_in() {
        if ($this->session->userdata('is_distribuidor'))
            return true;
        return false;
    }

}

class Blog_Controller extends Super_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->is_logged_in())
            redirect('blog/login');
    }

    protected function is_logged_in() {
        if ($this->session->userdata('is_blog'))
            return true;
        return false;
    }

}
