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

</style>

</head>

<body>

<h1>Results</h1>

<?php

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

?>

<div class="box">

<p>First Name: <?php echo $firstName; ?></p>

<p>Last Name: <?php echo $lastName; ?></p>

<p>Age: <?php echo $age; ?></p>

<p>BMI: <?php echo round($bmi,2); ?></p>

<p>Status: <?php echo $status; ?></p>

</div>

<form action="index.php">
<button type="submit">Back</button>
</form>

</body>
</html>