<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, height=device-height, minimum-scale=1.0, user-scalable=0">
    <meta name="referrer" content="origin">
    <base href="/">
    <title>Xpressbees Login</title>
    <meta data-browser="chrome" data-browser-major="81">
    <link href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" rel="icon" />
    <!-- <link href="<?php echo base_url(); ?>assets/login/css/loginstyle.css" rel="stylesheet"> -->
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-152000555-1"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-152000555-1');
    gtag('config', 'AW-369022235');
    </script>
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '474578230486042');
        fbq('track', 'PageView');
    </script>
    
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=474578230486042&ev=PageView&noscript=1"/></noscript>
    <style>
        .formerror {
            color: #cc0033 !important;
        }

        .formerror p {
            color: #cc0033 !important;
            font-weight: 600;
            font-family: sans-serif;
        }

        .formsuccess {
            color: green !important;
        }

        body
{
font-family: 'Poppins';
}

* {box-sizing: border-box}

/* Full-width input fields */
input[type=text], input[type=password], input[type=email]
{
    font-size: 18px;
    font-weight: 400;
    font-family: poppins;
    width: 100%;
   
    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;

}
input[type=text]:focus, input[type=password]:focus, input[type=email]:focus
{
    font-size: 18px;
    font-weight: 400;
    font-family: poppins;
    width: 100%;

    margin: 8px 0;
    display: inline-block;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  
}

hr {

margin-bottom: 25px;
}

/* Set a style for all buttons */
button {
border-radius:5px;
background-color:black;
color: white;
padding: 14px 20px;
margin: 8px 0;
border: none;
cursor: pointer;
width: 100%;
opacity: 0.9;
}

button:hover {
opacity:1;
background-color:#cc0033;
}
.abc
{
margin-top: 126px;
text-align: center;
}
.welcome
{
font-family:poppins;	
font-size:36px;
color:black;
margin-top:10px;
cursor:pointer;
}
.login
{
font-family:poppins;	
font-size:18px;
color:#333333;

}
.label
{
text-align: left;

}
.forget
{
cursor: pointer;
color: #ff9600 !important;
margin-left: 208px;
text-align:center;

}
.resp
    {
        margin-left:310px;
    }
.forgeta
{
cursor: pointer;
color: #ff9600 !important;
text-align:center;
margin-top:21px;


}
a{
cursor: pointer;
color: #ff9600 !important;
}
.forgeta a{
cursor: pointer;
color: #ff9600 !important;
text-align: center;
margin-top: 21px;
}
.account
{

margin-top:20px;
margin-left: 75px;
}
.forgetr
{
margin-top: 20px;
cursor: pointer;

}
@media (min-width: 481px) and (max-width: 767px)
{
    .mobile
    {
    display:none;
    background-image: url("img/LeftImage.png");
    }
    .forget
    {
    cursor: pointer;
    color:#cc0033;
    margin: 0 auto;
    text-align:center;
    
    }
    .forgeta
    {
    cursor: pointer;
    color:#cc0033;
    text-align:center;
    margin-top:21px;
    }
    .resp
    {
        margin-left:170px !important;
    }
    
    .abc
    {
        margin-top: 26px;
        text-align: center;
    }
    .account
    {
    margin-top:20px;
    margin-left: 40px;
    }
}
.vl {
  border-left: 1px solid #9d9c9c;
  height: 150px;
}
@media (min-width: 320px) and (max-width: 480px)
{
    .mobile
    {
    display:none;
    background-image: url("img/LeftImage.png");
    }
    .forget
    {
    cursor: pointer;
    color:#cc0033;
    margin: 0 auto;
    text-align:center;
    
    }
    .resp
    {
        margin-left:170px !important;
    }
    .forgeta
    {
    cursor: pointer;
    color:#cc0033;
    text-align:center;
    margin-top:21px;
    }
    
    .abc
    {
        margin-top: 26px;
        text-align: center;
    }
    .account
    {
    margin-top:20px;
    margin-left: 40px;
    }
}
    </style>
</head>
<body>
    <div class="container-fluid" style="margin-left: -15px;">
        <?= $maincontent; ?>
    </div>
</body>
</html>