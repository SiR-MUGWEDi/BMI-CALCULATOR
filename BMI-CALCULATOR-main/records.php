<?php
include "db.php";
$result = $conn->query("SELECT * FROM bmi_records ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All BMI Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>All BMI Records</h1>

<table>
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Age</th>
        <th>Weight</th>
        <th>Height</th>
        <th>BMI</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['first_name']); ?></td>
        <td><?php echo htmlspecialchars($row['last_name']); ?></td>
        <td><?php echo htmlspecialchars($row['age']); ?></td>
        <td><?php echo htmlspecialchars($row['weight']); ?></td>
        <td><?php echo htmlspecialchars($row['height']); ?></td>
        <td><?php echo htmlspecialchars($row['bmi']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td>
            <a href="edit.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
            <a href="delete.php?id=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<a href="index.php">Back to Calculator</a>

</body>
</html>