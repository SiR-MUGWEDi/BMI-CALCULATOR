<!DOCTYPE html>
<html>
<head>
    <title>BMI Calculator</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            let firstName = document.forms["bmiForm"]["first_name"].value.trim();
            let lastName = document.forms["bmiForm"]["last_name"].value.trim();
            let age = document.forms["bmiForm"]["age"].value;
            let weight = document.forms["bmiForm"]["weight"].value;
            let height = document.forms["bmiForm"]["height"].value;
            let namePattern = /^[A-Za-z\s]+$/;

            if (firstName === "" || lastName === "" || age === "" || weight === "" || height === "") {
                alert("Please fill in all fields.");
                return false;
            }

            if (!namePattern.test(firstName) || !namePattern.test(lastName)) {
                alert("Names must contain letters only.");
                return false;
            }

            if (age < 1 || age > 120) {
                alert("Age must be between 1 and 120.");
                return false;
            }

            if (weight <= 0 || weight > 500) {
                alert("Weight must be between 1 and 500 kg.");
                return false;
            }

            if (height <= 0 || height > 3) {
                alert("Height must be between 0.5 and 3 metres.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h1>BMI Calculator</h1>

    <form name="bmiForm" action="results.php" method="post" onsubmit="return validateForm();">
        <input type="text" name="first_name" placeholder="First Name" required maxlength="50" pattern="[A-Za-z\s]+">
        <input type="text" name="last_name" placeholder="Last Name" required maxlength="50" pattern="[A-Za-z\s]+">

        <div class="row">
            <input type="number" name="age" placeholder="Age" required min="1" max="120">
            <input type="number" name="weight" placeholder="Weight (kg)" required min="1" max="500" step="0.1">
            <input type="number" name="height" placeholder="Height (m)" required min="0.5" max="3" step="0.01">
        </div>

        <button type="submit">Calculate</button>
    </form>

    <br>
    <a href="records.php">View All Records</a>
</div>

</body>
</html>