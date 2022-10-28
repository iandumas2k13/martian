<?php

$martian_id = $_POST["martian_id"];

require_once("../access/connection.php");

$sql = "DELETE FROM martian WHERE martian_id=?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $martian_id);

$stmt->execute();

echo "success";