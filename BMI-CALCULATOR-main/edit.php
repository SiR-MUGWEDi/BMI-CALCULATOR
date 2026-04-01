<?php
include "db.php";

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid record ID.");
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM bmi_records WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Record not found.");
}

$row = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateEditForm() {
            let firstName = document.forms["editForm"]["first_name"].value.trim();
            let lastName = document.forms["editForm"]["last_name"].value.trim();
            let age = document.forms["editForm"]["age"].value;
            let weight = document.forms["editForm"]["weight"].value;
            let height = document.forms["editForm"]["height"].value;
            let namePattern = /^[A-Za-z\s]+$/;

            if (!namePattern.test(firstName) || !namePattern.test(lastName)) {
                alert("Names must contain letters only.");
                return false;
            }

            if (age < 1 || age > 120) {
                alert("Invalid age.");
                return false;
            }

            if (weight <= 0 || weight > 500) {
                alert("Invalid weight.");
                return false;
            }

            if (height < 0.5 || height > 3) {
                alert("Invalid height.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>

<div class="box">
    <h1>Edit BMI Record</h1>

    <form name="editForm" action="update.php" method="post" onsubmit="return validateEditForm();">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($row['first_name']); ?>" required>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($row['last_name']); ?>" required>
        <input type="number" name="age" value="<?php echo htmlspecialchars($row['age']); ?>" required min="1" max="120">
        <input type="number" name="weight" value="<?php echo htmlspecialchars($row['weight']); ?>" required step="0.1" min="1" max="500">
        <input type="number" name="height" value="<?php echo htmlspecialchars($row['height']); ?>" required step="0.01" min="0.5" max="3">
        <button type="submit">Update</button>
    </form>

    <br>
    <a href="records.php">Back to Records</a>
</div>

</body>
</html>