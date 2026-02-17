<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

//starta en session för alla användare
session_start();
//
date_default_timezone_set("Europe/Helsinki");

//Funktion för input sanitering
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (empty($_COOKIE['icke_funktionella_kakor']) && $_SERVER['REQUEST_URI']!="/~karllinu/Arcadia-Back-End/") {
    header("Location: /~karllinu/Arcadia-Back-End/");
}

if(empty($_SESSION["userName"])){
    $_SESSION["userName"]="Guest";
}

//besök räknare
function besokplus() {
    $myfile = fopen("../files/besok.txt", "a") or die("Unable to open file!");
    $txt = $_SESSION["userName"].":\t".date("d-m-Y H:i")."\n";
    fwrite($myfile, $txt);
    fclose($myfile);
}