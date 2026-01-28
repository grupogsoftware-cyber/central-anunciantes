<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (!function_exists('thumbnail_name')) {

    function thumbnail_name($source) {
        $location = substr($source, 0, strrpos($source, '.'));
        $location .= '_thumb.' . end(explode('.', $source));
        return $location;
    }

}

if (!function_exists('remove_thumbnail_name')) {

    function remove_thumbnail_name($source) {
        return str_replace('_thumb', '', $source);
    }

}