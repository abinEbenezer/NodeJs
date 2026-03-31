<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Customer_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('customer_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->customer_model, $method)) {
            throw new Exception('Undefined method customer_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->customer_model, $method], $arguments);
    }

    function update_user($id = false, $save_data = array())
    {
        if (!$id || empty($save_data)) {
            $this->error = 'Invalid Data';
            return false;
        }

        $user = $this->getByID($id);

        //encode password
        if (!empty($save_data['password']))
            $save_data['password'] = sha1($save_data['password']);

        //check if account with email exists
        if (!empty($save_data['email']) && $save_data['email'] != $user->email)
            if ($this->CI->customer_model->getByEmail($save_data['email'])) { //account exists
                $this->error = 'Account with this email already exists';
                return false;
            }

        $this->CI->customer_model->update($id, $save_data);

        return true;
    }

    function create_user($save_data = array())
    {
        if (empty($save_data)) {
            $this->error = 'Invalid Data';
            return false;
        }

        //encode password
        if (!empty($save_data['password']))
            $save_data['password'] = sha1($save_data['password']);

        //check if account with email exists
        // if (!empty($save_data['email']))
        //     if ($this->CI->customer_model->getByEmail($save_data['email'])) { //account exists
        //         $this->error = 'Account with this email already exists';
        //         return false;
        //     }

        // //check if account with mobile exists
        // if (!empty($save_data['phone']))
        //     if ($this->CI->customer_model->getByMobile($save_data['phone'])) { //account exists
        //         $this->error = 'Account with this mobile number already exists';
        //         return false;
        //     }

        // $this->CI->load->helper('cookie');
        // $ref_id = get_cookie('ref_id');
        // if (!empty($ref_id) && is_numeric($ref_id)) {
        //     $save_data['referral_id'] = $ref_id;
        // }

        // $lead_source = get_cookie('utm_source');
        // if (!empty($lead_source)) {
        //     $save_data['lead_source'] = $lead_source;
        // }

        if (!$new_user_id = $this->CI->customer_model->create($save_data)) {
            $this->error = 'Unable to create account';
            return false;
        }
        //--regarding Sales CRM Lead--//
       // $this->create_lead($new_user_id);
       $username = 'xb'.$save_data['parent_id'].$new_user_id;
       $this->CI->customer_model->update($new_user_id, ['username'=>$username]);
        return $new_user_id;
    }

    function user_login($username = false, $password = false)
    {
        if (!$username || !$password) {
            $this->error = 'Invalid username or password';
            return false;
        }

        //get user form databse
        $user = $this->CI->customer_model->userByEmailPassword($username, sha1($password));
        if (empty($user) || $user->status == '0' || $user->is_login == '0') {
            $this->error = 'Invalid username or password';
            return false;
        }

        $save_session = (object) array(
            'user_id' => $user->parent_id,
            'is_child'=>$user->id,
            'expire' => time() + 14400,
            //'verified' => $user->verified,
            'is_franchise' => 'yes',
        );
        
        $this->CI->auth->save_session($save_session);
        return $user;
    }

    function userApiLogin($username = false, $password = false)
    {
        if (!$username || !$password) {
            $this->error = 'Invalid username or password';
            return false;
        }

        //get user form databse
        $user = $this->CI->customer_model->userByEmailPassword($username, sha1($password));
        if (empty($user) || $user->status == '0') {
            $this->error = 'Invalid username or password';
            return false;
        }

        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'email' => $user->email
        );

        return    $token = $this->CI->jwt_lib->encode($jwt_data, 10800);
    }

    function forgot_password($email = false)
    {
        if (!$email) {
            $this->error = 'Invalid Email';
            return false;
        }

        //check if user account exists with this email
        if (!$user = $this->CI->customer_model->getByEmail($email)) { //No account exists
            $this->error = 'No account exists with this email';
            return false;
        }

        //get Token for this user

        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
        );
        $token = $this->CI->jwt_lib->encode($jwt_data);
        //send email with password reset link

        $send_data = array(
            'first_name' => $user->fname,
            'last_name' => $user->lname,
            'token' => 'customer/'.$token,
        );

        $this->sendForgotEmail($user->email, $send_data);

        return true;
    }

    function sendForgotEmail($to = false, $data = array())
    {
        if (!$to || empty($data))
            return false;

        $this->CI->load->library('email_lib');
        $email = new Email_lib();
        $email->to($to);
        $email->subject('Reset Your Password');
        $email->message($this->CI->load->view('emails/forgot_password', $data, true));
        $email->send();

        return true;
    }

    function validatePasswordResetToken($token = false)
    {
        if (!$token) {
            $this->error = 'Token is expired';
            return false;
        }

        $this->CI->load->library('jwt_lib');
        $token_data = $this->CI->jwt_lib->decode($token);
        if (empty($token_data)) {
            $this->error = 'Token is expired';
            return false;
        }

        return $token_data->data;
    }

    function resetPassword($token = false, $password = false)
    {
        if (!$user = self::validatePasswordResetToken($token))
            return false;

        $user_id = $user->user_id;
        $password = sha1($password);

        if (!$this->CI->customer_model->savePassword($user_id, $password)) {
            $this->error = 'Unable to update password';
            return false;
        }

        return true;
    }

    function userHaveAccess($user_id = false, $method = false)
    {
        if (!$user_id || !$method)
            return false;

        $method = strtolower($method);

        $user = $this->getByID($user_id);
        $permissions = explode(',', $user->permissions);

        if (empty($permissions) || !in_array($method, $permissions))
            return false;

        return true;
    }

    function createFetchAccountWithEmail($email = false, $data = array())
    {
        if (!$email)
            return false;

        if ($user = $this->getByEmail($email)) //account exists with email
            return $user->id;

        //create an account with this email
        $this->CI->load->helper('string_helper');
        $save = array(
            'email' => $email,
            'company_name' => !empty($data['company']) ? $data['company'] : '',
            'phone' => !empty($data['phone']) ? $data['phone'] : '',
            'password' => random_string('alnum', 8),
        );

        $user_id = $this->create_user($save);
        if (!$user_id)
            return false;

        return $user_id;
    }

    function logout()
    {
        $this->CI->auth->destroy();
        return true;
    }

    // validateEbn number
    // public function validateEbnThroughApi($ebill_number = false)
    // {

    //     if(!$ebill_number)
    //         return false;


    //     $curl = curl_init();
        
    //     curl_setopt_array($curl, array(
    //       CURLOPT_URL => 'https://ebn-api.xbees.in/api/ewaybillnumber/'.$ebill_number.'/validateEbnThroughNimbuspost',
    //       CURLOPT_RETURNTRANSFER => true,
    //       CURLOPT_ENCODING => '',
    //       CURLOPT_MAXREDIRS => 10,
    //       CURLOPT_TIMEOUT => 0,
    //       CURLOPT_FOLLOWLOCATION => true,
    //       CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //       CURLOPT_CUSTOMREQUEST => 'GET',
    //     ));
        
    //     $response = curl_exec($curl);
        
    //     curl_close($curl);
    //     $response = json_decode($response);

    //     return $response;
        
    // }


    public function validateEbnThroughApi($ebill_number = false)
    {
        if (!$ebill_number)
             return false;

        $payload = json_encode(['ewayBillList' => [(int)$ebill_number]]);
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://live-ebn-api.xbees.in/v1/ebn/fetchEwayBill',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
            // Add 'Authorization: Bearer <token>' if required
        ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        // $response = json_decode($response);

        $normalized = $this->formatEbnResponse($response, $ebill_number);
        return $normalized;

    }



public function formatEbnResponse($rawResponse, $ewayBillNo = null)
{
    $response = json_decode($rawResponse);
    $ewayBillNo = (string)($ewayBillNo ?? '');

    // Check new API format with 'code' and 'data'
    if (
        isset($response->code) &&
        $response->code == 200 &&
        isset($response->data) &&
        is_array($response->data) &&
        count($response->data) > 0
    ) {
        // Find first record matching the EBN
        foreach ($response->data as $item) {
            if ((string)$item->ewayBillNo === $ewayBillNo) {
             
                if (!empty($item->isValid)) {
                    return (object)[
                        'statusCode'   => 200,
                        'message'      => 'Valid EBN Number',
                        'isValid'      => $item->isValid,
                        'ewayBillDate' => date('Y-m-d H:i:s'),
                        'validUpto'    => isset($item->validUpto)
                            ? date('Y-m-d H:i:s', strtotime($item->validUpto . ' 12:00:00'))
                            : '',
                    ];
                } else {
                   
                    return (object)[
                        'statusCode'             => $response->statusCode ?? 202,
                        'ewayBillNo'             => $ewayBillNo,
                        'isEwayBillRequired'     => $item->isEwayBillRequired ?? '',
                        'isValid'                => $item->isValid ?? '',
                        'partAGenerationSuccess' => $item->partAGenerationSuccess ?? '',
                        'ebnCode'                => $item->ebnCode ?? '',
                        'ebnMessage'             => $item->ebnMessage ?? 'No data found for EwayBill: Please provide correct EwayBill',
                    ];
                }
            }
        }
    }

    // Fallback: Unknown or malformed response
    return (object)[
        'statusCode'             => $response->statusCode ?? 202,
        'ewayBillNo'             => $ewayBillNo,
        'isEwayBillRequired'     => '',
        'isValid'                => '',
        'partAGenerationSuccess' => '',
        'ebnCode'                => '',
        'ebnMessage'             => 'No data found for EwayBill: Please provide correct EwayBill',
    ];
}






}
