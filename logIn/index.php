<?php require "../php/handy_methods.php"?>
<?php include "../php/head.php"?>

<body>
    <?php  // kolla om det fins data i get fälte senare cookie
        if(empty($_GET["form"])) $_GET["form"]="logIn";
     ?>
    
    
    <div id="container">
        <?php include "../php/nav.php" ?>
        <section id="FORM">
            <?php
                include "../php/register.php";
            ?>

            <?php
                if ($_GET["form"] == "logIn") {
                    include "../php/logIn.php";
                }
            ?>

        </section>
    </div>
</body>

</html>