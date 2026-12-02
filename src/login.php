<?php
session_start(); // controlla se è presente un cookie di sessione, se c'è riapre quella sessione, altrimenti ne crea una nuova
//richiedo una volta il file db.php che si trova su questa directory (__DIR__) cosi lo eseguo e creo l'oggetto di connessione $pdo 
//poi lo includo in questo file per poter usare la connessione al database
//require_once serve perche se il comando non va a buon fine PHP gestisce l'errore come specificato nel file db.php
require_once __DIR__ . '/db.php';

if (isset($_SESSION['utente'])) { // cotrollo esistenza della variabile di utente per capire se l'utente è loggato
    header('Location: index.php'); // reindirizzo
    exit;
}

$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // questo metodo riporta il tipo di richiesta HTTP fatta dal browser
                                            // in questo caso controlla se è POST ovvero se l'utente ha inviato il form per registrarsi
    $nome = trim($_POST['Nome_Utente'] ?? ''); // legge il valore del campo Nome_Utente, con ?? '' se non esiste, e con trim() rimuove spazi iniziali e finali
    $password = $_POST['Password'] ?? '';

    if ($nome === '' || $password === '') {
        $messaggio = 'Compila nome utente e password.';
    } else {
        $sql = "SELECT nome_utente, password_hash FROM UTENTE WHERE nome_utente = '$nome'"; // query SQL per ottenere nome utente e hash della password 
        $stmt = $pdo->query($sql); // esegue la query e ritorna oggetto PDOStatement
        $utente = $stmt->fetch(); // prende la prima riga del risultato della query
        if ($utente && password_verify($password, $utente['password_hash'])) { // confronta la password in chiaro inserita nel form e l'hash della password salvata nel DB
            $_SESSION['utente'] = $utente['nome_utente']; // salvo il nome utente nella sessione PHP per specificare in tutte le pagine qual è l'utente loggato
            header('Location: index.php'); // reinderizzo
            exit;
        } else {
            $messaggio = 'Nome utente o password non validi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>Community di Minecraft - Login</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <?php require_once __DIR__ . '/nav.php'; ?>
        <h1>Effettua il Login</h1>

        <?php if ($messaggio !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($messaggio) ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <p>
                <label for="nome_utente">Nome Utente:</label><br>
                <input type="text" id="nome_utente" name="Nome_Utente" required>
            </p>
            <p>
                <label for="password">Password:</label><br>
                <input type="password" id="password" name="Password" required>
            </p>
            <p>
                <input type="submit" value="Login">
            </p>
        </form>
    </body>
</html>