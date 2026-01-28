<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (!function_exists('message')) {

    function message($value, $prefix = '', $suffix = '') {
        if (isset($value) && $value != '') {
            return $prefix . $value . $suffix;
        }
        return null;
    }

}

if (!function_exists('to_number')) {

    function to_number($value) {
        if (is_int($value)) {
            return $value;
        }
        $remove_char = array(".", "-", "/", "_", "(", ")", " ");
        $return = str_replace($remove_char, '', $value);
        return $return;
    }

}

if (!function_exists('encrypt')) {

    function encrypt($value) {
        return crypt($value, '$2a$12$arOmcVoRqwqwertybDFHs$');
    }

}

if (!function_exists('string_to_url')) {

    function string_to_url($string) {
        $search = explode(",", "ç,æ,œ,á,é,í,ó,ú,à,è,ì,ò,ù,ä,ë,ï,ö,ü,ÿ,â,ê,î,ô,û,å,e,i,ø,u,ã,Ã,Ç,Á,É,Í,Ó,Ú,À,È,Ì,Ò,Ù,Ä,Ë,Ï,Ö,Ü,Ÿ,Â,Ê,Î,Ô,Û,Å,E,I,Ø,U");
        $replace = explode(",", "c,ae,oe,a,e,i,o,u,a,e,i,o,u,a,e,i,o,u,y,a,e,i,o,u,a,e,i,o,u,a,A,C,A,E,I,O,U,A,E,I,O,U,A,E,I,O,U,Y,A,E,I,O,U,A,E,I,O,U,A");
        $string = str_replace($search, $replace, $string);
        $string = strtolower($string);
        return url_title($string);
    }

}

if (!function_exists('recursive_mkdir')) {

    function recursive_mkdir($pathname) {
        if (!is_dir($pathname)) {
            return mkdir($pathname, 0777, TRUE);
        } else {
            return TRUE;
        }
    }

}

if (!function_exists('youtube_video_code')) {

    function youtube_video_code($url) {
        parse_str(parse_url($url, PHP_URL_QUERY), $array_vars);
        return $array_vars['v'];
    }

}

if (!function_exists('unlink_exists')) {

    function unlink_exists($filename) {
        if (file_exists($filename)) {
            return unlink($filename);
        }
        return true;
    }

}