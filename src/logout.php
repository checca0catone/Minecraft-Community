<?php
session_start(); // controlla se è presente un cookie di sessione, se c'è riapre quella sessione, altrimenti ne crea una nuova

$_SESSION = []; // riassegna all'array di sessione contentente dati utente un array vuoto cosi da eliminare i dati della sessione

$params = session_get_cookie_params(); // restituisce un array con i parametri del cookie di sessione 
setcookie( 
    session_name(), // identifico il cookie di sessione tramite il nome e poi sotto percorso e dominio della sessione
    '', // imposto il valore del cookie a stringa vuota cosi lo svuoto
    time() - 42000, // imposto il tempo di scadenza del cookie a un tempo passato cosi da farlo scadere
    $params['path'],
    $params['domain']
);

session_destroy(); // elimino la sessione

header('Location: index.php'); //reindirizzamento
exit; //termino esecuzione