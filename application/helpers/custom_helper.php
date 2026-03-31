<?php

function pr($data = false, $exit = false) {
    echo '<pre>';
    print_r($data);
    if ($exit)
        exit;
}

function isValidPhone($phone = false) {
    if (!$phone || !is_numeric($phone))
        return false;

    if (strlen($phone) != 10)
        return false;

    return true;
}

function isValidZip($zip = false) {
    if (!$zip || !is_numeric($zip))
        return false;

    if (strlen($zip) != 6)
        return false;

    return true;
}

function thousandsFormat($num) {

    if ($num > 1000) {

        $x = round($num);
        $x_number_format = number_format($x);
        $x_array = explode(',', $x_number_format);
        $x_parts = array('k', 'm', 'b', 't');
        $x_count_parts = count($x_array) - 1;
        $x_display = $x;
        $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
        $x_display .= $x_parts[$x_count_parts - 1];

        return $x_display;
    }

    return $num;
}
function get_no_of_days($delivered_date,$pickup_date) {

   $datediff = abs($delivered_date - $pickup_date);

    $years = floor($datediff / (365*60*60*24));

    $months = floor(($datediff - $years * 365*60*60*24)
    / (30*60*60*24));
    $noofdays = floor(($datediff - $years * 365*60*60*24 -
    $months*30*60*60*24)/ (60*60*24));
    return $noofdays;
}
function GetEcomChargedWeight($charged_weight)
{        $kg_charged_weight=$charged_weight;
         $charged_weight=$charged_weight*1000;
            if($charged_weight<=500)
            {
                $charged_weight=0.5; 
            }
            else if($charged_weight>500 && $charged_weight<=750)
            {
                $charged_weight=0.7;   
            }
            else if($charged_weight>750 && $charged_weight<=1000)
            {
                $charged_weight=1;  
            }
            else if($charged_weight>1000 && $charged_weight<=1500)
            {
                $charged_weight=1.5; 
            }
            else if($charged_weight>1500 && $charged_weight<=2000)
            {
                $charged_weight=2; 
            }
            else if($charged_weight>2000 && $charged_weight<=2500)
            {
                $charged_weight=2.5; 
            }
            else if($charged_weight>2500 && $charged_weight<=3000)
            {
                $charged_weight=3; 
            }
            else if($charged_weight>3000 && $charged_weight<=3500)
            {
                $charged_weight=3.5; 
            }
            else if($charged_weight>3500 && $charged_weight<=4000)
            {
                $charged_weight=4; 
            }
            else if($charged_weight>4000 && $charged_weight<=4500)
            {
                $charged_weight=4.5; 
            }
            else if($charged_weight>4500 && $charged_weight<=5000)
            {
                $charged_weight=5; 
            }
            else 
            {
                
             $charged_weight=ceil($kg_charged_weight);
                 
            }
            return $charged_weight;
}

function GetCargoChargedWeight($charged_weight)
{        $kg_charged_weight=$charged_weight;
         $charged_weight=$charged_weight*1000;
            if($charged_weight<=10000)
            {
                $charged_weight=10; 
            }
            else 
            {
             $charged_weight=ceil($kg_charged_weight);
                 
            }
            return $charged_weight;
}
