<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "teacher_regist");

if (!$con) {
    die("something went wrong;");
}

$name = $_POST['user'];
$pass = $_POST['password'];

$sql = "SELECT * FROM teacherusers WHERE name = '$name'";
$result = mysqli_query($con,$sql);
$user = mysqli_fetch_array($result, MYSQLI_ASSOC);

if($user){

    if(password_verify($pass,$user["password"])){
        $_SESSION["username"] = $name;
        $_SESSION["role"] = "teacher";
        header("Location:app.php");
        die();
    }else{
        echo"<h1>password does not match, please try again</h1>";
        echo"<button onclick='location.replace(`TeacherLogin.html`)'>ok</button>";
    }

}else{
    echo"<h1>username not match, please try again</h1>";
    echo"<button onclick='location.replace(`TeacherLogin.html`)'>ok</button>";
}

?>