<?php
session_start();
if(!isset($_SESSION['lunghezza'])){
    header('Location: ./index.php');
    exit;
}
$lunghezzaScelta = $_SESSION['lunghezza'];
$upper = $_SESSION['upper'] ?? false;
$lower = $_SESSION['lower'] ?? false;
$digits = $_SESSION['digits'] ?? false;
$symbols = $_SESSION['symbol'] ?? false;
include './functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ecco la tua password :</h1>
    <p><?= htmlspecialchars(generaPassword($lunghezzaScelta, $upper, $lower, $digits, $symbols), ENT_QUOTES, 'UTF-8') ?></p>
     

</body>
</html>