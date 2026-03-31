<table class="table table-hover table-sm datatable table-bordered">
    <thead>
        <tr>
            <th rowspan="2" class="text-center">Seller Name</th>
            <?php
            $loop_date = $filter['end_date'];
            while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                echo "<th colspan='3' class=' row-fixed text-center' >" . date('F', strtotime($loop_date)) . "</th>";
                $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
            }

            ?>
        </tr>
        <tr>
            <?php
            $loop_date = $filter['end_date'];
            while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                echo "<th  class=' row-fixed'>Total</th>
                <th  class=' row-fixed'>COD</th>
                            <th class=' row-fixed'>Prepaid</th>";
                $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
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
                    while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime($filter['start_date']))) {
                        $month = strtolower(date('F', strtotime($loop_date)));
                        echo "<td>";
                        echo (isset($record->{$month})) ?  $record->{$month}->total_shipments : '0';
                        echo "</td><td>";
                        echo (isset($record->{$month})) ?  $record->{$month}->cod_shipments : '0';
                        echo "</td><td>";
                        echo (isset($record->{$month})) ?  $record->{$month}->prepaid_shipments : '0';
                        echo "</td>";
                        $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                    }
                    ?>

            <?php
            }
        }
            ?>
    </tbody>
</table>