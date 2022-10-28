<?php

$martian_id = $_POST["martian_id"];
$first_name = $_POST["first_name"];
$last_name = $_POST["last_name"];
$base_id = $_POST["base_id"];
$super_id = $_POST["super_id"];

require_once("../access/connection.php");

if ($martian_id > 0) {
    $sql = "UPDATE martian SET first_name = ?, last_name = ?, super_id = ? WHERE martian_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssii", $first_name, $last_name, $super_id, $martian_id);

    $stmt->execute();
} else {
    $sql = "INSERT INTO martian (first_name, last_name, super_id, base_id) 
            VALUES(?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssii", $first_name, $last_name, $super_id, $base_id);

    $stmt->execute();
}

echo "success";
