<?php

class Leadsquared extends MY_lib
{
    protected $api_key = false;
    protected $api_secret = false;
    protected $fname = false;
    protected $lname = false;
    protected $email = false;
    protected $phone = false;
    protected $company = false;
    protected $source = '';
    protected $active = 'New';

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->api_key = $this->CI->config->item('leadsquad_api_key');
        $this->api_secret = $this->CI->config->item('leadsquad_api_secret');
    }

    function setFName($value = false)
    {
        if (!$value)
            return false;

        $this->fname = $value;
    }

    function setLName($value = false)
    {
        if (!$value)
            return false;

        $this->lname = $value;
    }

    function setEmail($value = false)
    {
        if (!$value)
            return false;

        $this->email = $value;
    }

    function setPhone($value = false)
    {
        if (!$value)
            return false;

        $this->phone = $value;
    }

    function setCompany($value = false)
    {
        if (!$value)
            return false;

        $this->company = $value;
    }

    function setStatus($value = false)
    {
        if (!$value)
            return false;

        $this->active = $value;
    }
    function setSource($value = false)
    {
        if (!$value)
            return false;

        $this->source = $value;
    }

    function createLead()
    {
        if (!$this->email || !$this->phone)
            return false;

        $post_data = array(
            array(
                'Attribute' => 'EmailAddress',
                'Value' => $this->email,
            ),
            array(
                'Attribute' => 'FirstName',
                'Value' => $this->fname,
            ),
            array(
                'Attribute' => 'LastName',
                'Value' => $this->lname,
            ),
            array(
                'Attribute' => 'Phone',
                'Value' => $this->phone,
            ),
            array(
                'Attribute' => 'Company',
                'Value' => $this->company,
            ),
            array(
                'Attribute' => 'Source',
                'Value' => $this->source
            ),


        );


        $api_url = "https://api-in21.leadsquared.com/v2/LeadManagement.svc/Lead.Create?accessKey={$this->api_key}&secretKey={$this->api_secret}";
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $api_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($post_data),
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (empty($response) || $response->Status != 'Success')
            return false;

        return $response->Message->Id;
    }
}