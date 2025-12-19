<?php
/**
 * Connexion à la base de données MySQLi
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'ahmed');
define('DB_PASS', 'password');
define('DB_NAME', 'coachpro');

// Créer la connexion
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Vérifier la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Définir l'encodage
mysqli_set_charset($conn, "utf8mb4");
?>