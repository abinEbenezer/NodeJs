Dear <?= ucwords($company_name) ?>,<br />
<br />
Xpressbees has responded to the escalation(s).
<br />
You can view escalation(s) using the link given below:
<br /><br />
<?php
foreach ($escalations as $esc) {
?>
    => <a target="_blank" href="<?= base_url() . 'escalations/view/' . $esc->escalation_id; ?>">Escalation #<?= $esc->escalation_id ?></a><br />
<?php
}
?>
<br />
Xpressbees