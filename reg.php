<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "webtechtask2";
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_errno) {
        echo "Error number: " . $conn->connect_errno . "<br>";
        echo "Error: " . $conn->connect_error;
        exit;
    }
    echo "You are connected.";
    if (isset($_POST['login']) && isset($_POST['pas'])) {
        $login = $_POST['login'];
        $pas = $_POST['pas'];
        if ($login === '' || $pas === '') {
            echo "Enter login & password.";
            exit;
        }
        $sql = "INSERT INTO users (login, password) VALUES ('$login', '$pas')";
        if (!$conn->query($sql)) {
            echo "Couldn't create an account.";
            exit;
        }
        echo "<p>Account succesfully created.</p>";
    } elseif (isset($_SESSION['login'])) {
        echo "<p>You logged as a " . htmlspecialchars($_SESSION['login']) . ".</p>";
    } else {
        echo "Auth or create an account.";
        exit;
    }

    echo "<h2>Current users:</h2>";
    $result = $conn->query("SELECT login FROM users");
    while ($row = $result->fetch_row()) {
        echo htmlspecialchars($row[0]) . "<br>";
    }
    ?>
</body>
</html>
