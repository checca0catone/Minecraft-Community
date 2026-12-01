<?php
session_start(); // controlla se è presente un cookie di sessione, se c'è riapre quella sessione, altrimenti ne crea una nuova
//richiedo una volta il file db.php che si trova su questa directory (__DIR__) cosi lo eseguo e creo l'oggetto di connessione $pdo 
//poi lo includo in questo file per poter usare la connessione al database
//require_once serve perche se il comando non va a buon fine PHP gestisce l'errore come specificato nel file db.php
require_once __DIR__ . '/db.php';

if (isset($_SESSION['utente'])) { // cotrollo esistenza della variabile di utente per capire se l'utente è loggato
    header('Location: index.php'); // reindirizzo al login
    exit;
}

$messaggio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // questo metodo riporta il tipo di richiesta HTTP fatta dal browser
                                            // in questo caso controlla se è POST ovvero se l'utente ha inviato il form per registrarsi
    $nome = trim($_POST['Nome_Utente'] ?? ''); // legge il valore del campo Nome_Utente, con ?? '' se non esiste, e con trim() rimuove spazi iniziali e finali
    $password = trim($_POST['Password'] ?? '');

    if ($nome === '' || $password === '') {
        $messaggio = 'Compila nome utente e password.';
    } else {
        $sql = "SELECT nome_utente FROM UTENTE WHERE nome_utente = '$nome'"; // query SQL per controllare se esiste già un utente con lo stesso nome
        $stmt = $pdo->query($sql); 
        $utente = $stmt->fetch();

        if ($utente !== false) {
            $messaggio = 'Questo nome utente è già in uso.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO UTENTE (nome_utente, password_hash) VALUES ('$nome', '$hash')";
            $pdo->query($sql);

            $messaggio = 'Registrazione completata con successo. Reindirizzamento in corso...';
            header('Refresh: 2; url=index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Community di Minecraft - Registrazione</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once __DIR__ . '/nav.php'; ?>
    <h1>Effettua la Registrazione</h1>

    <?php if ($messaggio !== '' && $messaggio !== 'Utente registrato con successo' && $messaggio !== 'Registrazione completata con successo. Reindirizzamento in corso...'): ?>
        <p style="color: red;"><?= $messaggio ?></p>
    <?php elseif ($messaggio !== ''): ?>
        <p style="color: green;"><?= $messaggio ?></p>
    <?php endif; ?>

    <form action="registrazione.php" method="post">
        <p>
            <label for="nome_utente">Nome Utente:</label><br>
            <input type="text" id="nome_utente" name="Nome_Utente" required>
        </p>
        <p>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="Password" required>
        </p>
        <p>
            <input type="submit" value="Registrati">
        </p>
    </form>
</body>
</html>