<!DOCTYPE html>
<html>
<head>
<title>Results</title>

<style>
body{
background-image:url("bmi.jpg");
background-size:cover;
background-position:center;
font-family:Arial;
text-align:center;
color:white;
}

.box{
width:350px;
margin:120px auto;
background:rgba(255,255,255,0.25);
padding:30px;
border-radius:12px;
}

button{
margin-top:20px;
padding:12px 40px;
border:none;
border-radius:25px;
background:red;
color:white;
font-size:16px;
cursor:pointer;
}

a{
display:inline-block;
margin-top:15px;
color:white;
text-decoration:none;
font-size:18px;
}
</style>

</head>

<body>

<h1>Results</h1>

<?php
include "db.php";

$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$age = $_POST['age'];
$weight = $_POST['weight'];
$height = $_POST['height'];

$bmi = $weight / ($height * $height);

if ($bmi < 18.5){
$status = "Underweight";
}
elseif ($bmi < 25){
$status = "Normal weight";
}
elseif ($bmi < 30){
$status = "Overweight";
}
else{
$status = "Obese";
}

$roundedBMI = round($bmi,2);

$sql = "INSERT INTO bmi_records (first_name, last_name, age, weight, height, bmi, status)
VALUES ('$firstName', '$lastName', '$age', '$weight', '$height', '$roundedBMI', '$status')";

$conn->query($sql);
?>

<div class="box">

<p>First Name: <?php echo $firstName; ?></p>
<p>Last Name: <?php echo $lastName; ?></p>
<p>Age: <?php echo $age; ?></p>
<p>Weight: <?php echo $weight; ?> kg</p>
<p>Height: <?php echo $height; ?> m</p>
<p>BMI: <?php echo $roundedBMI; ?></p>
<p>Status: <?php echo $status; ?></p>

<a href="records.php">View All Records</a>

<form action="index.php">
<button type="submit">Back</button>
</form>

</div>

</body>
</html>