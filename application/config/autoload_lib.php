<?php

defined('BASEPATH') or exit('No direct script access allowed');

$config['autoload_libraries'] = array(
    'process/process_backend',
    'segment_lib',
    'apps/ivr_lib',
    'apps/checkouts_lib',
);

$config['autoload_libraries_sellers'] = array(
    'allocation_lib',
);
