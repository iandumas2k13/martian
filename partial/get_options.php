<?php
require_once("../access/connection.php");

$base_id = $_REQUEST['base_id'];

$sql = "select  martian_id,concat(first_name,' ', last_name) name from martian where  base_id =?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $base_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result -> fetch_assoc()) {
    array_push($data, $row);
}


echo json_encode($data);