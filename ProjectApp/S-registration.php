<?php

session_start();


$con = mysqli_connect("localhost", "root", "", "student_regist");

if (!$con) {
    die("something went wrong;");
}

$prog = $_POST['programme'];
$year = $_POST['year'];
$stu_id = $_POST['studentID'];

$errors = array();
if(empty($prog) OR empty($year) OR empty($stu_id)) {
    array_push($errors,'Registration failed! All fields are required, please regist again');
}

$sql = "SELECT * FROM studentusers WHERE studentid = '$stu_id'";
$result = mysqli_query($con,$sql);
$rowCount = mysqli_num_rows($result);

if($rowCount > 0){
    array_push($errors,"This Student ID already exists! Please regist again");
}

if(count($errors) > 0){
    foreach($errors as $error){
        echo "<h1>$error</h1>";
    }
    echo "<button onclick='location.replace(`StudentLogin.html`)'>ok</button>";
}else{
    $sql = "INSERT INTO studentusers (programme, year, studentid) VALUES (?, ?, ?)";
    $stmt = mysqli_stmt_init($con);
    $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
    if($prepareStmt){
        mysqli_stmt_bind_param($stmt,"sss", $prog, $year, $stu_id);
        mysqli_stmt_execute($stmt);
        echo '<script language="javascript">';
        echo 'alert("registered successfully")';
        echo '</script>';
        header("location:StudentLogin.html");
    }else{
        die("something went wrong");
    }
}

?>