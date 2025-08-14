<?php

$con = new mysqli("localhost", "root", "", "assessment");

if(isset($_POST["title"])){

    $title = $_POST['title'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $allowed_program = $_POST['allowed_program'];

    $query = "INSERT INTO events (title, start_event, end_event, allowed_program) VALUES (?, ?, ?, ?)";

    $stmt = $con->prepare($query);

    $stmt->bind_param("ssss", $title, $start, $end, $allowed_program);

    if ($stmt->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>