<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "student_regist");

if (!$con) {
    die("something went wrong;");
}

$stu_id = $_POST['studentID'];


$sql = "SELECT * FROM studentusers WHERE studentid = '$stu_id'";
$result = mysqli_query($con,$sql);
$user = mysqli_fetch_array($result, MYSQLI_ASSOC);

if($user){

    $_SESSION["username"] = $stu_id;
    $_SESSION["role"] = "student";
    $current_time = date("Y-m-d H:i:s");
    $update_stmt = $con->prepare("UPDATE studentusers SET last_login = ? WHERE studentid = ?");
    $update_stmt->bind_param("ss", $current_time, $stu_id);
    $update_stmt->execute();

    $query = "SELECT programme FROM studentusers WHERE studentid = '$stu_id'";
    $res = mysqli_query($con,$query);
    $user_check = mysqli_fetch_array($res, MYSQLI_ASSOC);
    if($user_check){
        $_SESSION["programme"] = $user_check["programme"];
    }
    else{
        echo"something went wrong";
    }
    header("Location:app.php");
    die();


}else{
    echo"<h1>student ID not match, please try again</h1>";
    echo"<button onclick='location.replace(`StudentLogin.html`)'>ok</button>";
}

?>