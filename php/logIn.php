<?php

//testa alltid all användar data
if (!empty($_REQUEST['email'])) {
    $email = test_input($_REQUEST['email']);
    $password = test_input($_REQUEST['password']);

    if($password=="hemlis"){
        $_SESSION['email']=$email;
        $_SESSION["userName"]="admin";
        besokplus();
        header("Refresh:1; url=../home/");
    }
    if(!empty($_SESSION["email"])&&!empty($_SESSION["password"])){
        if($_SESSION["email"]==$email&&$_SESSION["password"]==$password){
            $_SESSION["userName"]=$_SESSION["email"];
            besokplus();
            header("Refresh:1; url=../home/");
        }
    }
}



registerNewUser();

?>
<article class="form">
    <h1>Logga in</h1>
    <form action="./index.php" method="POST">
        E-mail:<br> <input type="text" name="email"><br>
        Lösenord:<br> <input type="password" name="password"><br>
        <br><input type="submit" value="Logga in">
        <p>Har du inte ett konto? <a href="./index.php?form=register"> Registrera dig!</a></p>
    </form>
</article>