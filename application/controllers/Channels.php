<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Channels extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('channels_lib');
        $this->userHasAccess('settings');

        $this->is_child_account = $this->session->userdata('user_info')->is_child ?? 0;
    }



    function index()
    {
        self::v();
    }


    function v($page = 'on_channels', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'on_channels':
                $inner_content = $this->on_channels();
                break;          
            case 'child_channels':
                $inner_content = $this->child_channels();
                break;  
            default:
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['is_franchise'] = $this->user->is_franchise;

        $this->data['view_page'] = $page;
        $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id,$this->is_child_account);
        $this->data['channels'] = $channels;
        if($this->is_child_account == 0){
            $this->layout('channels/view');
        }else{
            $this->data['is_child_account'] = $this->is_child_account;
           $this->layout('channels/child/index');
        }

       
    }

    public function on_channels(){
        $channels = $this->channels_lib->getChannelsByUserIDOwn($this->user->account_id,$this->is_child_account);
        $this->data['channels'] = $channels;
        return $this->load->view('channels/index', $this->data, true);

    }


    public function child_channels(){

        $channels = $this->channels_lib->getChannelsByUserIDChild($this->user->account_id,$this->is_child_account);
        $this->data['channels'] = $channels;
        $this->data['is_child_account'] = $this->is_child_account;
        return $this->load->view('channels/child/index', $this->data, true);
            
    }


    // public function index()
    // {  
    //     $channels = $this->channels_lib->getChannelsByUserID($this->user->account_id,$this->is_child_account);
    //     $this->data['channels'] = $channels;
        
    //     if($this->is_child_account == 0){
    //         $this->layout('channels/index');
    //     }else{
    //         $this->layout('channels/child/index');
    //     }
        
    // }

    function add($channel = false)
    {
        switch ($channel) {
            case 'shopify':
                $this->add_shopify();
                break;
            case 'woocommerce':
                $this->add_woocommerce();
                break;
            case 'magento2':
                $this->add_magento2();
                break;
            case 'storehippo':
                $this->add_storehippo();
                break;
            case 'kartrocket':
                $this->add_kartrocket();
                break;
            case 'franchise_api':
                $this->franchise_api();
                break;
            case 'franchise_user_api':
                $this->franchise_user_api();
                break;    
            case 'custom_api':
                $this->custom_api();
                break; 
            case 'amazon':
                $this->add_amazon();
                break;       
            default:
                if($this->is_child_account == 0){
                    $this->layout('channels/add');
                }else{
                    $this->layout('channels/child/add');
                }   
        }
    }

    function edit($id = false)
    {
        if (!$id)
            redirect('channels', true);
        $channel = $this->channels_lib->getByID($id);
        if (empty($channel) || $channel->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('channels', true);
        }
        switch ($channel->channel) {
            case 'shopify':
                $this->add_shopify($id);
                break;
            case 'woocommerce':
                $this->add_woocommerce($id);
                break;
            case 'magento2':
                $this->add_magento2($id);
                break;
            case 'storehippo':
                $this->add_storehippo($id);
                break;
            case 'kartrocket':
                $this->add_kartrocket($id);
                break;
            case 'kwikfunnels':
                $this->add_kwikfunnels($id);
                break; 
            case 'amazon':
                $this->add_amazon($id);
                break;       
            default:
                redirect('channels', true);
        }
    }

    function delete($channel_id = false)
    {

        if (!$channel_id)
            return false;

        $channel = $this->channels_lib->getByID($channel_id);

        if (empty($channel) || $channel->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('channels', true);
        }
       if($channel->channel=='amazon')
       {
        $this->channels_lib->update($channel_id,array('status'=>2));
       }
       else
       {
        $this->channels_lib->delete($channel_id);
       }

        $this->session->set_flashdata('success', 'Channel Deleted');
        redirect('channels', true);
    }

    private function add_shopify($id = false)
    {   
        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_validate_shopify_url'
            ),
            array(
                'field' => 'api_key',
                'label' => 'API Key',
                'rules' => 'trim|required|min_length[2]|max_length[200]|alpha_dash'
            ),
            array(
                'field' => 'api_password',
                'label' => 'API Password',
                'rules' => 'trim|required|min_length[2]|max_length[200]|alpha_dash|differs[api_key]'
            ),
            array(
                'field' => 'shared_secret',
                'label' => 'Shared Secret',
                'rules' => 'trim|required|min_length[2]|max_length[200]|alpha_dash'
            ),
            array(
                'field' => 'auto_fulfill',
                'label' => 'Fulfill Orders',
                'rules' => 'trim'
            ),
            array(
                'field' => 'auto_cancel',
                'label' => 'Cancel Orders',
                'rules' => 'trim'
            ),
            array(
                'field' => 'auto_cod_paid',
                'label' => 'Mark as Paid',
                'rules' => 'trim'
            ),
            array(
                'field' => 'accept_fulfilled',
                'label' => 'Accept Fulfilled',
                'rules' => 'trim'
            ),
        );

        if (!empty($channel) && $channel->integration_type == 'auto') {
            $config = array(
                array(
                    'field' => 'channel_name',
                    'label' => 'Channel Name',
                    'rules' => 'trim|required|min_length[2]|max_length[200]'
                ),
                array(
                    'field' => 'auto_fulfill',
                    'label' => 'Fulfill Orders',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'auto_cancel',
                    'label' => 'Cancel Orders',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'auto_cod_paid',
                    'label' => 'Mark as Paid',
                    'rules' => 'trim'
                ),
                array(
                    'field' => 'accept_fulfilled',
                    'label' => 'Accept Fulfilled',
                    'rules' => 'trim'
                ),
            );
        }

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            if (!empty($channel) && $channel->integration_type == 'auto') {
                $save = array(
                    'user_id' => $this->user->account_id,
                    'channel' => 'shopify',
                    'channel_name' => $this->input->post('channel_name'),
                    'auto_fulfill' => ($this->input->post('auto_fulfill') == '1') ? '1' : '0',
                    'auto_cancel' => ($this->input->post('auto_cancel') == '1') ? '1' : '0',
                    'auto_cod_paid' => ($this->input->post('auto_cod_paid') == '1') ? '1' : '0',
                    'channel_child_id' => isset($this->is_child_account) ? $this->is_child_account : '0',
                    'accept_fulfilled' => ($this->input->post('accept_fulfilled') == '1') ? '1' : '0',
                );
            } else {
                $save = array(
                    'user_id' => $this->user->account_id,
                    'channel' => 'shopify',
                    'channel_name' => $this->input->post('channel_name'),
                    'api_field_1' => $this->format_shopify_url($this->input->post('host')),
                    'api_field_2' => $this->input->post('api_key'),
                    'api_field_3' => $this->input->post('api_password'),
                    'api_field_4' => $this->input->post('shared_secret'),
                    'auto_fulfill' => ($this->input->post('auto_fulfill') == '1') ? '1' : '0',
                    'auto_cancel' => ($this->input->post('auto_cancel') == '1') ? '1' : '0',
                    'auto_cod_paid' => ($this->input->post('auto_cod_paid') == '1') ? '1' : '0',
                    'channel_child_id' => isset($this->is_child_account) ? $this->is_child_account : '0',
                    'accept_fulfilled' => ($this->input->post('accept_fulfilled') == '1') ? '1' : '0',
                
                );
            }


            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
                do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }

            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        if($this->is_child_account == 0){
            $this->layout('channels/add_shopify');
        }else{
            $this->layout('channels/child/add_shopify');
        }
        
    }

    private function add_woocommerce($id = false)
    {

        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_validate_woocommerce_url'
            ),
            array(
                'field' => 'api_key',
                'label' => 'Consumer Key',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'api_password',
                'label' => 'Consumer Secret',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'status_to_fetch[]',
                'label' => 'Order Status to Fetch',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'push_status[]',
                'label' => 'Fulfillment Order Status',
                'rules' => 'trim'
            ),
            array(
                'field' => 'cod_titles',
                'label' => 'COD Payment Titles',
                'rules' => 'trim|required|min_length[2]|max_length[1000]'
            ),
            array(
                'field' => 'prepaid_separator',
                'label' => 'Prepaid Payment Separator',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'prepaid_titles',
                'label' => 'Prepaid Payment Titles',
                'rules' => 'trim|required|min_length[2]|max_length[1000]'
            ),
            array(
                'field' => 'auto_fulfill',
                'label' => 'Fulfill Orders',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'channel' => 'woocommerce',
                'channel_name' => $this->input->post('channel_name'),
                'api_field_1' => $this->input->post('host'),
                'api_field_2' => $this->input->post('api_key'),
                'api_field_3' => $this->input->post('api_password'),
                'status_to_fetch' => strtolower(implode(',', $this->input->post('status_to_fetch'))),
                'push_status_multiple' => json_encode($this->input->post('push_status')),
                'cod_titles' => strtolower(implode(',', array_map('trim', explode(',', $this->input->post('cod_titles'))))),
                'prepaid_titles' => strtolower(implode(',', array_map('trim', explode(',', $this->input->post('prepaid_titles'))))),
                'prepaid_separator' => strtolower($this->input->post('prepaid_separator')),
                'auto_fulfill' => ($this->input->post('auto_fulfill') == '1') ? '1' : '0',
            );


            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
                do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }

            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_woocommerce');
    }

    private function add_magento2($id = false)
    {

        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_magento_validate_url'
            ),
            array(
                'field' => 'consumer_api_key',
                'label' => 'Username',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'consumer_api_secret',
                'label' => 'Password',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'status_to_fetch[]',
                'label' => 'Order Status to Fetch',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'cod_titles',
                'label' => 'COD Payment Titles',
                'rules' => 'trim|required|min_length[2]|max_length[1000]'
            ),
            array(
                'field' => 'prepaid_separator',
                'label' => 'Prepaid Payment Separator',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'prepaid_titles',
                'label' => 'Prepaid Payment Titles',
                'rules' => 'trim|required|min_length[2]|max_length[1000]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'channel' => 'magento2',
                'channel_name' => $this->input->post('channel_name'),
                'api_field_1' => $this->input->post('host'),
                'api_field_2' => $this->input->post('consumer_api_key'),
                'api_field_3' => $this->input->post('consumer_api_secret'),
                'status_to_fetch' => strtolower(implode(',', $this->input->post('status_to_fetch'))),
                'cod_titles' => strtolower(implode(',', array_map('trim', explode(',', $this->input->post('cod_titles'))))),
                'prepaid_titles' => strtolower(implode(',', array_map('trim', explode(',', $this->input->post('prepaid_titles'))))),
                'prepaid_separator' => strtolower($this->input->post('prepaid_separator')),
            );

            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
                do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }

            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_magento2');
    }

    private function add_storehippo($id = false)
    {

        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]|alpha_dash'
            ),
            array(
                'field' => 'api_key',
                'label' => 'Access Key',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'channel' => 'storehippo',
                'channel_name' => $this->input->post('channel_name'),
                'api_field_1' => $this->input->post('host'),
                'api_field_2' => $this->input->post('api_key'),
            );

            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
                do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }

            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_storehippo');
    }

    private function add_kartrocket($id = false)
    {

        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_validate_woocommerce_url'
            ),
            array(
                'field' => 'api_key',
                'label' => 'API Key',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'auto_fulfill',
                'label' => 'Fulfill Orders',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'channel' => 'kartrocket',
                'channel_name' => $this->input->post('channel_name'),
                'api_field_1' => $this->input->post('host'),
                'api_field_2' => $this->input->post('api_key'),
                'auto_fulfill' => ($this->input->post('auto_fulfill') == '1') ? '1' : '0',
            );

            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
                do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }

            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_kartrocket');
    }

    public function validate_woocommerce_url($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL, FILTER_FLAG_SCHEME_REQUIRED)) {
            $this->form_validation->set_message('validate_woocommerce_url', 'Please enter a valid URL in format http://yourstore.com or https://yourstore.com');
            return FALSE;
        } else {
            return true;
        }
    }

    public function validate_shopify_url($url)
    {
        $this->form_validation->set_message('validate_shopify_url', 'Please enter a valid store URL in format yourstore.shopify.com');

        if (empty($url))
            return false;

        $url = $this->format_shopify_url($url);

        if (!preg_match("/\.myshopify\.com/", $url))
            return false;


        return true;
    }

    private function format_shopify_url($url = false)
    {
        if (empty($url))
            return false;

        if (!empty(parse_url($url, PHP_URL_HOST)))
            $url = parse_url($url, PHP_URL_HOST);
        else
            $url = parse_url($url, PHP_URL_PATH);

        $url = preg_replace('/https?:\/\/(www\.)?/', '', rtrim($url, '/'));
        $url = str_replace('www.', '', $url);

        return $url;
    }
    private function add_kwikfunnels($id = false)
    {

        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
        }
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'host',
                'label' => 'Store URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_validate_url'
            ),
            array(
                'field' => 'api_key',
                'label' => 'Consumer Key',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'api_password',
                'label' => 'Consumer Secret',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            )
          
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $save = array(
                'user_id' => $this->user->account_id,
                'channel' => 'kwikfunnels',
                'channel_name' => $this->input->post('channel_name'),
                'api_field_1' => $this->input->post('host'),
                'api_field_2' => $this->input->post('api_key'),
                'api_field_3' => $this->input->post('api_password')
            );
            if ($id) {
                $this->channels_lib->update($id, $save);
                do_action('channel.update', $id);
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
                redirect('channels/edit', true);
            } else {
                $new_id = $this->channels_lib->create($save);
               do_action('channel.create', $new_id);
                $this->session->set_flashdata('success', 'Channel Created Successfully');
                redirect('channels/edit/'.$new_id.'?status=success', true);
            }
            
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_kwikfunnels');
    }
    public function validate_url($url)
    {
        if(filter_var($url, FILTER_VALIDATE_URL) === false){
        $this->form_validation->set_message('validate_url', 'Please enter a valid URL in format https://yourstore.kwikfunnels.com ');
        return false;
        } else {
        return true;
        }
    }

    public function magento_validate_url($url)
    {
        if(filter_var($url, FILTER_VALIDATE_URL) === false){
        $this->form_validation->set_message('validate_url', 'Please enter a valid URL in format https://yourstore.com ');
        return false;
        } else {
        return true;
        }
    }

private function custom_api($id=false)
{
    $this->layout('channels/add_customapi');
}

private function franchise_api($id=false)
{
    $this->layout('channels/franchise_api');
}

private function franchise_user_api($id=false)
{
    $this->layout('channels/franchise_user_api');
}

private function add_amazon($id = false)
    {
        $this->load->model('amazon_model');
        if ($id) {
            $channel = $this->channels_lib->getByID($id);
            $this->data['channel'] = $channel;
            
        }

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'channel_name',
                'label' => 'Channel Name',
                'rules' => 'trim|required|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'amazon_seller_id',
                'label' => 'Amazon Seller Id',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'amazon_auth_token',
                'label' => 'Auth Token',
                'rules' => 'trim|required'
            ),
           
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

          
            $save = array(
                'user_id'       => $this->user->account_id,
                'channel'       => 'amazon',
                'channel_name'  => trim($this->input->post('channel_name')),
                'api_field_3'   => trim($this->input->post('amazon_seller_id')),
                'api_field_6'   => trim($this->input->post('amazon_auth_token')),
                'status'=> ($channel->status) ? $channel->status : '0'
                );

            if ($id) {
                $this->channels_lib->update($id, $save);
                
                $this->session->set_flashdata('success', 'Channel Updated Successfully');
            } else {
                $new_id = $this->channels_lib->create($save);
             
                
                $this->session->set_flashdata('success', 'Channel Created Successfully');
            }
            redirect('channels', true);
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->layout('channels/add_amazon');
    }

}
