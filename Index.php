<!DOCTYPE html>

<?php
include_once('backend_php/test_daten/login_test_tabellen.php');
include_once 'backend_php/tabellen_login.php';

$test_array_logintabelle = new Logintabelle;
$daten = $test_array_logintabelle->getAlleDaten();
?>

<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
</head>
<body>

    <form action="backend_php/login.php" method="post">    
        <label>Name:</label>
            <input type="text" name="name">
        <label>Passwort:</label>
            <input type="text" name="password">
        <button type="submit">Login</button>
    </form>

<h2>Zurückgegebene Daten:</h2>
<?php
    echo "Name: " . ($_GET["name"] ?? '') . "<br>";
    echo "Password: " . ($_GET["pass"] ?? '') . "<br>"; 
?>

    <?php $test_array_logintabelle->zeigeAlleUsers($daten); ?>
    </body>
</html>