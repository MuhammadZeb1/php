<?php
$connection = mysqli_connect("localhost", "root", "", "learn_db");

if (!$connection) {
   echo "Connection failed: " . mysqli_connect_error();
}else {
   echo "Connected successfully";
}

mysqli_set_charset($connection, "utf8mb4");