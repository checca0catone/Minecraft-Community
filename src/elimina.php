<?php
session_start();  // controlla se è presente un cookie di sessione, se c'è riapre quella sessione, altrimenti ne crea una nuova
//richiedo una volta il file db.php che si trova su questa directory (__DIR__) cosi lo eseguo e creo l'oggetto di connessione $pdo 
//poi lo includo in questo file per poter usare la connessione al database
//require_once serve perche se il comando non va a buon fine PHP gestisce l'errore come specificato nel file db.php
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['utente'])) { // cotrollo esistenza della variabile di utente per capire se l'utente è loggato
    header('Location: login.php'); // reindirizzo al login
    exit;
}

$utenteCorrente = $_SESSION['utente'];
$idRaw = $_GET['id'] ?? ''; // legge il parametro ID arrivato nell'URL, se non esiste assegna una strina vuota tramite operatore ?? e ''
$id = filter_var($idRaw, FILTER_VALIDATE_INT); // controlla se il valore di idRaw è un intero valido

if ($id === false || $id <= 0) { // controlla se id non valido ( = false) oppure <= 0 (partono da 1 in su)
    header('Location: index.php'); // riporta l'utente alla pagina index.php
    exit; //chiude l'esecuzione del codice php
}

$sqlSelect = "SELECT Autore FROM RICETTE WHERE Id = " . $id;
$stmtSelect = $pdo->query($sqlSelect); // esegue la query e salva l'oggetto PDOStatement di ritorno nella variabile $stmtSelect
$ricetta = $stmtSelect->fetch(); // prendo la prima riga del risultato della query e la trasformo da PDOStatement a stringa

if ($ricetta === false) { // se la query non ritorna righe, fetch() ritorna false, quindi controllo se esistono ricette con quel ID
    header('Location: index.php');
    exit;
}

if ($ricetta['Autore'] !== $utenteCorrente) {
    die('Non hai i permessi per eliminare questa ricetta.');
}

$sql = "DELETE FROM RICETTE WHERE Id = " . $id . " AND Autore = '$utenteCorrente'"; // query sql per eliminare la ricetta
$stmt = $pdo->query($sql); // invia la query al DB tramite oggetto pdo e la fa eseguire, ritorno di tipo PDOStatement

if ($stmt->rowCount() > 0) { // conta righe eliminate, se > 0 allora la ricetta è stata eliminata
    $messaggio = 'Ricetta eliminata con successo.';
} else {
    $messaggio = 'Nessuna ricetta trovata con questo ID.';
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Community di Minecraft - Elimina Ricetta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Elimina Ricetta</h1>
    <p><?= htmlspecialchars($messaggio) ?></p>
    <p><a href="index.php">Torna all'elenco ricette</a></p>
</body>
</html>