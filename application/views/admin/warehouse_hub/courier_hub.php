<table class="table table-secondary p-t-0">
    <thead>
        <tr>
            <th>Courier Name</th>
            <th>Hub Contact Person</th>
            <th>Hub Email</th>
            <th>Hub Contact No</th>
            <th>Hub Address</th>
            <th>Boy Name</th>
			<th>Other Contact</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($hublist)){
            foreach ($hublist as $hub) {
                ?>
                <tr>
                    <td><?= $hub->courier_name;?></td>
                    <td><?= $hub->person_name;?></td>
                    <td><?= $hub->person_email;?></td>
                    <td><?= $hub->person_phone;?></td>
                    <td style="width: 15%;" ><?= $hub->hub_address;?></td>
                    <td><?= $hub->boy_name;?></td>
                    <td><?= $hub->boy_contact;?></td>
					<td>
					<a href="#" class="btn btn-sm btn-outline-info edit-hub-button"><i class="mdi mdi-lead-pencil"></i></a>
					<a href="<?php echo base_url('admin/warehouse_hub/hub_delete/');?><?php echo $hub->id;?>" onclick=" return confirm('Are you sure to Delete Warehouse Hub Details?');" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-delete"></i></a>
					</td>
				</tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="6" class="text-center">No Records Found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<div class="modal fade edit_hub_form_page"  tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <form method="post" class="edit_warehouse_hub_form" id="edit_warehouse_hub_form">
                <?php include VIEWPATH . 'admin/warehouse_hub/edit_hub_form.php'; ?>
            </form>
        </div>
    </div>
</div>
