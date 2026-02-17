<?php

function chatt_field(){
    $chat="";
    $myfile = fopen("../files/chatt.txt", "r") or die("Error: Unable to open file!");
    while(!feof($myfile)) {
        $chat .='<p>'.fgets($myfile).'</p>*break*';
      }
    fclose($myfile);

    $chat = explode("*break*",$chat);
    $chat = array_reverse($chat);

    foreach($chat as $msg){
        print($msg);
    }

    
}

function besok_field(){
    $besok="";
    $myfile = fopen("../files/besok.txt", "r") or die("Error: Unable to open file!");
    while(!feof($myfile)) {
        $besok .='<p>'.fgets($myfile).'</p>*break*';
      }
    fclose($myfile);

    $besok = explode("*break*",$besok);
    $besok = array_reverse($besok);
    
    print("<p>".sizeOf($besok)." besökare</p>");

    foreach($besok as $msg){
        print($msg);
    }
    
    
}

if (isset($_POST["komentar"])) {
    $myfile = fopen("../files/chatt.txt", "a") or die("Unable to open file!");
    $txt = $_SESSION["userName"].":\t".test_input($_POST["komentar"])."\t".date("H:i")."\n";
    fwrite($myfile, $txt);
    fclose($myfile);
    header('Location: ../home/');
    exit();
}