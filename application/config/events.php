<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$config['rabbitmq'] = array(
    'host' => getenv('rabbitmq_host'),
    'port' => getenv('rabbitmq_port'),
    'user' => getenv('rabbitmq_user'),
    'pass' => getenv('rabbitmq_pass'),
    'vhost' => getenv('rabbitmq_vhost')
);
