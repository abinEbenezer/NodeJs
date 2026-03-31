<?php
 defined('BASEPATH') or exit('No direct script access allowed');
 
 require APPPATH . 'libraries/RestController.php';
 
 class Courier extends RestController
 {
     var $account_id = false;
 
     public function __construct()
     {
 
         parent::__construct('rest_app');
 
         $this->validateAPIToken();
         $this->load->library('courier_lib');
     }
 
     private function validateAPIToken()
     {
         $this->load->library('jwt_lib');
 
         try {
             $api_data = $this->jwt_lib->validateAPI();
 
             if ($api_data->parent_id == '0')
                 $this->account_id = $api_data->user_id;
             else
                 $this->account_id = $api_data->parent_id;
         } catch (Exception $e) {
             $this->response([
                 'status' => false,
                 'message' => $e->getMessage(),
             ], 401);
         }
     }

     function index_get()
     {
         $courier = $this->courier_lib->showingToUsers();
         if(empty($courier)){
             $this->response([
                 'status' => false,
                 'message' => 'No records found'
             ], 404);
         }
         $this->response([
             'status' => true,
             'data' => $courier
         ], 200); 
     }
 }