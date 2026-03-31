<html lang="en" dir="ltr" >
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, height=device-height, minimum-scale=1.0, user-scalable=0">
        <meta name="referrer" content="origin">
        <title>Xpressbees Forgot Password</title>
        <base href="/">
        <meta data-browser="chrome" data-browser-major="81">
        <link href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" rel="icon"/>
        <link href="<?php echo base_url();?>assets/login/css/loginstyle.css" rel="stylesheet">
        <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
        <style>
            .formerror{color: #cc0033 !important;}
            .formerror p{color: #cc0033 !important;font-weight: 600;font-family: sans-serif;}
            .formsuccess{color: green !important;}
        </style>
    </head>
    <body>
        <div class="container-fluid" style="margin-left: -15px;">
            <?= $maincontent; ?>
        </div>

</body>
</html>