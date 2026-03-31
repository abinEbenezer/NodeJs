<?php
$filename = 'Kam_Report_' . time() . '.csv';
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv; ");
$file = fopen('php://output', 'w');
/*$loop_date = date("Y-m-t");
while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
    $array_week[] =  date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date))) . ' - Orders';
    $array_week[] =  date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date))) . ' - Booked';
    $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
}*/
$array_week = array();

$loop_date = date("Y-m-d");

while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
    $end = date('m', strtotime('this week sunday', strtotime($loop_date)));

    $start = date('m', strtotime('this week monday', strtotime($loop_date)));
    if ($end === date('m') and $start === date('m')) {
        $array_week[] =  date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date)));
        $array_week[] =  date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date)));
    }


    if ($start < date('m')) {
        $firstday =  date('dM', strtotime(date('Y-m-01')));
        $loopday = date('dM', strtotime('this week sunday', strtotime($loop_date)));
        $array_week[] =  $loopday . "-" . $firstday;
        $array_week[] =  $loopday . "-" . $firstday;
    }
    if ($end > date('m')) {
        $lastday =  date('dM', strtotime(date('Y-m-t')));
        $loopday = date('dM', strtotime('this week monday', strtotime($loop_date)));
        $array_week[] =  $lastday . "-" . $loopday;
        $array_week[] =  $lastday . "-" . $loopday;
    }
    $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
}
$array_month = array();
$loop_date = date('Y-m',  strtotime("-1 Months"));
while (date('Y-m', strtotime($loop_date)) >= date('Y-m',  strtotime("-3 Months"))) {
    $array_month[] =  date('F - Y', strtotime($loop_date));
    $array_month[] =  date('F - Y', strtotime($loop_date));

    $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
}
$header = array("Seller ID", "Company","Plan", "Status", "Account Manager", "Sales Manager");
$header = array_merge($header, $array_week, $array_month);
// pr($header);
fputcsv($file, $header);
$header2 = array("", "",  "", "", "");

$array_week_data = array();

$loop_date = date("Y-m-d");
while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
    $array_week_data[] =  'Orders';
    $array_week_data[] =  'Shipments';
    $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
}
$array_month_data = array();
$loop_date = date('Y-m',  strtotime("-1 Months"));
while (date('Y-m', strtotime($loop_date)) >= date('Y-m',  strtotime("-3 Months"))) {
    $array_month_data[] =  'Orders';
    $array_month_data[] = 'Shipments';

    $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
}
$header2 = array_merge($header2, $array_week_data, $array_month_data);
// pr($header);
// for ($i = 1; $i <= 5; $i++) {
//     $header2[] = "Notes {$i} Date";
//     $header2[] = "Notes {$i} Category";
//     $header2[] = "Notes {$i} Remarks";
//     $header2[] = "Notes {$i} By";
// }
fputcsv($file, $header2);
foreach ($records as $record) {
    // pr($record);
    //die;
    $seller_id = $record->seller_id;
    if (isset($records_mon->$seller_id->ord_mon) || isset($record->ord) || isset($records_mon->$seller_id->ship_mon) || isset($record->ship)) {
        $company = ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')') . "\n" . $record->phone;
        $pricing_plan = $record->pricing_plan;
        $status = $record->status == 1 ? 'Active' : 'Inactive';
        $row = array(
            $record->seller_id, $company,
            $pricing_plan,
            $status,
            ucwords($record->am_name),
            ucwords($record->sm_name)

        );
        $array_week_data = array();
        $loop_date = date("Y-m-d");
        while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
            $week = date('W', strtotime($loop_date));

            $array_week_data[] = (isset($record->ord->{$week})) ?  $record->ord->{$week} : '0';

            $array_week_data[] =  (isset($record->ship->{$week})) ?  $record->ship->{$week} : '0';

            $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
        }
        $array_mon_data = array();
        $loop_date = date('Y-m', strtotime("-1 Months"));
        while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime("-3 Months"))) {
            $month = strtolower(date('F', strtotime($loop_date)));

            $array_mon_data[] = (isset($records_mon->$seller_id->ord_mon->{$month})) ?  $records_mon->$seller_id->ord_mon->{$month} : '0';

            $array_mon_data[] = (isset($records_mon->$seller_id->ship_mon->{$month})) ?  $records_mon->$seller_id->ship_mon->{$month} : '0';

            $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
        }
        //notes_recoreds
        // $note = array();
        // if (isset($notes_recoreds->$seller_id) && !empty($notes_recoreds->$seller_id)) {
        //     $all_notes =   explode("|||", $notes_recoreds->$seller_id);
        //     if (!empty($all_notes)) {
        //         $all_notes = array_reverse($all_notes);
        //         foreach ($all_notes as $single_note) {
        //             $single_note = explode('<->', $single_note);
        //             $note_date = (!empty($single_note[3])) ? $single_note[3] : '';
        //             $note[] = date('Y-m-d', (int)$note_date);
        //             $note[] = (!empty($single_note[0])) ? $single_note[0] : '';
        //             $note[] = (!empty($single_note[1])) ? $single_note[1] : '';
        //             $note[] = (!empty($single_note[2])) ? $single_note[2] : '';
        //         }
        //     }
        // }
        // $row = array_merge($row, $array_week_data, $array_mon_data, $note);
        $row = array_merge($row, $array_week_data, $array_mon_data);
        fputcsv($file, $row);
    }
}
fclose($file);
exit;
