<table class="table table-hover table-sm datatable table-bordered">
    <thead>
        <tr>
            <th rowspan="2" class="text-center">Seller Name</th>
            <?php
            $loop_date = $filter['end_date'];
            while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime($filter['start_date']))) {
                echo "<th colspan='3' class=' row-fixed text-center'>" . date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date))) . "</th>";
                $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
            }
            ?>
        </tr>
        <tr>
            <?php
            $loop_date = $filter['end_date'];
            while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime($filter['start_date']))) {
                echo "<th  class=' row-fixed'>Total</th>
                <th  class=' row-fixed'>COD</th>
                            <th class=' row-fixed'>Prepaid</th>";
                $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($records)) {
            foreach ($records as $record) {
        ?>
                <tr>
                    <td><?= ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')') ?></td>
                    <?php
                    $loop_date = $filter['end_date'];
                    while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime($filter['start_date']))) {
                        $week = date('W', strtotime($loop_date));
                        echo "<td>";
                        echo (isset($record->{$week})) ?  $record->{$week}->total_shipments : '0';
                        echo "</td><td>";
                        echo (isset($record->{$week})) ?  $record->{$week}->cod_shipments : '0';
                        echo "</td><td>";
                        echo (isset($record->{$week})) ?  $record->{$week}->prepaid_shipments : '0';
                        echo "</td>";
                        $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
                    }
                    ?>

            <?php
            }
        }
            ?>
    </tbody>
</table>