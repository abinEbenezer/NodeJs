<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dash extends Caller_controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->layout('dash/index');
    }
}
