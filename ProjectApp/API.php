<?php

$secute_token = "my_secure_token_74123698";

if (!isset($_GET['token']) || $_GET['token'] != $secute_token) {
    http_response_code(403);
    echo json_encode(["message" => "Forbidden"]);
    exit();
}

$con = mysqli_connect("localhost","root","","student_regist");
$result = array();
if ($con) {

    $sql = "SELECT * FROM studentusers";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        header("Content-Type: JSON");

        $i = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $response[$i]["id"] = $row["id"];
            $response[$i]["programme"] = $row["programme"];
            $response[$i]["year"] = $row["year"];
            $response[$i]["studentid"] = $row["studentid"];
            $response[$i]["last_login"] = $row["last_login"];

            $i++;
        }
        echo json_encode($response, JSON_PRETTY_PRINT);
    }


}else{
    echo"Database connected fail";
}
?>
