<?php
$errors = [];
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST["fullname"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $portfolio = trim($_POST["portfolio"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $courses = $_POST["course"] ?? [];
    $address = trim($_POST["address"] ?? "");

    if ($fullName == "") {
        $errors[] = "Full name is required.";
    }

    if ($dob == "") {
        $errors[] = "Date of birth is required.";
    }

    if ($email == "") {
        $errors[] = "Email is required.";
    } elseif (!preg_match('/^(?!.*\s)(?!.*@.*@)[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $email)) {
        $errors[] = "Invalid email address.";
    }

    if ($phone == "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^\+251\d{8}$/', $phone)) {
        $errors[] = "Phone number must start with +251 followed by 8 digits.";
    }

    if ($password == "") {
        $errors[] = "Password is required.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{12,}$/', $password)) {
        $errors[] = "Password is not strong enough.";
    }

    if ($portfolio != "" && !preg_match('/^(https?:\/\/)?(www\.)?[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+([\/\w .\-?%&=]*)?$/', $portfolio)) {
        $errors[] = "Invalid portfolio URL.";
    }

    if ($gender == "") {
        $errors[] = "Gender is required.";
    }

    if (count($courses) < 2) {
        $errors[] = "Please select at least two courses.";
    }

    if ($address == "") {
        $errors[] = "Address is required.";
    }

    if (empty($errors)) {
        $output .= "Registration data is valid.<br>";
        $output .= "Full Name: " . htmlspecialchars($fullName) . "<br>";
        $output .= "DOB: " . htmlspecialchars($dob) . "<br>";
        $output .= "Email: " . htmlspecialchars($email) . "<br>";
        $output .= "Phone: " . htmlspecialchars($phone) . "<br>";
        $output .= "Gender: " . htmlspecialchars($gender) . "<br>";
        $output .= "Courses: " . htmlspecialchars(implode(", ", $courses)) . "<br>";
        $output .= "Portfolio: " . htmlspecialchars($portfolio) . "<br>";
        $output .= "Address: " . htmlspecialchars($address) . "<br>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Validate Registration Form</title>
</head>
<body>
    <h2>Student Registration Validation</h2>

    <form method="post">
        Full Name: <input type="text" name="fullname"><br><br>
        Date of Birth: <input type="date" name="dob"><br><br>
        Email: <input type="text" name="email"><br><br>
        Phone: <input type="text" name="phone" placeholder="+25112345678"><br><br>
        Password: <input type="password" name="password"><br><br>
        Portfolio: <input type="text" name="portfolio"><br><br>

        Gender:
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        Courses:
        <input type="checkbox" name="course[]" value="Computer Science"> Computer Science
        <input type="checkbox" name="course[]" value="Information Science"> Information Science
        <input type="checkbox" name="course[]" value="Software Engineering"> Software Engineering
        <br><br>

        Address:
        <textarea name="address"></textarea><br><br>

        <input type="submit" value="Validate">
    </form>

    <?php
    if (!empty($errors)) {
        echo "<h3>Errors:</h3>";
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }

    echo "<br>" . $output;
    ?>
</body>
</html>