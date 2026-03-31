<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dash extends Admin_controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $this->layout('dash/index');
    }
    public function channels()
    {
        $this->layout('dash/channels');
    }
}
