<!DOCTYPE html>
<html>
<head>
<title>User Logs</title>
</head>
<style>
    table, th, td {
  border: 1px solid black;
}
    </style>
<body>


	<table class="table table-hover table-sm">
		<thead>
			<tr>
				<th>UserID</th>
				<th>Channel</th>
				<th>Message</th>
				<th>Data</th>
				<th>Date</th>
			</tr>
		</thead>
			<tbody>
			<?php
			if (!empty($logs)) {
			foreach ($logs as $data_log) {
            ?>
			<tr>
				<td><?php echo $data_log->user_id ?></td>
                <td><?= $data_log->channel; ?></td>
                <td><?= $data_log->message; ?></td>
                <td><?= $data_log->data; ?></td>
				<td><?= $data_log->created_at ?></td>
				</tr>									
			<?php
				}
			} else {
			?>
			<tr>
				<td colspan="11" class="text-center">No Records found</td>
			</tr>
			<?php } ?>
			</tbody>
			</table>
								
</body>
</html>