<?php
include "db.php";

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = clean_input($_POST['first_name']);
    $lastName = clean_input($_POST['last_name']);
    $age = clean_input($_POST['age']);
    $weight = clean_input($_POST['weight']);
    $height = clean_input($_POST['height']);

    if (empty($firstName) || empty($lastName) || empty($age) || empty($weight) || empty($height)) {
        die("All fields are required.");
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

    $stmt = $conn->prepare("INSERT INTO bmi_records (first_name, last_name, age, weight, height, bmi, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiddds", $firstName, $lastName, $age, $weight, $height, $bmi, $status);
    $stmt->execute();
    $stmt->close();
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Results</h1>

<div class="box">
    <p>First Name: <?php echo htmlspecialchars($firstName); ?></p>
    <p>Last Name: <?php echo htmlspecialchars($lastName); ?></p>
    <p>Age: <?php echo htmlspecialchars($age); ?></p>
    <p>Weight: <?php echo htmlspecialchars($weight); ?> kg</p>
    <p>Height: <?php echo htmlspecialchars($height); ?> m</p>
    <p>BMI: <?php echo htmlspecialchars($bmi); ?></p>
    <p>Status: <?php echo htmlspecialchars($status); ?></p>

    <a href="records.php">View All Records</a>
    <br><br>
    <form action="index.php">
        <button type="submit">Back</button>
    </form>
</div>

</body>
</html>