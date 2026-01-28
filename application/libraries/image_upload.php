<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Image_Upload {

    private $_CI;

    public function __construct() {
        $this->_CI = & get_instance();
        $this->_CI->load->library('upload');
        $this->_CI->load->library('image_lib');
        $this->_CI->load->config('image_upload', TRUE);
        $this->_CI->load->helper('image_upload');
    }

    public function upload($source_name) {
        $config = $this->_CI->config->item('image_upload');
        $config['upload_path'] = '.' . UPLOAD_PATH . date("Y/m/d/") . $this->_CI->get_user_data("anunciante_id");
        $this->_CI->upload->initialize($config);
        recursive_mkdir($config['upload_path']);
        if ($this->_CI->upload->do_upload($source_name)) {
            $upload_data = $this->_CI->upload->data();
            $start_pos = strpos($upload_data['full_path'], UPLOAD_PATH);
            $location = substr($upload_data['full_path'], $start_pos + strlen(UPLOAD_PATH));
            return array('success' => TRUE, 'content' => $location);
        }
        return array('success' => FALSE, 'content' => $this->_CI->upload->display_errors());
    }

    public function resize($width, $height, $source, $thumb = FALSE) {
        $config = $this->_CI->config->item('image_upload');
        $source = substr(UPLOAD_PATH, 1) . $source;
        $config['source_image'] = $source;
        $config['width'] = $width;
        $config['height'] = $height;
        if ($thumb) {
            $config['new_image'] = thumbnail_name($source);
        }else{
            $config['new_image'] = $source;
        }
        $this->_CI->image_lib->initialize($config);
        $this->_CI->image_lib->resize();
        unset($config);
    }

    public function upload_resize($source_name, $width, $height, $generate_thumb = FALSE) {
        $config = $this->_CI->config->item('image_upload');
        $resultado = $this->upload($source_name);
        
        if ($resultado['success'] === FALSE)
            return $resultado;
        $this->resize($width, $height, $resultado['content']);
        if ($generate_thumb)
            $this->resize($config['image_thumb_width'], $config['image_thumb_height'], $resultado['content'], TRUE);
        return array('success' => TRUE, 'content' => thumbnail_name($resultado['content']));
    }

    public function delete($file_name) {
        return (unlink_exists('resource/' . $file_name) || unlink_exists('resource/' . remove_thumbnail_name($file_name)));
    }

//    private function _thumbnail_name($source) {
//        $location = substr($source, 0, strrpos($source, '.'));
//        $location .= '_thumb.' . end(explode('.', $source));
//        return $location;
//    }
//
//    private function _remove_thumbnail_name($source) {
//        return str_replace('_thumb', '', $source);
//    }

}
