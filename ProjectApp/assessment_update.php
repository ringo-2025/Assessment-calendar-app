<?php

$con = new mysqli("localhost", "root", "", "assessment");

if(isset($_POST["id"])){

    $id = $_POST['id'];
    $title = $_POST['title'];
    $start = $_POST['start'];
    $end = $_POST['end'];

    $query = "UPDATE events SET title = ?, start_event = ?, end_event = ? WHERE id = ?";

    $stmt = $con->prepare($query);

    $stmt->bind_param("ssss", $title, $start, $end, $id);

    if ($stmt->execute()) {
        echo "Event updated successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>