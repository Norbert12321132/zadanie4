<?php
session_start();

$komunikatobledzie = "";


if (isset($_POST["zaloguj"])) {
    $login = $_POST["login"];
    $haslo = $_POST["haslo"];

  // sprawdza nasze dane potrzebne do logowania
    if ($login == "admin" && $haslo == "1234") {
        $_SESSION["uzytkownik"] = $login;

       
        if (isset($_POST["zapamietaj"])) {
            setcookie("login", $login, time() + 7 * 24 * 60 * 60);
        }

        header("Location: panel.php");
        exit;
    } else {
        $komunikatobledzie = "Błędny login lub hasło!";
    }
}


$zapamietanyLoginCook = "";
if (isset($_COOKIE["login"])) {
    $zapamietanyLoginCook = $_COOKIE["login"];
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
</head>
<body>
    <h2>Logowanie</h2>

    <?php
    if ($komunikatobledzie != "") {
        echo "<p style='color: red;'>" . $komunikatobledzie . "</p>";
    }
    ?>

    <form method="post" action="login.php">
        <table>
            <tr>
                <td>Login:</td>
                <td><input type="text" name="login" value="<?php echo htmlspecialchars($zapamietanyLoginCook); ?>"></td>
            </tr>
            <tr>
                <td>Hasło:</td>
                <td><input type="password" name="haslo"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="checkbox" name="zapamietaj"> Zapamiętaj mnie</td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="zaloguj" value="Zaloguj"></td>
            </tr>
        </table>
    </form>
</body>
</html>
