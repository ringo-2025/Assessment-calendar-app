<?php
session_start();
$con = new mysqli("localhost", "root", "", "assessment");

$userRole = $_SESSION["role"];

$data = array();

$sql = "";
if($userRole === "teacher"){
    $sql = "SELECT * FROM events ORDER BY id";
}
else{
    $stud_id = $_SESSION["username"];
    $programme = $_SESSION["programme"];

    $sql = "SELECT * FROM events WHERE allowed_program = '$programme' ORDER BY id";
}

$stmt = $con->prepare($sql);

$stmt->execute();

$result = $stmt->get_result();

foreach ($result as $row) {

    $data[] = array(

        "id" => $row["id"],
        "title" => $row["title"],
        "start" => $row["start_event"],
        "end" => $row["end_event"],
        "allowed_program" => $row["allowed_program"],
    );
}

echo json_encode($data);

?>