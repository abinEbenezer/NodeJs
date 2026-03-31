<?php


class Nimbus_sales_crm extends MY_lib
{
    protected $api_key = false;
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
        $this->api_key = $this->CI->config->item('nimbus_sales_crm_api_key');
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

    function setShippingVolume($value = false)
    {
        if (!$value)
            return false;

        $this->shipping_volume = $value;
    }

    function createLead()
    {
        if (!$this->email || !$this->phone)
            return false;

        $post_data = array(
            'first_name'    => $this->fname,
            'last_name'     => $this->lname,
            'phone_number'  => $this->phone,
            'email'         => $this->email,
            'company_name'  => $this->company,
            'source'        => $this->source,
            'monthly_order' => (!empty($this->shipping_volume)) ? $this->shipping_volume : '1-100',
        );
        
        //pr($post_data);die;
        $post_data = http_build_query($post_data);

        $api_url = "https://crmpro.live/nimbusleadapi";
        //pr($this->api_key);die;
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
            CURLOPT_POSTFIELDS => $post_data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "Authorization: $this->api_key"
            ),
        ));
        $response = curl_exec($curl);
        //pr($response);die;
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);


        if (empty($response))
            return false;

        return $response->status;
    }
}
