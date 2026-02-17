<?php require "../php/handy_methods.php"?>
<?php include "../php/head.php"?>

<body>
    <div id="container">
        <?php include "../php/nav.php" ?>
        <?php include "../php/home.php" ?>
        <section id="home-page">
            <article class="bubble">
                <h1>Chatt fält</h1>
                <div class="falt">
                    <?php chatt_field()?>
                </div>
                <form action="./" method="post">
                    <input type="text" id="komentar" name="komentar" placeholder="Chatta">
                </form>
            </article>
            <article class="bubble">
                <h1>Besökare</h1>
                <div class="falt">
                    <?php besok_field()?>
                </div>
            </article>
        </section>
    </div>
</body>
</html>