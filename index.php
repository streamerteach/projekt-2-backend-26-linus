<?php require "./php/handy_methods.php"?>
<?php  include "./php/splashCookie.php";?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Corinthia:wght@400;700&display=swap" rel="stylesheet">

    <title>Arcadia</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/landing.css">
</head>

<body id="splash-body">
    <?php 
        visaKakSamtycke();
    ?>
    <section id="Banner">
        <img src="./gallery/img/Logo.svg" alt="Logo" width="100">
        <svg viewBox="0 0 100 18">
            <text x="0" y="13">ARCADIA</text>
        </svg>
    </section>
    <div id="landContainer">

        <section id="land">
            <h1>Välkommen<?php if(!empty($_SERVER['REMOTE_USER']))echo " ".$_SERVER['REMOTE_USER']; echo "!" ?></h1>
            <p>Arcadia kör på php version <?php echo phpversion()?></p>
            <p>Appache versionen är <?php $appache = explode("(Win64)",apache_get_version()); $appache= explode("/" , $appache[0]); echo $appache[1]  ?></p>
            <?php if(!empty($_COOKIE["first-visit"])) echo '<p>Du var här första gången '.$_COOKIE["first-visit"] ?></p>
            <a href="./home/"><button>Hemsidan</button></a>  <a href="./logIn/"><button>logga in</button></a>
        </section>
    </div>
    <?//php phpinfo() ?>
</body>

</html>