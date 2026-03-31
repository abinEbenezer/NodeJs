<button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <i class="mdi mdi-phone"></i>
</button>
<div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <button class="dropdown-item make_ivr_call" data-toggle="modal" data-target=".make_ivr_call_modal" data-escalation-id="<?= $escalation_id; ?>">Call</button>
    <button class="dropdown-item view_ivr_history" data-toggle="modal" data-target=".ivr_history_modal" data-escalation-id="<?= $escalation_id; ?>">View History</button>
</div>