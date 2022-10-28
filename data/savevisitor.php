<?php

$host_id = $_POST["host_id"];
$visitor_id = $_POST["visitors_id"];


require_once("../access/connection.php");

    $sql = "UPDATE visitor SET host_id = ? WHERE visitor_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ii", $host_id, $visitor_id);

    $stmt->execute();

echo "success";
