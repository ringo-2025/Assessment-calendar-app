<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "teacher_regist");

if (!$con) {
    die("something went wrong;");
}

$name = $_POST['user'];
$pass = $_POST['password'];

$passwordHash = password_hash($pass, PASSWORD_DEFAULT);

$errors = array();
if(empty($name) OR empty($pass)){
    array_push($errors,'Registration failed! All fields are required, please regist again');
}

$sql = "SELECT * FROM teacherusers WHERE name = '$name'";
$result = mysqli_query($con,$sql);
$rowCount = mysqli_num_rows($result);

if($rowCount > 0){
    array_push($errors,"This username already exists! Please regist again");
}

if(count($errors) > 0){
    foreach($errors as $error){
        echo "<h1>$error</h1>";
    }
    echo "<button onclick='location.replace(`TeacherLogin.html`)'>ok</button>";
}else{
    $sql = "INSERT INTO teacherusers (name, password) VALUES (?, ?)";
    $stmt = mysqli_stmt_init($con);
    $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
    if($prepareStmt){
        mysqli_stmt_bind_param($stmt,"ss", $name, $passwordHash);
        mysqli_stmt_execute($stmt);
        echo"<p>registered successfully</p>";
        header("location:TeacherLogin.html");
    }else{
        die("something went wrong");
    }
}

?>