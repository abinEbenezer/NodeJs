<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Aftership extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('apps/aftership_lib');
    }

    function index()
    {
        $this->v();
    }

    function v($page = 'settings', $page_no = 1)
    {
        $inner_content = '';
        switch ($page) {
            case 'settings':
                $inner_content = $this->settings();
                break;
            case 'sms':
                $inner_content = $this->sms();
                break;
            default:
                $inner_content = $this->settings();
        }

        $this->data['inner_content'] = $inner_content;

        $this->data['view_page'] = $page;
        $this->layout('apps/aftership/view');
    }

    private function settings()
    {

        
     $aftership_data = $this->aftership_lib->getByUserID($this->user->account_id);
        $this->load->library('form_validation');

        $config = array(
            array(
                'field' => 'website_url',
                'label' => 'Website_url',
                'rules' => 'trim|min_length[3]|max_length[200]'
            ),
            array(
                'field' => 'support_phone',
                'label' => 'Support Phone',
                'rules' => 'trim|numeric|exact_length[10]'
            ),
            array(
                'field' => 'support_email',
                'label' => 'Support Email',
                'rules' => 'trim|valid_email'
            ),
            array(
                'field' => 'privacy_policy_link',
                'label' => 'Privacy Policy Link',
                'rules' => 'trim'
            ),
            array(
                'field' => 'logo',
                'label' => 'Logo',
                'rules' => 'trim'
            ),

        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $subdomain = $this->input->post('subdomain');
            $website_url = $this->input->post('website_url');
            $support_phone = $this->input->post('support_phone');
            $support_email = $this->input->post('support_email');
            $privacy_policy_link = $this->input->post('privacy_policy_link');
            $logo = $this->input->post('logo');
            $show_label=$this->input->post('show_label');
            if(empty($show_label))
            {
                $show_label='0';
            }

            $valid_subdomain = true;

            if ($valid_subdomain) {
               
                //create or update record

                $save = array(
                    //'subdomain' => strtolower($subdomain),
                    'user_id' => $this->user->account_id,
                    'website_url' => $website_url,
                    'support_phone' => $support_phone,
                    'support_email' => $support_email,
                    'privacy_policy_link'=>$privacy_policy_link,
                    'logo' => $logo,
                    'show_label' => $show_label
                );

                if (!empty($aftership_data)) {
                    $this->aftership_lib->update($aftership_data->id, $save);
                    $aftership_data = $this->aftership_lib->getByUserID($this->user->account_id);
                    $this->data['success'] = 'Details updated successfully.';
                } else {
                    $this->aftership_lib->create($save);
                    $this->data['success'] = 'Details added successfully.';
                }
              
            }
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['aftership_data'] = $aftership_data;


        return $this->load->view('apps/aftership/settings', $this->data, true);
    }

    private function sms()
    {

        $aftership_data = $this->aftership_lib->getByUserID($this->user->account_id);

        $this->load->library('form_validation');


        $config = array(
            array(
                'field' => 'send_sms',
                'label' => 'Send SMS',
                'rules' => 'trim|in_list[0,1]'
            ),
            array(
                'field' => 'from_name',
                'label' => 'Brand Name',
                'rules' => 'trim|min_length[3]|max_length[20]'
            ),
            array(
                'field' => 'from_name_channel',
                'label' => 'Brand Name',
                'rules' => 'trim|numeric'
            ),
        );


        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $from_name = $this->input->post('from_name');
            $send_sms = $this->input->post('send_sms');
            $save = array(
                'send_sms' => $send_sms,
                'sms_from_name' => $from_name,
                'from_name_channel' => (!empty($this->input->post('from_name_channel'))) ? $this->input->post('from_name_channel') : '0',
                'user_id' => $this->user->account_id,
            );


            if (!empty($aftership_data)) {
                $this->aftership_lib->update($aftership_data->id, $save);
            } else {
                $this->aftership_lib->create($save);
            }

            $aftership_data = $this->aftership_lib->getByUserID($this->user->account_id);

            $this->data['success'] = 'Details added successfully.';
        } else {
            $this->data['error'] = validation_errors();
        }

        $this->data['aftership_data'] = $aftership_data;


        return $this->load->view('apps/aftership/sms', $this->data, true);
    }


    // function check_subdomain()
    // {
    //     //check if subdomain is available
    //     $this->load->library('form_validation');

    //     $config = array(
    //         array(
    //             'field' => 'subdomain',
    //             'label' => 'Subdomain',
    //             'rules' => 'trim|required|min_length[3]|max_length[20]|alpha_numeric'
    //         ),

    //     );

    //     $this->form_validation->set_rules($config);
    //     if (!$this->form_validation->run()) {
    //         $this->data['json'] = array('error' => strip_tags(validation_errors()));
    //         $this->layout(false, 'json');
    //         return;
    //     }

    //     $subdomain = $this->input->post('subdomain');

    //     $exists = $this->aftership_lib->is_subdomain_available($subdomain);

    //     if (!$exists) {
    //         $this->data['json'] = array('error' => 'This subdomain is already taken.');
    //         $this->layout(false, 'json');
    //         return;
    //     }

    //     $this->data['json'] = array('success' => 'This subdomain is available.');
    //     $this->layout(false, 'json');
    //     return;
    // }

    function upload_logo()
    {
        $upload_config['upload_path'] = 'assets/aftership/';
        $upload_config['allowed_types'] = 'gif|jpg|png|jpeg';
        $upload_config['file_name'] = time() . rand(1111, 9999);

        $this->load->library('upload', $upload_config);

        if (!$this->upload->do_upload('file')) {
            $this->error = $this->upload->display_errors();
            $this->data['json'] = array('error' => strip_tags($this->error));
            $this->layout(false, 'json');
            return;
        }

        //upload successfull
        $file_info = $this->upload->data();
        $this->data['json'] = array('success' => $file_info['file_name']);
        $this->layout(false, 'json');
        return;
    }
}
