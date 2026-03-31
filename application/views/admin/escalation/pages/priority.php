<div class="btn-group" role="group">
    <?php switch ($esc_priority) {
        case 'low':
            $btn_class = 'success';
            break;
        case 'medium':
            $btn_class = 'info';
            break;
        case 'high':
            $btn_class = 'warning';
            break;
        case 'urgent':
            $btn_class = 'danger';
            break;
        default:
            $btn_class = 'secondary';
    } ?>
    
    <button id="btnGroupDrop1" type="button" class="btn badge badge-<?= $btn_class; ?> dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <?= ucwords($esc_priority); ?> 
 </button>
    <!-- <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 36px, 0px);">
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="low" class="dropdown-item text-success change-escalation-priority">Low</button>
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="medium" class="dropdown-item text-info change-escalation-priority">Medium</button>
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="high" class="dropdown-item text-warning change-escalation-priority">High</button>
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="urgent" class="dropdown-item text-danger change-escalation-priority">Urgent</button>
    </div> -->
    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 36px, 0px);">
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="P1" class="dropdown-item text-success change-escalation-priority">P1</button>
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="P2" class="dropdown-item text-info change-escalation-priority">P2</button>
        <button data-escalation-id="<?= $esc_priority_id; ?>" data-escalation-priority="P3" class="dropdown-item text-warning change-escalation-priority">P3</button>
    </div>
</div>