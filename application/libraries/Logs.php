<?php

use Monolog\Logger;
use Monolog\Handler\StreamHandler;


class Logs
{
    public function __construct()
    {
    }

    function create($channel = 'log', $message = false, $data = array(), $user_id = false)
    {
        $data = json_encode($data);
        $log = new Logger($channel);
        $date = date('YmdH');

        if(!empty($user_id) ){
            $date = $user_id.'_'.$date;
         }

        $log->pushHandler(new StreamHandler("nimbuslogs/{$date}.log", $level = Logger::DEBUG, true, 0777));
        $log->debug($message . '=> ' . $data);
    }
}
