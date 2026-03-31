<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Orders_categories  extends Admin_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('admin/categories_lib');
        $this->userHasAccess('orders_categories');
    }

    public function index()
    {
        $categories = $this->categories_lib->getAllcategories();
        $this->data['categories'] = $categories;
        $this->layout('orders_categories/index');
    }

    public function add()
    {
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'catname',
                'label' => 'Category Name',
                'rules' => 'trim|required|min_length[2]|max_length[30]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $insertData = array(

                "categories_name" => $this->input->post('catname'),
                "status" => '0'
            );
            $categories = $this->categories_lib->add_categories($insertData);
           if(!empty($categories));
           {
            $this->data['json'] =array('success' => 'New Orders categories created successfully');  
           } 
           
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


    public function edit()
    {
        // pr($this->input->post());die;
        $this->load->library('form_validation');
        $config = array(
            array(
                'field' => 'oid',
                'label' => 'Order Category Id',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'catname',
                'label' => 'Category Name',
                'rules' => 'trim|required|min_length[2]|max_length[30]'
            ),
        );
        $this->form_validation->set_rules($config);
        if ($this->form_validation->run()) {
            $updatetData = array(

                "categories_name" => $this->input->post('catname'),
                "id" => $this->input->post('oid')
            );
            $categories = $this->categories_lib->edit_categories($updatetData);
           if(!empty($categories));
           {
            $this->data['json'] =array('success' => 'Orders categories updated successfully');  
           } 
           
        }
        else
        {
            $this->data['json'] = array('error' => strip_tags(validation_errors()));
        }
        $this->layout(false, 'json');
    }


public function change_status()
{
  
  
    $this->load->library('form_validation');
    $config = array(
        array(
            'field' => 'id',
            'label' => 'Order Category Id',
            'rules' => 'trim|required'
        ),
        array(
            'field' => 'status',
            'label' => 'Category Name',
            'rules' => 'trim|required'
        ),
    );
    $this->form_validation->set_rules($config);
    if ($this->form_validation->run()) {
        $updastatus = array(

            "status" => $this->input->post('status'),
            "id" => $this->input->post('id')
        );
        $categories = $this->categories_lib->change_status($updastatus);
      
       if(!empty($categories));
       {
        $this->data['json'] =array('success' => 'Orders categories Status updated successfully');  
       } 
       
    }
    else
    {
        $this->data['json'] = array('error' => strip_tags(validation_errors()));
    }
    $this->layout(false, 'json');


}


public function delete()
{
  
  
    $this->load->library('form_validation');
    $config = array(
        array(
            'field' => 'id',
            'label' => 'Order Category Id',
            'rules' => 'trim|required'
        ),
       
    );
    $this->form_validation->set_rules($config);
    if ($this->form_validation->run()) {
      $id=$this->input->post('id');
      
        $categories = $this->categories_lib->delete_categories($id);
       if(!empty($categories));
       {
        $this->data['json'] =array('success' => 'Orders categories Deleted  successfully');  
       } 
       
    }
    else
    {
        $this->data['json'] = array('error' => strip_tags(validation_errors()));
    }
    $this->layout(false, 'json');


}

   
}
