<?php

$mysqli = new mysqli("localhost", "root", "", "marcs_db");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
