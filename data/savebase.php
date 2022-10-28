<?php

$base_id = $_POST["base_id"];
$base_name = $_POST["base_name"];
$founded = $_POST["founded"];

require_once("../access/connection.php");

if ($base_id > 0) {
    $sql = "UPDATE base SET base_name = ?, founded = ? WHERE base_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssi", $base_name, $founded, $base_id);

    $stmt->execute();
} else {
    $sql = "INSERT INTO base (base_name, founded) 
            VALUES(?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ss", $base_name, $founded);

    $stmt->execute();
}

echo "success";