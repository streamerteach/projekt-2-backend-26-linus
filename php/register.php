<?php
if ($_GET["form"] == "register") {
    print('
    <article class="form">
    <h1>Registrera dig</h1>
    <form action="./index.php" method="POST">
        Användarnamn:<br> <input type="text" name="newUserName"><br>
        E-mail:<br> <input type="text" name="newEmail"><br>
        Lösenord:<br> <input type="password" name="newPassword"><br>
        Upprepa Lösenord:<br> <input type="password" name="newPasswordU"><br>
        <br><input type="submit" value="Registrera dig">
        <p>Har du redan ett konto? <a href="./index.php?form=logIn"> Logga in!</a></p>
    </form>
</article>
    ');
}



function registerNewUser(){
    if(empty($_POST["newUserName"])){
        return;
    }
    if(empty($_POST["newEmail"])){
        return;
    }
    if(empty($_POST["newPassword"])){
        return;
    }
    if(empty($_POST["newPasswordU"])){
        return;
    }

    $newUserName = test_input($_POST["newUserName"]);
    $newEmail = test_input($_POST["newEmail"]);
    $newPassword = test_input($_POST["newPassword"]);
    $newPasswordU = test_input($_POST["newPasswordU"]);

    if($newPassword !== $newPasswordU){
        return;
    }

    //temp
    $_SESSION["email"]=$newEmail;
    $_SESSION["password"]=$newPassword;

    $msg = $newPassword;

    mail($newEmail,"your password",$msg);

    print("Your random number is ".rand());

}
