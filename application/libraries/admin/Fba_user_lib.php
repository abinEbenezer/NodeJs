<?php
 
 use Firebase\JWT\JWT;
 
 defined('BASEPATH') or exit('No direct script access allowed');
 
 class Fba_user_lib extends MY_lib
 {
 
     public function __construct()
     {
         parent::__construct();
         $this->CI->load->model('admin/Fba_user_model');
     }
 
     public function __call($method, $arguments)
     {
         if (!method_exists($this->CI->Fba_user_model, $method)) {
             throw new Exception('Undefined method user_model::' . $method . '() called');
         }
         return call_user_func_array([$this->CI->Fba_user_model, $method], $arguments);
     }
 
     function getTrelloURL($user_id = false)
     {
         if (!$user_id)
             return false;
 
         $user = $this->getByID($user_id);
 
         if (empty($user))
             return false;
 
         if (!empty($user->trello_card_url))
             return $user->trello_card_url;
 
         //generate the trello card
 
         $this->CI->load->library('trello');
         $description = "ID:{$user->id} \xA Name: {$user->fname} {$user->lname} \xA Mobile: {$user->phone}";
         $card = $this->CI->trello->create_card($user->company_name, $description);
         if (!$card)
             return false;
 
         $this->update($user_id, array('trello_card_id' => $card['id'], 'trello_card_url' => $card['url']));
 
         return $card['url'];
     }
 
     function getLoginToken($user_id = false)
     {
         if (!$user_id)
             return false;
 
         $this->CI->load->library('jwt_lib');
         $jwt = new JWT_lib();
         $jwt_data = array(
             'user_id' => $user_id,
         );
         return $token = $jwt->encode($jwt_data);
     }
 }