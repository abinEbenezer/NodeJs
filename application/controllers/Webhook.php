<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Webhook extends User_controller
{

    public function __construct()
    {
        parent::__construct();

        $this->userHasAccess('settings');
        $this->load->library('webhook_lib');
    }

    function index()
    {
        $webhooks = $this->webhook_lib->getUserAllWebhooks($this->user->account_id);
        $this->data['webhooks'] = $webhooks;
        $this->layout('webhook/index');
    }
    

    function add($id = false)
    {
        $webhook = array();

        if ($id) {
            $webhook = $this->webhook_lib->getByID($id);

            if (empty($webhook) || $webhook->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'No Records Found');
                redirect('webhook', true);
            }
        }

        $this->load->library('form_validation');
        $config = array(

            array(
                'field' => 'name',
                'label' => 'Webhook Name',
                'rules' => 'trim|required|min_length[2]|max_length[20]|alpha_numeric_spaces'
            ),
            array(
                'field' => 'url',
                'label' => 'Webhook URL',
                'rules' => 'trim|required|min_length[2]|max_length[200]|callback_validate_url'
            ),
            array(
                'field' => 'secret',
                'label' => 'Webhook Secret',
                'rules' => 'trim|min_length[2]|max_length[200]'
            ),
            array(
                'field' => 'status',
                'label' => 'Webhook Status',
                'rules' => 'trim|required|in_list[0,1,2]'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {

            $save = array(
                'user_id' => $this->user->account_id,
                'name' => $this->input->post('name'),
                'url' => $this->input->post('url'),
                'secret' => $this->input->post('secret'),
                'status' => $this->input->post('status'),
                'failed_count' => '0',
            );

            if (!empty($webhook)) {
                $this->webhook_lib->update($webhook->id, $save);
                $this->session->set_flashdata('success', 'Webhook Updated');
                redirect('webhook', true);
            } else {
                $new_id = $this->webhook_lib->create($save);
                $this->session->set_flashdata('success', 'Webhook Created');
                redirect('webhook', true);
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['webhook'] = $webhook;

        $this->layout('webhook/add');
    }

    public function validate_url($url)
    {
        if (!preg_match('/^(http|https):\\/\\/[a-z0-9_]+([\\-\\.]{1}[a-z_0-9]+)*\\.[_a-z]{2,5}' . '((:[0-9]{1,5})?\\/.*)?$/i', $url)) {
            $this->form_validation->set_message('validate_url', 'Please enter a valid URL in format http(s)://website.com ');
            return false;
        } else {
            return true;
        }
    }

    function delete($webhook_id = false)
    {

        if (!$webhook_id)
            return false;

        $webhook = $this->webhook_lib->getByID($webhook_id);

        if (empty($webhook) || $webhook->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Invalid Request');
            redirect('webhook', true);
        }

        $this->webhook_lib->delete($webhook_id);

        $this->session->set_flashdata('success', 'Webhook Deleted');
        redirect('webhook', true);
    }
}
