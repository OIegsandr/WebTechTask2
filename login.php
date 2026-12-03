<?php
session_start();

$message = "";

if (isset($_POST['login']) && isset($_POST['pas'])) {
    $login = $_POST['login'];
    $pas = $_POST['pas'];

    if ($login === '' || $pas === '') {
        $message = "Enter login & password.";
    } else {
        $conn = new mysqli("localhost", "root", "", "webtechtask2");

        if ($conn->connect_errno) {
            echo "Error: " . $conn->connect_error;
            exit;
        }

        $sql = "SELECT login FROM users WHERE login='$login' AND password='$pas'";
        $result = $conn->query($sql);
        $row = $result->fetch_row();

        if ($row) {
            $_SESSION['is_auth'] = true;
            $_SESSION['login'] = $row[0];
            if ($row) {
                $_SESSION['is_auth'] = true;
                $_SESSION['login'] = $row[0];
                header("Location: reg.php");
                exit;
            } else {
                $message = "Invalid login or password.";
            }
        } else {
            $message = "Invalid login or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth</title>
    <link rel="stylesheet" href="styleClass.css">
    <link rel="stylesheet" href="reset.css">
    <script src="script.js"></script>
</head>
<body>
    <?php require('headerTemplate.html'); ?>

    <div class="centreFlex">
        <form method="post" action="login.php" class="wholeBorderStyle textColorWhite centreFlex">
            <div class="flexSetCentre">
                <h2>Log in you account</h2><br>
                <label for="loginName">Login</label>
                <input id="loginName" type="text" name="login" class="inputFieldStyle">
                <label for="loginPassword">Password</label>
                <input id="loginPassword" type="password" name="pas" class="inputFieldStyle"><br>

                <input type="submit" value="Auth" style="height: 30px; width: 140px;" class="inputFieldStyle">

                <?php if ($message !== '') { ?>
                    <p><?php echo $message; ?></p>
                <?php } ?>
            </div>
        </form>
    </div>

    <?php require('footerTemplate.html'); ?>
</body>
</html>