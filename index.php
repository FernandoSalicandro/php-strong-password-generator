<?php 
session_start();
 if(!empty($_POST['go'])){
        $_SESSION['lunghezza'] = (int)($_POST['lunghezza']);
        $_SESSION['upper'] = isset($_POST['maiuscole']);
        $_SESSION['lower'] = isset($_POST['minuscole']);
        $_SESSION['digits'] = isset($_POST['numeri']);
        $_SESSION['symbol'] = isset($_POST['simboli']);
        header('Location: ./result.php');
        exit;

        
     }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator</title>
</head>

<body>
    <h1>Strong password generator</h1>
    <form action="index.php" method="POST">
        <div>
            <label for="lunghezza">Scegli Lunghezza fra 5 e 20</label>
            <input type="number" min="5" max="20" id="lunghezza" name="lunghezza" required="required">
        </div>
        <div>
            <label for="maiuscole">Maiuscole</label>
            <input type="checkbox" name="maiuscole" id="maiuscole">
        </div>
        <div>
            <label for="minuscole">Minuscole</label>
            <input type="checkbox" name="minuscole" id="minuscole">
        </div>
        <div>
            <label for="numeri">Numeri</label>
            <input type="checkbox" id="numeri" name="numeri">
        </div>

        <div>
            <label for="simboli">Simboli</label>
            <input type="checkbox" id="simboli" name="simboli">
        </div>


        <button type='submit' name='go' value='1'>Genera Password</button>
</form>
    

</body>

</html>