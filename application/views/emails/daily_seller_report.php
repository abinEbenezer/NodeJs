Dear All,<br />
<br />
Please find below Over All comparison for last month VS this month till date.</br />
<br /><br />
<table border="1">
    <thead>
        <tr>
            <th>CLientType</th>
            <th>LastMonthTillDate</th>
            <th>YesterdayInscanCount</th>
            <th>CurrentMonthTillDate</th>
            <th>GOLM</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $ecom; ?></td>
            <td style="text-align: center;"><?= $lmtd_total =  array_sum(array_column($stats, 'last_month_till_date')); ?></td>
            <td style="text-align: center;"><?= $yesterday_total =  array_sum(array_column($stats, 'yesterday_total')); ?></td>
            <td style="text-align: center;"><?= $cmtd_total =  array_sum(array_column($stats, 'current_month_till_date')); ?></td>
            <td style="text-align: center;"><?= ($cmtd_total > 0 && $lmtd_total > 0) ? round(($cmtd_total / $lmtd_total) * 100, 2) : '0'; ?></td>
        </tr>
    </tbody>
</table>
<br /><br />
Please find below client wise comparison for last month VS this month till date.<br /><br />
<table border="1">
    <thead>
        <tr>
            <th>ClientName</th>
            <th>LastMonthTillDate</th>
            <th>YesterdayInscanCount</th>
            <th>CurrentMonthTillDate</th>
            <th>GOLM</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($stats)) {
            $i = 1;
            $last_total_others = $yesterday_total_others = $current_total_others = 0;
            foreach ($stats as $stat) {
                if ($i <= 100) {
        ?>
                    <tr>
                        <td><?= ucwords($stat->company_name); ?> (<?= ucwords($stat->fname . ' ' . $stat->lname); ?>)</td>
                        <td style="text-align: center;"><?= $stat->last_month_till_date; ?></td>
                        <td style="text-align: center;"><?= $stat->yesterday_total; ?></td>
                        <td style="text-align: center;"><?= $stat->current_month_till_date; ?></td>
                        <td style="text-align: center;"><?= ($stat->current_month_till_date > 0 && $stat->last_month_till_date > 0) ? round(($stat->current_month_till_date / $stat->last_month_till_date) * 100, 2) : '0'; ?></td>
                    </tr>
                <?php
                    $i++;
                } else {
                    $last_total_others += $stat->last_month_till_date;
                    $yesterday_total_others += $stat->yesterday_total;
                    $current_total_others += $stat->current_month_till_date;
                }
                $i++;
            }

            if ($last_total_others > 0) {
                ?>
                <tr>
                    <td>Others</td>
                    <td style="text-align: center;"><?= $last_total_others ?></td>
                    <td style="text-align: center;"><?= $yesterday_total_others; ?></td>
                    <td style="text-align: center;"><?= $current_total_others; ?></td>
                    <td style="text-align: center;"><?= ($current_total_others > 0 && $last_total_others > 0) ? round(($current_total_others / $last_total_others) * 100, 2) : '0'; ?></td>
                </tr>
        <?php
            }
        } ?>
    </tbody>
</table>
<br /><br />
Thanks,<br />
Xpressbees