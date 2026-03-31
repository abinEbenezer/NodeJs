<?php

defined('BASEPATH') or exit('No direct script access allowed');

class User_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();
        $this->CI->load->model('user_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->user_model, $method)) {
            throw new Exception('Undefined method user_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->user_model, $method], $arguments);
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
            if ($this->CI->user_model->getByEmail($save_data['email'])) { //account exists
                $this->error = 'Account with this email already exists';
                return false;
            }

        $this->CI->user_model->update($id, $save_data);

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
        if (!empty($save_data['email']))
            if ($this->CI->user_model->getByEmail($save_data['email'])) { //account exists
                $this->error = 'Account with this email already exists';
                return false;
            }

        //check if account with mobile exists
        if (!empty($save_data['phone']))
            if ($this->CI->user_model->getByMobile($save_data['phone'])) { //account exists
                $this->error = 'Account with this mobile number already exists';
                return false;
            }

        $this->CI->load->helper('cookie');
        $ref_id = get_cookie('ref_id');
        if (!empty($ref_id) && is_numeric($ref_id)) {
            $save_data['referral_id'] = $ref_id;
        }

        $lead_source = get_cookie('utm_source');
        if (!empty($lead_source)) {
            $save_data['lead_source'] = $lead_source;
        }

        if (!$new_user_id = $this->CI->user_model->create($save_data)) {
            $this->error = 'Unable to create account';
            return false;
        }
        //--regarding Sales CRM Lead--//
        $this->create_lead($new_user_id);
        return $new_user_id;
    }

    function user_login($email = false, $password = false)
    {
        if (!$email || !$password) {
            $this->error = 'Invalid email or password';
            return false;
        }

        //get user form databse
        $user = $this->CI->user_model->userByEmailPassword($email, sha1($password));
        if (empty($user) || $user->status == '0') {
            $this->error = 'Invalid email or password';
            return false;
        }

        // if (!empty($user) && $user->is_franchise =='no')
        // {
        //     redirect('https://shipment.xpressbees.com/', true);
        // }

        $save_session = (object) array(
            'user_id' => $user->id,
            'expire' => time() + 14400,
            'verified' => $user->verified,
            'is_franchise' => $user->is_franchise,
        );

        $this->CI->auth->save_session($save_session);
        return $user;
    }

    function userApiLogin($email = false, $password = false)
    {
        if (!$email || !$password) {
            $this->error = 'Invalid email or password';
            return false;
        }
        $user = $this->CI->user_model->userByEmailPassword($email, sha1($password));
        if (empty($user))
        {
            $this->error = 'Invalid email or password';
            return false;
        }
        if (!empty($user) && $user->status == '0' || $user->is_franchise =='yes')
        {
            $this->error = 'Franchise, you have not authorised to login.';
            return false;
        }
        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'email' => $user->email
        );
        return $token = $this->CI->jwt_lib->encode($jwt_data, 10800);
    }

    function userApiLoginfranchise($email = false, $password = false)
    {
        if (!$email || !$password) {
            $this->error = 'Invalid email or password';
            return false;
        }
        $user = $this->CI->user_model->userByEmailPasswordfranchise($email, sha1($password));

        if (empty($user)) {
            $this->error = 'You have not authorised to login.';
            return false;
        }
        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'email' => $user->email
        );
        return $token = $this->CI->jwt_lib->encode($jwt_data, 10800);
    }

    function userApiLoginfranchisetest($userid = false)
    {
        // if (!$email || !$password) {
        //     $this->error = 'Invalid email or password';
        //     return false;
        // }
        $user = $this->CI->user_model->userByEmailPasswordfranchisetest($userid);

        if (empty($user)) {
            $this->error = 'You have not authorised to login.';
            return false;
        }
        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'email' => $user->email
        );
        
       // pr($jwt_data,1);
        return $token = $this->CI->jwt_lib->encode($jwt_data, (365 * 24 * 60 * 60));
    }

    function forgot_password($email = false)
    {
        if (!$email) {
            $this->error = 'Invalid Email';
            return false;
        }

        //check if user account exists with this email
        if (!$user = $this->CI->user_model->getByEmail($email)) { //No account exists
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
            'token' => $token,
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

        $user = $this->CI->user_model->getById($token_data->data->user_id);

        if (!empty($user) && $user->is_franchise =='no' && $user->login_role != '1')
        {
            redirect('https://shipment.xpressbees.com/', true);
        }

        return $token_data->data;
    }

    function resetPassword($token = false, $password = false)
    {
        if (!$user = self::validatePasswordResetToken($token))
            return false;

        $user_id = $user->user_id;
        $password = sha1($password);

        if (!$this->CI->user_model->savePassword($user_id, $password)) {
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

    function create_lead($user_id = false)
    {
        if (!$user_id)
            return false;
        $user = $this->getByID($user_id);
        if (empty($user) || $user->is_franchise == 'yes')
            return false;
        // Nimbus to Sales CRM from API
        $this->CI->load->library('nimbus_sales_crm');
        $lead = new Nimbus_sales_crm();
        $lead->setFName($user->fname);
        $lead->setLName($user->lname);
        $lead->setEmail($user->email);
        $lead->setPhone($user->phone);
        $lead->setCompany($user->company_name);
        $lead->setSource(($user->lead_source) ? $user->lead_source : 'organic');
        $lead->setStatus(($user->status == '1') ? 'Active' : 'New');
        $lead->setShippingVolume($user->shipping_volume);
        $lead->createLead();
        return true;
    }


    function logout()
    {
        $this->CI->auth->destroy();
        return true;
    }

    function commonuserApiLogin($email = false, $password = false)
    {
        if (!$email || !$password) {
            $this->error = 'Invalid email or password';
            return false;
        }
        $user = $this->CI->user_model->userByEmailPassword($email, sha1($password));
        if (empty($user))
        {
            $this->error = 'Invalid email or password';
            return false;
        }
        $this->CI->load->library('jwt_lib');
        $jwt_data = array(
            'user_id' => $user->id,
            'parent_id' => $user->parent_id,
            'is_franchise' => $user->is_franchise,
            'email' => $user->email
        );
        return $token = $this->CI->jwt_lib->encode($jwt_data, 10800);
    }

    function getLoginToken($user_id = false)
    {
        
        if (!$user_id)
            return false;

        $this->CI->load->library('profile_lib');
        $this->CI->load->library('jwt_lib');
        $jwt = new JWT_lib();
        $userData = $this->getById($user_id);
        $companyData = $this->CI->profile_lib->profile_details($user_id);
        $jwt_data = array(
            'user_id'           => $user_id,
            'fname'             => $userData->fname,
            'lname'             => $userData->lname,
            'email'             => $userData->email,
            'password'          => $userData->password,
            'company_name'      => $userData->company_name,
            'phone'             => $userData->phone,
            'warehouse_name'    => $userData->company_name,
            'warehouse_no'      => $companyData->cmp_office_phone,
            'warehouse_address' => $companyData->cmp_address,
            'warehouse_city'    => $companyData->cmp_city,
            'warehouse_state'   => $companyData->cmp_state,
            'warehouse_pincode' => $companyData->cmp_pincode,
            'company_email'     => $companyData->cmp_email,
            'company_pan'       => $companyData->cmp_pan,
            'company_gstno'     => $companyData->cmp_gstno,
            'company_tanno'     => $companyData->cmp_tanno,
            'accholder_name'    => $companyData->cmp_accntholder,
            'acc_no'            => $companyData->cmp_accno,
            'acc_type'          => $companyData->cmp_acctype,
            'bank_name'         => $companyData->cmp_bankname,
            'bank_branch'       => $companyData->cmp_bankbranch,
            'bank_ifsc'         => $companyData->cmp_accifsc,
            'company_type'      => $companyData->companytype,
            'document_type'     => $companyData->document_type,
            'kycdoc_id'         => $companyData->kycdoc_id,
            'kycdoc_name'       => $companyData->kycdoc_name,
            'cmppanno'          => $companyData->cmppanno,
            'cmppanname'        => $companyData->cmppanname,
        );
        return $token = $jwt->encode($jwt_data);
    }

    function getLoginTokenecom($user_id = false)
    {
        
        if (!$user_id)
            return false;
        $this->CI->load->library('jwt_lib');
        $jwt = new JWT_lib();
        $userData = $this->getById($user_id);
        $jwt_data = array(
            'user_id' => $user_id,
            'fname' => $userData->fname,
            'lname' => $userData->lname,
            'email' => $userData->email,
            'password' => $userData->password,
        );
        return $token = $jwt->encode($jwt_data);
    }

    function getUserByEmailAndId($user_id = false, $email = false)
    {
        
        $user = $this->CI->user_model->userByEmailAndId($user_id, $email);

            if (empty($user))
            {
                return 0;
            }else if($user->is_franchise == 'no'){
                return 0;
            }else{
                return 1;
            }
    }

    function blocked_unblock_by_toPay($user_id = false)
    {       
            $day = date('d');
           
            if($day < 15){
                $month = date('M Y', strtotime("last day of -2 month"));
                // $last_date = strtotime("last day of previous  month",mktime(23,59,59)); 
                $last_date = strtotime("last day of -2 month", mktime(23,59,59)); 
                $everyMonth16Date = strtotime(date('Y-m-16 00:00:00',$last_date));
                $start_date = $everyMonth16Date;
                $end_date =  $last_date;
            }else{
                $month = date('M Y', strtotime("last month"));
                $start_date = strtotime("first day of last month midnight");
                $end_date = strtotime('+14 days 23:59:59',$start_date);

            }
            // $this->load->library('user_lib');
            $getToPayLogs = $this->getUsersToPayLogs($user_id);
            $getLastBalance = $this->getLastBalance($user_id);
            $log = new Logs();
            $log->create('ToPay_Logs'.$user_id, 'Request Logs', $getToPayLogs, 'topay_');
            if(empty($getToPayLogs))
                return false;
        
            $update_array = [];
            $balance = $getLastBalance->wallet_balance ?? 0;
            $total_recharge = $getLastBalance->recharge_total_amount ?? 0;
            $topay_amount = 0;
            $block_status = '0';
           
            foreach($getToPayLogs as $i=> $log)
            {
                // echo $log->first_day_month .'--'. $start_date .'--'. $log->last_day_month .'--'.$end_date .'--'. $log->month==$month .'--'. $log->paid.'<br>';
                if($i == 0){
                    $topay_amount = abs($balance) - $total_recharge;
                }else{
                   $topay_amount = (round($topay_amount, 2)-round($getToPayLogs[$i-1]->invoice_amount, 2));
              }
                $log->wallet_balance = $topay_amount;
                if($log->wallet_balance <=0)
                {
                    $log->paid = '1';
                }
                
                // echo $log->first_day_month .'--'. $start_date .'--'. $log->last_day_month .'--'.$end_date .'--'. $log->month==$month .'--'. $log->paid.'<br>';
                if($log->first_day_month == $start_date && $log->last_day_month ==$end_date && $log->month==$month && $log->paid=='0')
                {
                    $block_status = '1';
                }
                    
                
                $update_array[] = $log;                
            }
            
            // echo $block_status==0 ? 'Status UNBlocked':'Status Blocked'.'<br>';
            // pr($getToPayLogs);
            // echo '<br>--------------------------------------------------------------<br>';
            // pr($update_array, 1);
            $this->batchUpdate($update_array);
            $this->update($user_id, ['block_status'=>$block_status]);
        }

    function sendOTPViaEmail($userId= false,$otp=false)
    {
        if (!$userId)
            return false;

        $user = $this->getByID($userId);
        $subject='Login OTP From Xpressbees';
        $message = "<h4>Hi " . $user->fname . " " . $user->lname . "! </b></h4>";
        $message .= "<p>Use the following one-time password (OTP) to sign in to your Xpressbees account.";
        $message .= "<h4>" .$otp. "</b></b></h4>";
        $message .= "<p>Thanks & Regards</p>";
        $message .= "<p>Xpressbees Tech Team</p>";
        $this->send_generate_email($user->email,$subject, $message);
        return true;
    }
    function send_generate_email($emailId, $subject, $message)
    {
        $this->CI->load->library('email_lib');
        $email = new Email_lib();
        $email->to($emailId);
        $email->subject($subject);
        $email->message($message);
        $email->send();
        return true;
    }
}

