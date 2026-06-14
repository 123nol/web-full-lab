<?php
include "auth.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></h2>

    <ul>
        <li><a href="register_student.php">Register Student</a></li>
        <li><a href="list_students.php">Display All Students / Multi Upload</a></li>
        <li><a href="search_student.php">Search / Update / Delete Student</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>