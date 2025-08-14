<?php

$con = new mysqli("localhost", "root", "", "assessment");

if(isset($_POST["id"])){

    $id = $_POST['id'];

    $query = "DELETE from events WHERE id = ?";

    $stmt = $con->prepare($query);

    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
        echo "Event removed successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>