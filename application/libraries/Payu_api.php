<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payu_api
{
    protected $CI;
    protected $api_endpoint;
    protected $username;
    protected $password;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->api_endpoint = $this->CI->config->item('payment_ms_endpoint');
        // fallback / hardcoded credentials (keep in config if possible)
        $this->username = $this->CI->config->item('payu_api_username') ?: 'xb_franchise';
        $this->password = $this->CI->config->item('payu_api_password') ?: 'SdfqaxKgthu44G';
    }

    public function payUAuthToken()
    {
        if (empty($this->api_endpoint)) {
            $this->log_error('Missing payment_ms_endpoint configuration');
            return false;
        }

        $curl = curl_init();
        $auth_url = rtrim($this->api_endpoint, '/') . '/user/generate-token';

        curl_setopt_array($curl, array(
            CURLOPT_URL => $auth_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                'username' => $this->username,
                'password' => $this->password
            ]),
            CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($err) {
            $this->log_error('Auth request failed: ' . $err . ' (URL: ' . $auth_url . ')');
            return false;
        }

        if ($http_code != 200) {
            $this->log_error('Auth request returned HTTP ' . $http_code . ' (URL: ' . $auth_url . '), Response: ' . substr($response, 0, 500));
            return false;
        }

        $res = json_decode($response, true);
        if (!empty($res) && !empty($res['status']) && $res['status'] === true && !empty($res['data'])) {
            if (!empty($res['data']['data'])) {
                return $res['data']['data'];
            }
            return $res['data'];
        }
        
        $this->log_error('Auth failed - Invalid response: ' . json_encode($res));
        return false;
    }

    public function CaptureOrder($user_id = false, $amount = false)
    {
        if (!$user_id || !$amount) {
            $this->log_error('CaptureOrder: Missing user_id or amount parameter');
            return false;
        }

        $token = $this->payUAuthToken();
        if (empty($token)) {
            $this->log_error('CaptureOrder: Failed to get auth token');
            return false;
        }

        // Fetch user data for firstname and email
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        
        if (empty($user)) {
            $this->log_error('CaptureOrder: User not found for user_id: ' . $user_id);
            return false;
        }

        // Generate a unique order_id locally (required by API)
        $order_id = 'FPU_' . uniqid() . '_' . $user_id;
        $additional_id = 'FPU_' . $user_id; // For reference in payment system

        // Build the complete payload with all required fields
        $order_data = array(
            'gateway' => 'payu',
            'amount' => round($amount, 2),
            'currency' => 'INR',
            'seller_id' => $user_id,
            'order_id' => $order_id,
            'additional_id' => $additional_id,
            'productinfo' => 'Security Deposit', // Default to security deposit
            'firstname' => !empty($user->first_name) ? $user->first_name : 'User',
            'email' => !empty($user->email) ? $user->email : 'noemail@example.com',
        );

        $curl = curl_init();
        $create_url = rtrim($this->api_endpoint, '/') . '/payment/create';

        curl_setopt_array($curl, array(
            CURLOPT_URL => $create_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($order_data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($err) {
            $this->log_error('CaptureOrder request failed: ' . $err . ' (URL: ' . $create_url . ')');
            return false;
        }

        if ($http_code != 200) {
            $this->log_error('CaptureOrder returned HTTP ' . $http_code . ' (URL: ' . $create_url . '), Response: ' . substr($response, 0, 500));
            return false;
        }

        $res = json_decode($response, true);
        if (!empty($res) && isset($res['code']) && $res['code'] == '200' && !empty($res['data'])) {
            $order_details = $res['data'];
            $returned_order_id = null;
            
            // Try to extract order_id from response
            if (is_array($order_details)) {
                if (!empty($order_details['order_id'])) {
                    $returned_order_id = $order_details['order_id'];
                } elseif (!empty($order_details['id'])) {
                    $returned_order_id = $order_details['id'];
                }
            } elseif (is_string($order_details)) {
                $returned_order_id = $order_details;
            }
            
            // If API returned an order_id, use that; otherwise use the local one
            if (!empty($returned_order_id)) {
                $this->log_error('CaptureOrder success - Returned order_id: ' . $returned_order_id);
                return (string) $returned_order_id;
            } else {
                // Fallback: return the locally generated order_id
                $this->log_error('CaptureOrder: API did not return order_id, using local: ' . $order_id . ', Response: ' . json_encode($order_details));
                return $order_id;
            }
        }

        $this->log_error('CaptureOrder failed - Response code: ' . (!empty($res['code']) ? $res['code'] : 'N/A') . ', Message: ' . (!empty($res['message']) ? $res['message'] : json_encode($res)));
        return false;
    }

    /**
     * Log errors to file for debugging
     */
    private function log_error($message)
    {
        $log_file = APPPATH . 'logs/payu_api_errors.log';
        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[$timestamp] $message\n";
        @file_put_contents($log_file, $log_entry, FILE_APPEND);
    }
}
