<?php require "../php/handy_methods.php"?>
<?php include "../php/head.php"?>

<body>
    <div id="container">
        <?php include "../php/nav.php" ?>
        <?php include "../php/profile.php" ?>
        <section id="profile-page">
            <div id="user-info">
                <h1><?php if(!empty($_SESSION["userName"]))echo $_SESSION["userName"]?></h1>
                <?php profile_pick() ?>
            </div>
            <div id="profile-content">
                <article class="bubble">
                    <form action="./" method="get">
                        <label for="datum">Räkna ut hur långt det är till ditt viktiga datum</label><br>
                        <input type="date" id="datum" name="datum"><br>
                        <input type="submit" value="Kalkylera">
                        <?php calc_date()?>
                    </form>
                </article>
                <article class="bubble">
                    <p>Du kan ladda upp en profilbild här:</p>

                    <form action="../profile/" method="post" enctype="multipart/form-data">
                    Select image to upload:
                    <input type="file" name="fileToUpload" id="fileToUpload">
                    <input type="submit" value="Upload Image" name="submit">
                    <?php if($err_msg !== "") echo "<br>".$err_msg?>
                    </form>
                </article>
                <article class="bubble">
                    <form action="./" method="get">
                        <label for="datumTid">Ställ in en timer</label><br>
                        <input type="datetime-local" id="datumTid" name="datumTid"><br>
                        <input type="submit" value="Starta">
                        <?php calc_date_timer()?>
                    </form>
                    <div id="countdown"></div>
                    <?php if ($userDateTime !=-10): ?>
                        <script>
                        startCountdown(<?= $userDateTime ?>);
                        console.log("sadfadfd"+<?= $userDateTime ?>);
                        </script>
                    <?php endif; ?>

                    
                </article>
            </div>
            <div id="profile-picks">
                <?php profile_pick_all()?>
            </div>
        </section>
    </div>
</body>
</html>