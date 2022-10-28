<?php

$visitor_id = $_POST["visitor_id"];
$first_name = $_POST["first_name"];
$last_name = $_POST["last_name"];


require_once("../access/connection.php");

if ($visitor_id > 0) {
    $sql = "UPDATE visitor SET first_name = ?, last_name = ? WHERE visitor_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssi", $first_name, $last_name, $visitor_id);

    $stmt->execute();
} else {
    $sql = "INSERT INTO visitor (first_name, last_name) 
            VALUES(?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ss", $first_name, $last_name);

    $stmt->execute();
}

echo "success";
