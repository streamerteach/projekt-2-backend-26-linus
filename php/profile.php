<?php



$err_msg = "";
$userDateTime =-10;

function file_check(){
    $dir = "../files/";
    $a = scandir($dir);
    $test = true;
    if(!empty($a)){
        foreach($a as $file){
            if($file==$_SESSION["userName"].".txt"){
                $test = false;
            }
        }
        if($test){
            $myimg = fopen("../files/".$_SESSION["userName"].".txt", "w") or die("Unable to open file!");
            fclose($myimg);
        }
    }
}

file_check();

function calc_date(){
    if(!isset($_GET["datum"])) return;
    if($_GET["datum"]==""){
        echo "<br>"."Vänligen mata in ett datum";
        return;
    }
    $userDate = strtotime(test_input($_GET["datum"]));
    $todayDate =strtotime(date("Y-m-d"));

    $difference = round(($userDate - $todayDate)/8600);
    
    if($difference<0){
        print("<p>Ditt viktiga datum var för ".abs($difference)." dagar sedan</p>");
    }else if($difference>0){
        print("<p>Ditt viktiga datum är om ".abs($difference)." dagar</p>");
    }else{
        print("<p>Ditt viktiga datum är idag</p>");
    }
}

function profile_pick(){
    
    if(filesize("../files/".$_SESSION["userName"].".txt")==0){
        print('<img src="../gallery/img/Logo.svg" alt="A" width=100px>');
        return;
    }
    $myimg = fopen("../files/".$_SESSION["userName"].".txt", "r") or die("Unable to open file!");
    $img = fread($myimg, filesize("../files/".$_SESSION["userName"].".txt"));
    fclose($myimg);

    print('<img src="'.$img.'">');
    
}

function profile_pick_all(){
    $images=explode("<br>",print_img_list($_SESSION["userName"]));

    if($images[0]==""){
        return;
    }

    print('<article class="bubble">');
    print('<h1>Alla Profil Bilder</h1>');
        foreach($images as $img){
            print('<img src="'.$img.'"> <br>');
        }
    print('</article>');
    
    
}

function print_img_list(){
    $dir = "../files/profile-img/";
    $a = scandir($dir);
    $output="";
    if(!empty($a)){
        $i=0;
        foreach($a as $img){
            if($i>1){
                $test=explode("_",$img);
                if($test[0]==$_SESSION["userName"])
                $output.=($dir.$img."<br>");
            }
            $i++;
        }
    }
    return $output;
}


//profilbild
if (isset($_POST["submit"])) {
    $target_dir    = "../files/profile-img/";

    $target_file   = $target_dir .$_SESSION["userName"]."_". basename($_FILES["fileToUpload"]["name"]);
    $uploadOk      = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));



    // Check if image file is a actual image or fake image

    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        $err_msg += " File is not an image.";
        $uploadOk = 0;
    }

    // Check if file already exists
    //obs fixa inte bra
    if (file_exists($target_file)) {
        $err_msg .= " Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        $err_msg .= " Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
        $err_msg .= " Sorry, only JPG, JPEG & PNG   files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $err_msg .= " Sorry, your file was not uploaded.";
        // if everything is ok, try to upload file
    } else {
        
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        } else {
            $err_msg .= " Sorry, there was an error uploading your file.";
        }
    
        $myimg = fopen("../files/".$_SESSION["userName"].".txt", "w") or die("Unable to open file!");
        fwrite($myimg, $target_file);
        fclose($myimg);
    }

    header('Location: ../profile/');
    exit();

}



function calc_date_timer(){
    if(!isset($_GET["datumTid"])) return;
    if($_GET["datumTid"]==""){
        echo "<br>"."Vänligen mata in ett datum och tid";
        return;
    }
    global $userDateTime;
    $userDateTime = strtotime(test_input($_GET["datumTid"]));      
    

}

?>