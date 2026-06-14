<?php
$message = "";

if (isset($_POST["create_cookie"])) {
    setcookie("username", "Yeabkalu", time() + 3600, "/");
    $message = "Cookie created successfully.";
}

if (isset($_POST["delete_cookie"])) {
    setcookie("username", "", time() - 3600, "/");
    $message = "Cookie deleted successfully.";
}

session_start();

if (isset($_POST["create_session"])) {
    $_SESSION["user"] = "Yeabkalu";
    $message = "Session created successfully.";
}

if (isset($_POST["delete_session"])) {
    session_unset();
    session_destroy();
    $message = "Session deleted successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookies and Sessions</title>
</head>
<body>
    <h2>Cookies and Sessions</h2>

    <form method="post">
        <button type="submit" name="create_cookie">Create Cookie</button>
        <button type="submit" name="delete_cookie">Delete Cookie</button>
        <button type="submit" name="create_session">Create Session</button>
        <button type="submit" name="delete_session">Delete Session</button>
    </form>

    <h3>Output</h3>
    <p><?php echo $message; ?></p>

    <h3>Current Cookie</h3>
    <p>
        <?php
        if (isset($_COOKIE["username"])) {
            echo "Cookie username: " . htmlspecialchars($_COOKIE["username"]);
        } else {
            echo "No cookie found.";
        }
        ?>
    </p>

    <h3>Current Session</h3>
    <p>
        <?php
        if (isset($_SESSION["user"])) {
            echo "Session user: " . htmlspecialchars($_SESSION["user"]);
        } else {
            echo "No session found.";
        }
        ?>
    </p>
</body>
</html>