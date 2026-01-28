<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$config['image_library'] = 'gd2';
$config['maintain_ratio'] = TRUE;
$config['allowed_types'] = 'gif|jpg|png|jpeg';
$config['max_size'] = '3072';
$config['encrypt_name'] = TRUE;
$config['image_thumb_width'] = 400;
$config['image_thumb_height'] = 400;