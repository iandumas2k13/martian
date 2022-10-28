<?php

require_once("../access/connection.php");

$sql = "SELECT a.base_id , a.base_name, COUNT(b.martian_id) cnt  FROM base a
        LEFT JOIN martian b on b.base_id = a.base_id
        GROUP BY a.base_id
        ORDER BY a.base_name ";

$result = $mysqli -> query($sql);
$data = [];

while($row = $result -> fetch_assoc()) {
    array_push($data, $row);
}

echo json_encode($data);