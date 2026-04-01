<?php
include "db.php";

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = clean_input($_POST['id']);
    $firstName = clean_input($_POST['first_name']);
    $lastName = clean_input($_POST['last_name']);
    $age = clean_input($_POST['age']);
    $weight = clean_input($_POST['weight']);
    $height = clean_input($_POST['height']);

    if (!filter_var($id, FILTER_VALIDATE_INT)) {
        die("Invalid ID.");
    }

    if (!preg_match("/^[A-Za-z\s]+$/", $firstName) || !preg_match("/^[A-Za-z\s]+$/", $lastName)) {
        die("Names must contain letters only.");
    }

    if (!is_numeric($age) || $age < 1 || $age > 120) {
        die("Invalid age.");
    }

    if (!is_numeric($weight) || $weight <= 0 || $weight > 500) {
        die("Invalid weight.");
    }

    if (!is_numeric($height) || $height < 0.5 || $height > 3) {
        die("Invalid height.");
    }

    $bmi = $weight / ($height * $height);
    $bmi = round($bmi, 2);

    if ($bmi < 18.5) {
        $status = "Underweight";
    } elseif ($bmi < 25) {
        $status = "Normal weight";
    } elseif ($bmi < 30) {
        $status = "Overweight";
    } else {
        $status = "Obese";
    }

    $stmt = $conn->prepare("UPDATE bmi_records SET first_name = ?, last_name = ?, age = ?, weight = ?, height = ?, bmi = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssidddsi", $firstName, $lastName, $age, $weight, $height, $bmi, $status, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: records.php");
    exit();
} else {
    die("Invalid request.");
}
?>