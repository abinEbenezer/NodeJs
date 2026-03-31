<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Escalations extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('escalation_lib');
    }

    function index()
    {
        self::all();
    }

    function all($page = 1)
    {
        $per_page = $this->input->get('perPage');
        if (empty($per_page) || !is_numeric($per_page))
            $limit = 50;
        else
            $limit = $per_page;


        $filter = $this->input->get('filter');
        $apply_filters = array();

        $apply_filters['start_date'] = strtotime("-30 days midnight");
        $apply_filters['end_date'] = strtotime("tomorrow midnight") - 1;

        if (!empty($filter['start_date']))
            $apply_filters['start_date'] = strtotime(trim($filter['start_date']) . ' 00:00:00');
        else
            $filter['start_date'] = date('Y-m-d', $apply_filters['start_date']);


        if (!empty($filter['end_date']))
            $apply_filters['end_date'] = strtotime(trim($filter['end_date']) . ' 23:59:59');
        else
            $filter['end_date'] = date('Y-m-d', $apply_filters['end_date']);

        if (!empty($filter['status'])) {
            $apply_filters['status'] = $filter['status'];
        }

        if (!empty($filter['type'])) {
            $type = $filter['type'];
            $types = explode('|', $type);
            if ($types[0] == 'shipment') {
                $apply_filters['type'] = 'shipment';
                $apply_filters['sub_issue_category'] = $types[1];
                $apply_filters['sub_type'] = $types[2];
            } else {
                $apply_filters['type'] = $types[0];
            }
        }


        if (!empty($filter['escalation_id'])) {
            $apply_filters['escalation_id'] = array_map('trim', explode(',', $filter['escalation_id']));
        }

        if (!empty($filter['awb_number'])) {
            $apply_filters['awb_number'] = array_map('trim', explode(',', $filter['awb_number']));
        }


        $total_row = $this->escalation_lib->countUserEscalations($this->user->account_id, $apply_filters);
        $config = array(
            'base_url' => base_url('escalations/all'),
            'total_rows' => $total_row,
            'per_page' => $limit,
            'num_links' => '3',
            'use_page_numbers' => true,
            'reuse_query_string' => true,
            'cur_tag_open' => '<li class="paginate_button page-item active"><a class="page-link" href="' . current_url() . '">',
            'cur_tag_close' => '</a></li>',
            'num_tag_open' => '<li class="paginate_button page-item ">',
            'num_tag_close' => '</li>',
            'attributes' => array(
                'aria-controls' => 'example-multi',
                'tabindex' => '0',
                'class' => 'page-link',
            ),
            'next_link' => 'Next',
            'prev_link' => 'Prev',
        );

        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $this->data["pagination"] = $this->pagination->create_links();
        $offset = $limit * ($page - 1);
        $this->data['total_records'] = $total_row;
        $this->data['limit'] = $limit;
        $this->data['offset'] = $offset;

        $escalations = $this->escalation_lib->getUserEscalations($this->user->account_id, $limit, $offset, $apply_filters);

        $this->data['filter'] = $filter;
        $this->data['escalations'] = $escalations;
        $this->layout('escalations/index');
    }

    function view($id = false)
    {
        if (!$id)
            redirect('escalations/all', true);

        $escalation = $this->escalation_lib->getEscilationDetails($id);

        if (empty($escalation) || $escalation->user_id != $this->user->account_id) {
            $this->session->set_flashdata('error', 'Not found');
            redirect('escalations/all', true);
        }

        $this->data['escalation'] = $escalation;

        //get escalation actions

        $actions = $this->escalation_lib->getEscalationAction($id);

        $this->data['actions'] = $actions;

        $this->layout('escalations/view');
    }


    function add_remarks()
    {
        $this->load->library('s3');
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'escalation_id',
                'label' => 'Escalation ID',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $config1 = array();
            $config1['upload_path'] = 'assets/escalations/';
            $config1['allowed_types'] = '*';
            $config1['max_size'] = 5000;
            $config1['encrypt_name'] = TRUE;

            $this->load->library('upload', $config1);

            $filesCount =  (!empty($_FILES['importFile'])) ? count($_FILES['importFile']['name']) : 0;

            $uploadData = array();
            $upload_folder = "escalations";
            for ($i = 0; $i < $filesCount; $i++) {
                if (!empty($_FILES['importFile']['name'][$i])) {
                    $extension = explode(".", $_FILES['importFile']['name'][$i]);
                    $new_name = time().rand(100,999).'.'.end($extension);
            
                    $config['file_name'] = $new_name;
            
                    $fileTempName = $_FILES['importFile']['tmp_name'][$i];
                    $image_name = $new_name; 

                    $file_name = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                    
                    if ($file_name) {
                        $uploadData[] = $file_name;
                    } else {
                        $this->data['json'] = array('error' => "Unable to upload file");
                        $this->layout(false, 'json');
                        return;
                    }
                }
            }
            $esc_id = $this->input->post('escalation_id');
            $remarks = $this->input->post('remarks');

            $escalation = $this->escalation_lib->getByID($esc_id);

            if (!empty($escalation) && $escalation->user_id == $this->user->account_id) {
                //update action
                $update = array(
                    'remarks' => $remarks,
                    'action_by' => 'seller',
                    'attachments' => implode(',', $uploadData)
                );

                $this->escalation_lib->submit_action($esc_id, $update);
                $this->data['json'] = array('success' => 'done');
            } else {
                $this->data['json'] = array('error' => 'Not found');
            }
        } else {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }

    function new($type = false)
    {
        $id=$this->user->account_id;
        $this->load->library('user_lib');
        $this->data['users'] = $this->user_lib->getByID($id);
       switch ($type) {
            case 'shipment':
                $this->add_shipment_escalation();
                break;
            case 'tech':
            case 'billing':
            case 'weight':
                $this->add_other_escalation($type);
                break;
            default:
                $this->layout('escalations/new');
        }
    }

    private function add_shipment_escalation()


    {
    //  echo "<pre>";
    //  print_r($_POST);
    //  die();
       
        $this->load->library('s3');
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'awb_numbers',
                'label' => 'AWB Numbers',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'issue',
                'label' => 'Issue Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|min_length[3]|max_length[500]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $config1 = array();
            $config1['upload_path'] = 'assets/escalations/';
            $config1['allowed_types'] = '*';
            $config1['max_size'] = 5000;
            $config1['encrypt_name'] = TRUE;

            $this->load->library('upload', $config1);

            $filesCount =  (!empty($_FILES['importFile'])) ? count($_FILES['importFile']['name']) : 0;

            $uploadData = array();

            $file_issue = false;
            $upload_folder = "escalations";
            for ($i = 0; $i < $filesCount; $i++) {
                if (!empty($_FILES['importFile']['name'][$i])) {
                    $extension = explode(".", $_FILES['importFile']['name'][$i]);
                    $new_name = time().rand(100,999).'.'.end($extension);
            
                    $config['file_name'] = $new_name;
            
                    $fileTempName = $_FILES['importFile']['tmp_name'][$i];
                    $image_name = $new_name; 

                    $file_name = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                    
                    if ($file_name) {
                        $uploadData[] = $file_name;
                    } else {
                        $file_issue = true;
                        $this->data['error'] =  "Unable to upload file";
                    }
                }
            }

            if (!$file_issue) {

                $awb_numbers = $this->input->post('awb_numbers');
                $remarks = $this->input->post('remarks');
                $sub_issue_category = $this->input->post('sub_issue_category');
                $issue = $this->input->post('issue');

                $awb_numbers = array_map('trim', explode(',', $awb_numbers));

                $this->load->library('shipping_lib');
                $shipments = $this->shipping_lib->getByAWBsMultipleWithUserID($this->user->account_id, $awb_numbers);
                if (!empty($shipments))
                    foreach ($shipments as $shipment) {
                        //check if escalation exists
                        $esc = $this->escalation_lib->getEscalationByRefIDType($shipment->id, 'shipment', $issue);
                        if (!empty($esc)) {
                            //update escalation
                            $update = array(
                                'remarks' => $remarks,
                                'action_by' => 'seller',
                                'attachments' => implode(',', $uploadData)
                            );

                            $this->escalation_lib->submit_action($esc->id, $update);
                        } else {
                            //submit shipment escalation
                            $update = array(
                                'type' => 'shipment',
                                'sub_type' => $issue,
                                'sub_issue_category' => $sub_issue_category,
                                'ref_id' => $shipment->id,
                                'remarks' => $remarks,
                                'action_by' => 'seller',
                                'attachments' => implode(',', $uploadData)
                            );
                            $this->escalation_lib->create_escalation($this->user->account_id, $update);
                        }
                    }

                $this->session->set_flashdata('success', 'Request escalated successfully');
                redirect('escalations', true);
            }
        } else {
            $this->data['error'] = strip_tags(validation_errors());
        }
        $this->layout('escalations/shipment_esc_form');
    }

    private function add_other_escalation($type = false)
    {
        $this->load->library('s3');
        $this->load->library('form_validation');
        $config = array(

            array(
                'field' => 'subject',
                'label' => 'Subject',
                'rules' => 'trim|required|min_length[5]|max_length[150]'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required|min_length[3]|max_length[1000]'
            ),
        );

        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $config1 = array();
            $config1['upload_path'] = 'assets/escalations/';
            $config1['allowed_types'] = '*';
            $config1['max_size'] = 5000;
            $config1['encrypt_name'] = TRUE;

            $this->load->library('upload', $config1);

            $filesCount =  (!empty($_FILES['importFile'])) ? count($_FILES['importFile']['name']) : 0;

            $uploadData = array();

            $file_issue = false;
            $upload_folder = "escalations";

            for ($i = 0; $i < $filesCount; $i++) {
                if (!empty($_FILES['importFile']['name'][$i])) {
                    $extension = explode(".", $_FILES['importFile']['name'][$i]);
                    $new_name = time().rand(100,999).'.'.end($extension);
            
                    $config['file_name'] = $new_name;
            
                    $fileTempName = $_FILES['importFile']['tmp_name'][$i];
                    $image_name = $new_name; 

                    $file_name = $this->s3->amazonS3Upload($image_name, $fileTempName, $upload_folder);
                    
                    if ($file_name) {
                        $uploadData[] = $file_name;
                    } else {
                        $file_issue = true;
                        $this->data['error'] =  "Unable to upload file";
                    }
                }
            }


            if (!$file_issue) {

                $remarks = $this->input->post('remarks');
                $subject = $this->input->post('subject');

                $update = array(
                    'type' => $type,
                    'ref_id' => '',
                    'subject' => $subject,
                    'remarks' => $remarks,
                    'action_by' => 'seller',
                    'attachments' => implode(',', $uploadData)
                );
                $this->escalation_lib->create_escalation($this->user->account_id, $update);

                $this->session->set_flashdata('success', 'Request Escalated Successfully');
                redirect('escalations', true);
            }
        } else {
            $this->data['error'] = strip_tags(validation_errors());
        }

        $this->data['type'] = $type;
        $this->layout('escalations/other_esc_form');
    }

    function request_callback()
    {

        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'mobile',
                'label' => 'Mobile Number',
                'rules' => 'trim|required|exact_length[10]|numeric'
            ),
            array(
                'field' => 'issue_type',
                'label' => 'Issue Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'remarks',
                'label' => 'Remarks',
                'rules' => 'trim|required'
            ),
        );


        $this->form_validation->set_rules($config);

        if (!$this->form_validation->run()) {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
            $this->layout(false, 'json');
            return false;
        }

        $mobile = $this->input->post('mobile');
        $issue_type = strtolower($this->input->post('issue_type'));
        $remarks = $this->input->post('remarks');

        //check if call is already scheduled
        $exists = $this->escalation_lib->checkIfCallbackRecordExists($this->user->account_id, $issue_type);

        if (!empty($exists)) {
            $this->data['json'] = array('error' => 'Request already exists.');
            $this->layout(false, 'json');
            return false;
        }

        $update = array(
            'type' => 'callback',
            'sub_type' => $issue_type,
            'ref_id' => '',
            'subject' => 'Callback Request on Mobile ' . $mobile,
            'remarks' => $remarks,
            'action_by' => 'seller',
            'attachments' => ''
        );
        $this->escalation_lib->create_escalation($this->user->account_id, $update);

        $this->data['json'] = array('success' => 'Request placed successfully.');
        $this->layout(false, 'json');
        return false;
    }

    public function copyAllFilestoS3()
	{
        $this->load->library('s3');
        $this->load->model('escalation_model');
        $arrEscalations = $this->escalation_model->getAllEscalation();
        $upload_folder = "escalations";
        foreach ($arrEscalations as $escalation) {
            $attachments = explode(',', $escalation->attachments);
            $escalation_id = $escalation->escalation_id;
            $arrFileNames = array();
            foreach($attachments as $attachment) {
                $original_fname = $_SERVER['DOCUMENT_ROOT'].("/assets/escalations/").$attachment;
                
                $arr = explode(".", $attachment); 
                $extension = end($arr);
                $new_name = time().rand(100,999).'.'.$extension;
                $config['file_name'] = $new_name;

                $aws_file_name = $this->s3->amazonS3Upload($new_name, $original_fname, $upload_folder);
                if(isset($aws_file_name) && $aws_file_name != '') {
                    $arrFileNames[] = $aws_file_name;
                }
            }
            
            if (count($arrFileNames)<=0) {
                continue;
            }
            
            $this->escalation_model->updateAction($escalation->attachments, array('attachments'=>implode(',', $arrFileNames)));
            
        }
        exit("done");
	}
}
