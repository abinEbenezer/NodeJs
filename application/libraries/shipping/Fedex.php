<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fedex extends MY_lib
{

    private $api_key;
    private $api_password;
    private $account_number;
    private $meter_number;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->api_key = $this->CI->config->item('fedex_api_key');
        $this->api_password = $this->CI->config->item('fedex_api_password');
        $this->account_number = $this->CI->config->item('fedex_account_number');
        $this->meter_number = $this->CI->config->item('fedex_meter_number');
    }

    function createShipment($order = array())
    {
        $label_name = time() . rand(1000, 9999) . ".png";
        $shiplabel = "assets/labels/standard/" . $label_name;
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }

        if (empty($order['pickup'])) {
            $this->error = 'Warehouse details missing';
            return false;
        }

        $pickup = $order['pickup'];
        $customer = $order['customer'];
        $ord = $order['order'];
        $products = $order['products'];

        $path_to_wsdl = APPPATH . 'third_party/fedex/ShipService_v23.wsdl';
        $client = new SoapClient($path_to_wsdl, array('trace' => 1));
        ini_set("soap.wsdl_cache_enabled", "0");
        $shipper = array(
            'Tins' => array(
                'TinType' => 'BUSINESS_NATIONAL',
                'Number' => '07FZBPS8423N1Z0',
                'Usage' => 'ANY'
            ),
            'Contact' => array(
                'PersonName' => $pickup['contact_name'],
                'CompanyName' => $pickup['contact_name'],
                'PhoneNumber' => $pickup['phone'],
            ),
            'Address' => array(
                'StreetLines' => $pickup['address_1'] . ' ' . $pickup['address_2'],
                'City' => $pickup['city'],
                'StateOrProvinceCode' => $pickup['state'],
                'PostalCode' => $pickup['zip'],
                'CountryCode' => 'IN'
            )
        );

        $recipient = array(
            'Contact' => array(
                'PersonName' => !empty($customer['name']) ? $customer['name'] : '',
                'CompanyName' => '',
                'PhoneNumber' => !empty($customer['phone']) ? $customer['phone'] : '',
            ),
            'Address' => array(
                'StreetLines' => array(
                    !empty($customer['address']) ? $customer['address'] : '',
                    !empty($customer['address_2']) ? $customer['address_2'] : '',
                ),
                'City' => !empty($customer['city']) ? $customer['city'] : '',
                'StateOrProvinceCode' => !empty($customer['state']) ? $customer['state'] : '',
                'PostalCode' => !empty($customer['zip']) ? $customer['zip'] : '',
                'CountryCode' => !empty($customer['country']) ? $customer['country'] : 'IN',
            )
        );

        $shippingChargesPayment = array(
            'PaymentType' => 'SENDER',
            'Payor' => array(
                'ResponsibleParty' => array(
                    'AccountNumber' => $this->account_number,
                    'Contact' => null,
                    'Address' => array(
                        'CountryCode' => 'IN'
                    )
                )
            )
        );

        $specialServices = array(
            'SpecialServiceTypes' => 'COD',
            'CodDetail' => array(
                'CodCollectionAmount' => array(
                    'Currency' => 'INR',
                    'Amount' => !empty($ord['total']) ? $ord['total'] : '',
                ),
                'CollectionType' => 'CASH', // ANY, GUARANTEED_FUNDS
                'FinancialInstitutionContactAndAddress' => array(
                    'Contact' => array(
                        'PersonName' => $pickup['contact_name'],
                        'CompanyName' => $pickup['contact_name'],
                        'PhoneNumber' => $pickup['phone'],
                    ),
                    'Address' => array(
                        'StreetLines' => $pickup['address_1'] . ' ' . $pickup['address_2'],
                        'City' => $pickup['city'],
                        'StateOrProvinceCode' => $pickup['state'],
                        'PostalCode' => $pickup['zip'],
                        'CountryCode' => 'IN',
                        'CountryName' => 'India',
                    ),
                ),
                'RemitToName' => 'Remitter'
            )
        );

        $customerClearanceDetail = array(
            'DutiesPayment' => array(
                'PaymentType' => 'SENDER', // valid values RECIPIENT, SENDER and THIRD_PARTY
                'Payor' => array(
                    'ResponsibleParty' => array(
                        'AccountNumber' => $this->account_number,
                        'Contact' => null,
                        'Address' => array(
                            'CountryCode' => 'IN'
                        )
                    )
                ),
                'CustomsValue' => array(
                    'Currency' => 'INR',
                    'Amount' => !empty($ord['total']) ? $ord['total'] : '',
                )
            ),
            'DocumentContent' => 'NON_DOCUMENTS',
            'CustomsValue' => array(
                'Currency' => 'INR',
                'Amount' => !empty($ord['total']) ? $ord['total'] : '',
            ),
            'CommercialInvoice' => array(
                'Purpose' => 'SOLD'
            ),
            'Commodities' => array(
                'NumberOfPieces' => !empty($products) ? array_sum(array_column($products, 'qty')) : '1',
                'Description' => !empty($products) ? mb_strimwidth(implode(',', array_column($products, 'name')), 0, 50) : '',
                'CountryOfManufacture' => 'IN',
                'Weight' => array(
                    'Units' => 'KG',
                    'Value' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                ),
                'Quantity' => !empty($products) ? array_sum(array_column($products, 'qty')) : '1',
                'QuantityUnits' => 'EA',
                'UnitPrice' => array(
                    'Currency' => 'INR',
                    'Amount' => !empty($ord['total']) ? $ord['total'] : '',
                ),
                'CustomsValue' => array(
                    'Currency' => 'INR',
                    'Amount' => !empty($ord['total']) ? $ord['total'] : '',
                )
            )
        );

        $labelSpecification = array(
            'LabelFormatType' => 'COMMON2D', // valid values COMMON2D, LABEL_DATA_ONLY
            'ImageType' => 'PNG', // valid values DPL, EPL2, PDF, ZPLII and PNG
            'LabelStockType' => 'PAPER_4X6',
        );

        $product_ref_name = !empty($products) ? substr(implode(',', array_column($products, 'name')), 0, 20) . '...' : '';
        $product_ref_name .= ($ord['payment_method'] == 'cod') ? '(COD-' . $ord['total'] . ')' : ' -PAID';

        $packageLineItem = array(
            'SequenceNumber' => 1,
            'GroupPackageCount' => 1,
            'InsuredValue' => array(
                'Amount' => !empty($ord['total']) ? $ord['total'] : '',
                'Currency' => 'INR'
            ),
            'Weight' => array(
                'Value' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                'Units' => 'KG'
            ),
            'Dimensions' => array(
                'Length' => !empty($ord['length']) ? $ord['length'] : '10',
                'Width' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                'Height' => !empty($ord['height']) ? $ord['height'] : '10',
                'Units' => 'CM'
            ),
            'CustomerReferences' => array(
                '0' => array(
                    'CustomerReferenceType' => 'CUSTOMER_REFERENCE',
                    'Value' => $product_ref_name,
                ),
                '1' => array(
                    'CustomerReferenceType' => 'INVOICE_NUMBER',
                    'Value' => !empty($pickup['gst']) ? 'GSTNO-' . $pickup['gst'] : '',
                ),
                '2' => array(
                    'CustomerReferenceType' => 'P_O_NUMBER',
                    'Value' => $ord['seller_order_id'],
                ),
            )
        );



        $request = array(
            'WebAuthenticationDetail' => array(
                'ParentCredential' => array(
                    'Key' => $this->account_number,
                    'Password' => $this->account_number
                ),
                'UserCredential' => array(
                    'Key' => $this->api_key,
                    'Password' => $this->api_password
                ),
            ),
            'ClientDetail' => array(
                'AccountNumber' => $this->account_number,
                'MeterNumber' => $this->meter_number
            ),
            'Version' => array(
                'ServiceId' => 'ship',
                'Major' => '23',
                'Intermediate' => '0',
                'Minor' => '0'
            ),
            'RequestedShipment' => array(
                'ShipTimestamp' => date('c'),
                'DropoffType' => 'REGULAR_PICKUP',
                'ServiceType' => 'STANDARD_OVERNIGHT',
                'PackagingType' => 'YOUR_PACKAGING',
                'Shipper' => $shipper,
                'Recipient' => $recipient,
                'ShippingChargesPayment' => $shippingChargesPayment,
                'CustomsClearanceDetail' => $customerClearanceDetail,
                'LabelSpecification' => $labelSpecification,
                'CustomerSpecifiedDetail' => array(
                    'MaskedData' => 'SHIPPER_ACCOUNT_NUMBER'
                ),
                'PackageCount' => 1,
                'RequestedPackageLineItems' => array(
                    '0' => $packageLineItem
                )
            )
        );
        if (strtolower($ord['payment_method']) == 'cod') {
            $request['RequestedShipment']['SpecialServicesRequested'] = $specialServices;
        }

        try {
            $response = $client->processShipment($request); // FedEx web service invocation
        } catch (Exception $e) {
            $this->error = $e->getMessage();
            return false;
        }


        if (!isset($response->HighestSeverity) || $response->HighestSeverity != 'SUCCESS') {
            $this->error = $response->Notifications->Message;
            return false;
        }

        $awb_number = '';

        if (isset($response->CompletedShipmentDetail->CompletedPackageDetails->TrackingIds->TrackingNumber)) {
            $awb_number = $response->CompletedShipmentDetail->CompletedPackageDetails->TrackingIds->TrackingNumber;
            $fp = fopen($shiplabel, 'wb');
            fwrite($fp, ($response->CompletedShipmentDetail->CompletedPackageDetails->Label->Parts->Image));
            //fwrite($fp, ($response->CompletedShipmentDetail->AssociatedShipments->Label->Parts->Image));
            fclose($fp);
        }


        $return[$ord['shipment_id']] = array(
            'awb' => $awb_number,
            'status' => 'success',
            'label' => $label_name
        );

        return $return;
    }

    function pickup($packets = 1, $date = false, $time = false, $location = array())
    {

        $path_to_wsdl = APPPATH . 'third_party/fedex/PickupService_v17.wsdl';
        $client = new SoapClient($path_to_wsdl, array('trace' => 1));

        $request = array(
            'WebAuthenticationDetail' => array(
                'UserCredential' => array(
                    'Key' => $this->api_key,
                    'Password' => $this->api_password
                ),
            ),
            'ClientDetail' => array(
                'AccountNumber' => $this->account_number,
                'MeterNumber' => $this->meter_number
            ),
            'Version' => array(
                'ServiceId' => 'disp',
                'Major' => '17',
                'Intermediate' => '0',
                'Minor' => '0'
            ),
            'OriginDetail' => array(
                'ReadyTimestamp' => (!empty($date) ? $date : date('Y-m-d')) . 'T' . (!empty($time) ? $time : '16:00:00'),
                'CompanyCloseTime' => '19:30:00'
            ),
            'PackageCount' => $packets,
            'TotalWeight' => array(
                'Value' => '0.5',
                'Units' => 'KG'
            ),
            'CarrierCode' => 'FDXE',
            'CourierRemarks' => ''
        );


        if (!empty($location)) {
            $request['OriginDetail']['PickupLocation'] = array(
                'Contact' => array(
                    'PersonName' => $location->name,
                    'CompanyName' => $location->contact_name,
                    'PhoneNumber' => $location->phone,
                ),
                'Address' => array(
                    'StreetLines' => $location->address_1 . ' ' . $location->address_2,
                    'City' => $location->city,
                    'StateOrProvinceCode' => $location->state,
                    'PostalCode' => $location->zip,
                    'CountryCode' => 'IN'
                )
            );
        }

        $response = $client->createPickup($request); // FedEx web service invocation


        if (!isset($response->HighestSeverity) || $response->HighestSeverity != 'SUCCESS')
            return false;

        return $response->Location . '' . $response->PickupConfirmationNumber;
    }

    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;


        $path_to_wsdl = APPPATH . 'third_party/fedex/TrackService_v10.wsdl';
        $client = new SoapClient($path_to_wsdl, array('trace' => 1));

        $request = array(
            'WebAuthenticationDetail' => array(
                'UserCredential' => array(
                    'Key' => $this->api_key,
                    'Password' => $this->api_password
                ),
            ),
            'ClientDetail' => array(
                'AccountNumber' => $this->account_number,
                'MeterNumber' => $this->meter_number
            ),
            'TransactionDetail' => array(
                'CustomerTransactionId' => 'Track'
            ),
            'Version' => array(
                'ServiceId' => 'trck',
                'Major' => '10',
                'Intermediate' => '0',
                'Minor' => '0'
            ),
            'SelectionDetails' => array(
                'PackageIdentifier' => array(
                    'Type' => 'TRACKING_NUMBER_OR_DOORTAG',
                    'Value' => $awb
                ),
            ),
        );

        $response = $client->track($request); // FedEx web service invocation



        if (!isset($response->HighestSeverity) || $response->HighestSeverity != 'SUCCESS')
            return false;

        $awb_history = isset($response->CompletedTrackDetails->TrackDetails->Events) ? $response->CompletedTrackDetails->TrackDetails->Events : '';
        if (empty($awb_history))
            return false;



        $history = array();
        $state = isset($awb_history->Address->StateOrProvinceCode) ? $awb_history->Address->StateOrProvinceCode : '';

        $ship_status = $this->getShipStatus($awb_history->EventType);

        // if ($response->CompletedTrackDetails->TrackDetails->StatusDetail->Description == 'Delivered') {
        //     $ship_status = 'delivered';
        // }

        $rto_awb = '';

        $order_idntifs = $response->CompletedTrackDetails->TrackDetails->OtherIdentifiers;
        if (!array_key_exists('0', $order_idntifs)) {
            $a_indentfy = $order_idntifs;
            $order_idntifs = array();
            $order_idntifs[] = $a_indentfy;
        }


        foreach ($order_idntifs as $order_identifiers) {
            if ($order_identifiers->PackageIdentifier->Type == 'RETURNED_TO_SHIPPER_TRACKING_NUMBER') {
                $rto_awb = $order_identifiers->PackageIdentifier->Value;
            }
        }


        $history[$awb]['history'][] = array(
            'event_time' => strtotime($awb_history->Timestamp),
            'status_code' => $awb_history->EventType,
            'location' => isset($awb_history->Address->City) ? $awb_history->Address->City . '-' . $state : '',
            'message' => isset($awb_history->StatusExceptionDescription) ? $awb_history->StatusExceptionDescription : $awb_history->EventDescription,
            'status' => $awb_history->EventDescription,
            'ship_status' => $ship_status,
            'rto_awb' => $rto_awb,
        );



        return $history;
    }

    function getShipStatus($status_code = false)
    {
        $status_code = strtoupper($status_code);

        switch ($status_code) {
            case 'HP':
            case 'OC':
                $ship_status = 'pending pickup';
                break;
            case 'AA':
            case 'AC':
            case 'AD':
            case 'AF':
            case 'AR':
            case 'AS':
            case 'AX':
            case 'CC':
            case 'CP':
            case 'CH':
            case 'DD':
            case 'DP':
            case 'DY':
            case 'EA':
            case 'ED':
            case 'EO':
            case 'FD':
            case 'HL':
            case 'LO':
            case 'OF':
            case 'HP':
            case 'IT':
            case 'PU':
            case 'RM':
            case 'RR':
            case 'UD':
            case 'PL':
            case 'SF':
                $ship_status = 'in transit';
                break;
            case 'OD':
                $ship_status = 'out for delivery';
                break;
            case 'DE':
            case 'SE':
                $ship_status = 'exception';
                break;
            case 'DL':
                $ship_status = 'delivered';
                break;
            case 'RS':
                $ship_status = 'rto in transit';
                break;
            default:
                $ship_status = '';
        }


        // $status = strtolower($status);



        // switch (strtolower($status)) {
        //     case 'shipment information sent to fedex':
        //         $ship_status = 'pending pickup';
        //         break;
        //     case 'in transit':
        //     case 'left fedex origin facility/departed fedex location':
        //     case 'at local fedex facility':
        //     case 'address corrected':
        //     case 'clearance in progress':
        //     case 'arrived at fedex location':
        //     case 'at fedex destination facility':
        //     case 'at fedex origin facility':
        //     case 'picked up':
        //     case 'departed fedex location':
        //     case 'left fedex origin facility':
        //     case 'package at station, arrived after courier dispatch':
        //     case 'package not due for delivery':
        //     case 'delivery option updated':
        //     case 'delay beyond our control':
        //         $ship_status = 'in transit';
        //         break;
        //     case 'delivery option requested':
        //     case 'shipment exception':
        //     case 'delivery exception':
        //     case 'exception':
        //     case 'customer not available or business closed':

        //     case 'future delivery requested':
        //     case 'holding, recipient not in fedex service area':
        //     case 'incorrect address':
        //     case 'refused by recipient':
        //     case 'business closed - no delivery attempt':
        //         $ship_status = 'exception';
        //         break;
        //     case 'delivered':
        //     case 'c.o.d. payment received':
        //         $ship_status = 'delivered';
        //         break;
        //     case 'on fedex vehicle for delivery':
        //     case 'tendered to authorized agent for final delivery':
        //         $ship_status = 'out for delivery';
        //         break;
        //     case 'returning package to shipper':
        //     case 'rto':
        //     case 'return tracking number':
        //         $ship_status = 'rto';
        //         break;
        //     default:
        //         $ship_status = 'in transit';
        // }

        return $ship_status;
    }
}
