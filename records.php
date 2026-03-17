<!DOCTYPE html>
<html>
<head>
<title>All BMI Records</title>

<style>
body{
font-family:Arial;
text-align:center;
background:#f2f2f2;
}

table{
margin:30px auto;
border-collapse:collapse;
width:90%;
background:white;
}

th, td{
border:1px solid #ccc;
padding:12px;
}

th{
background:#1e88b8;
color:white;
}

a{
display:inline-block;
margin-top:20px;
text-decoration:none;
font-size:18px;
color:#1e88b8;
}
</style>

</head>

<body>

<h1>All BMI Records</h1>

<?php
include "db.php";

$sql = "SELECT * FROM bmi_records ORDER BY id DESC";
$result = $conn->query($sql);
?>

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
</tr>

<?php
while($row = $result->fetch_assoc()){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['first_name']; ?></td>
<td><?php echo $row['last_name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['weight']; ?></td>
<td><?php echo $row['height']; ?></td>
<td><?php echo $row['bmi']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php
}
?>

</table>

<a href="index.php">Back to Calculator</a>

</body>
</html>