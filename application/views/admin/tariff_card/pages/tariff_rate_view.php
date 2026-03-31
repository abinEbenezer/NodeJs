<?php
$planData   = array();
$pickupData = array();
$dropData   = array();
foreach($ratedata as $ad)
{
    $planData[$ad->pickup][$ad->destination]['rate'] = $ad->rate;
    $planData[$ad->pickup][$ad->destination]['id'] = $ad->id;
    if(!in_array($ad->pickup,$pickupData))
        $pickupData[] = $ad->pickup;
    if(!in_array($ad->destination,$dropData))
        $dropData[] = $ad->destination;
}
?>
<div class="table-responsive">
<table class="table table-hover table-sm editableTable">
    <thead>
        <tr>
        <th class="text-center">Pickup</th>
        <?php foreach($dropData as $drop){ ?>
            <th><?= $drop; ?></th>
        <?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php 
            for($i=0; $i < count($pickupData); $i++)
            {
            ?>
                <tr>
                    <td><?php echo $dropData[$i];?></td>
                <?php    
                for($j=0; $j < count($dropData); $j++)
                {
                ?>
                    <td>
                    <div class="input-group" style="flex-wrap: unset;">
                        <input style="width: 80px;" class="form-control" name="rate" id="rate_<?php echo $planData[$pickupData[$i]][$dropData[$j]]['id'];?>" value="<?php echo $planData[$pickupData[$i]][$dropData[$j]]['rate'];?>"></input>
                        <div class="input-group-append">
                            <span class="input-group-text bg-gray-400"><i class="mdi mdi-check-circle" id="<?php echo $planData[$pickupData[$i]][$dropData[$j]]['id'];?>" onclick="updaterate(<?php echo $planData[$pickupData[$i]][$dropData[$j]]['id']; ?>)" style="cursor: pointer;" title="Change the Tariff Rate"></i></span>
                        </div>
                    </div>
                    </td>
                <?php    
                }
                ?>
                </tr>
            <?php
            }
        ?>
    </tbody>
</table>
</div>
<script>
    function updaterate(id) {
    var val = $('#rate_'+id).val();
    $.ajax({
        url: 'admin/cargo_tariff/updaterate',
        type: "POST",
        data: {id:id,val:val},
        cache: false,
        success: function (data)
        {
            if(data.success){
                alert(data.success);
                location.reload();
            }
            else{
                alert(data.error);
            }
        }
    });
}
</script>