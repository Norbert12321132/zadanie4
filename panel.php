<?php
session_start();


if (!isset($_SESSION["uzytkownik"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel</title>
</head>
<body>
    <h2>Witaj, <?php echo htmlspecialchars($_SESSION["uzytkownik"]); ?>!</h2>
    <p>Jesteś zalogowany.</p>
    <p><a href="logout.php">Wyloguj się</a></p>
</body>
</html>