<!DOCTYPE html>
<html>
<head>
<title>BMI Calculator</title>

<style>
body{
background-image:url("bmi.jpg");
background-size:cover;
background-position:center;
font-family:Arial;
text-align:center;
color:white;
}

.container{
margin-top:120px;
}

input{
display:block;
margin:10px auto;
padding:12px;
width:250px;
border-radius:8px;
border:none;
}

.row input{
display:inline-block;
width:120px;
}

button{
padding:12px 40px;
border:none;
border-radius:25px;
background:#1e88b8;
color:white;
font-size:16px;
margin-top:15px;
cursor:pointer;
}

a{
display:inline-block;
margin-top:20px;
color:white;
text-decoration:none;
font-size:18px;
}
</style>

</head>

<body>

<div class="container">

<h1>BMI Calculator</h1>

<form action="results.php" method="post">

<input type="text" name="first_name" placeholder="First Name" required>

<input type="text" name="last_name" placeholder="Last Name" required>

<div class="row">
<input type="number" name="age" placeholder="Age" required>
<input type="number" name="weight" placeholder="Weight (kg)" required>
<input type="number" name="height" placeholder="Height (m)" step="0.01" required>
</div>

<button type="submit">Calculate</button>

</form>

<a href="records.php">View All Records</a>

</div>

</body>
</html>