<?php
include './config.php';
$get_id = $_GET['id'] ?? null;

$sql_query = "DELETE FROM `data` WHERE `id` = ?";
$stmt = mysqli_prepare($connection, $sql_query);
mysqli_stmt_bind_param($stmt, "i", $get_id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo "Record with ID {$get_id} deleted successfully.";
    echo "<script> window.location.href = './index.php';</script>";
} else {
    echo "No record found with ID {$get_id}.";
}

echo "ID to delete: " . $get_id . "<br>";

?>