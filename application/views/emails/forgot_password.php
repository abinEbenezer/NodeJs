Hi <?= $first_name . ' ' . $last_name; ?>,<br/>
<br/>
Please use the below given url to reset your password.
<br/><br/>
<a href="<?= base_url() . 'users/reset/' . $token; ?>">Click here to reset your password</a>
<br/><br/>
<small><b>Note:</b> Password reset link is valid for 10 minutes only.</small><br/>
<br/>
Thanks & Regards,<br/>
Xpressbees Team