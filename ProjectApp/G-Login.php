<?php

session_start();


$_SESSION["username"] = "Guest";
$_SESSION["role"] = "visitor";
header("Location:app.php");
die();


?>