<?php
include "auth.php";
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["bulk_data"])) {
    $lines = explode("\n", trim($_POST["bulk_data"]));

    $stmt = $conn->prepare("INSERT INTO student (id, full_name, gender, dob, age, department, address, other_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($lines as $line) {
        $parts = array_map("trim", explode(",", $line));
        if (count($parts) == 8) {
            $id = $parts[0];
            $full_name = $parts[1];
            $gender = $parts[2];
            $dob = $parts[3];
            $age = $parts[4];
            $department = $parts[5];
            $address = $parts[6];
            $other_info = $parts[7];

            $stmt->bind_param("isssisss", $id, $full_name, $gender, $dob, $age, $department, $address, $other_info);
            $stmt->execute();
        }
    }

    $stmt->close();
    $message = "Bulk upload completed.";
}

$result = $conn->query("SELECT * FROM student ORDER BY id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Students</title>
</head>
<body>
    <h2>All Students</h2>

    <h3>Bulk Upload</h3>
    <p>Format: id,full_name,gender,dob,age,department,address,other_info</p>
    <form method="post">
        <textarea name="bulk_data" rows="8" cols="100"></textarea><br><br>
        <input type="submit" value="Upload Multiple Students">
    </form>

    <p><?php echo $message; ?></p>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Age</th>
            <th>Department</th>
            <th>Address</th>
            <th>Other Info</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["id"]); ?></td>
            <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["gender"]); ?></td>
            <td><?php echo htmlspecialchars($row["dob"]); ?></td>
            <td><?php echo htmlspecialchars($row["age"]); ?></td>
            <td><?php echo htmlspecialchars($row["department"]); ?></td>
            <td><?php echo htmlspecialchars($row["address"]); ?></td>
            <td><?php echo htmlspecialchars($row["other_info"]); ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">Back</a>
</body>
</html>