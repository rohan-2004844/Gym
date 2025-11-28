<?php 
session_start();
$name = $_REQUEST["name"];
$email = $_REQUEST["email"];
$subject = $_REQUEST["subject"];
$detail = $_REQUEST["detail"];
$min_len = 5;
$error = [];

if(empty($name)){
    $error["name_error"] = "Please Enter Your Name !";
}else if(strlen($name) < $min_len){
    $error["name_error"] = "Name must be minimum 5 Characters !";
}else if(empty($email)){
    $error["email_error"] = "Please enter an email";
}else if(empty($subject)){
    $error["subject_error"] = "Please enter a subject";
}

if(count($error) > 0){
    $_SESSION["error"] = $error;
    $_SESSION["old-data"] = $_REQUEST;
    header("Location: ../index.php");
}
else{
    include_once("../database/env.php");
    $querry = "INSERT INTO `contacts`(`name`, `email`, `subject`, `detail`) VALUES ('$name','$email','$subject','$detail')";
    $res = mysqli_query($conn, $querry);

    if($res){
        $_SESSION['res'] = [
            'type' =>  'success',
            'msg' => 'Successfully Done'
        ];
        header("Location: ../contactus.php");
    }else{
         $_SESSION['res'] = [
            'type' =>  'error',
            'msg' => 'Please Try Again'
         ];
        header("../index.php");
    }
}