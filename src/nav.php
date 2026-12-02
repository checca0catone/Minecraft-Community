<?php
// session_statut() riporta lo stato della sessione e se è = a PHP_SESSION_NONE (sessioni abilitate ma non presenti) allora ne avvia una
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
    <a href="index.php">Elenco Ricette</a> <!-- SEMPRE visibile -->
    <?php if (isset($_SESSION['utente'])): ?>  <!-- cotrollo esistenza della variabile di sessione utente per capire se l'utente è loggato -->
        <a href="aggiungi.php">Aggiungi Ricetta</a>
        <div class="nav-right">
            <span class="nav-utente">Utente: <?= htmlspecialchars($_SESSION['utente']) ?></span>
            <a href="logout.php">Logout</a>
        </div>
    <?php else: ?>
        <div class="nav-right">
            <a href="registrazione.php">Registrati</a>
            <a href="login.php">Login</a>
        </div>
    <?php endif; ?>
</nav>