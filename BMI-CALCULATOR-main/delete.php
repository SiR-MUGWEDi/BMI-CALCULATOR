<?php
include "db.php";

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid record ID.");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM bmi_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: records.php");
exit();
?>