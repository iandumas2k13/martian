<?php

$martian_id = $_POST["visitor_id"];

require_once("../access/connection.php");

$sql = "DELETE FROM visitor WHERE visitor_id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $martian_id);

$stmt->execute();

echo "success";