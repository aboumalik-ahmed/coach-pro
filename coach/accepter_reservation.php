<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'coach') {
    header('Location: ../auth/login.php');
    exit;
}

$reservation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$coach_id = $_SESSION['coach_id'];

if ($reservation_id == 0) {
    $_SESSION['error'] = "Réservation invalide";
    header('Location: reservations.php');
    exit;
}

// Vérifier que la réservation appartient au coach
$sql_check = "
    SELECT * FROM reservations 
    WHERE reservation_id = $reservation_id 
    AND coach_id = $coach_id
    AND statut = 'en_attente'
";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) == 0) {
    $_SESSION['error'] = "Réservation introuvable ou déjà traitée";
    header('Location: reservations.php');
    exit;
}

// Accepter la réservation
$sql_update = "UPDATE reservations SET statut = 'acceptée' WHERE reservation_id = $reservation_id";

if (mysqli_query($conn, $sql_update)) {
    $_SESSION['success'] = "Réservation acceptée avec succès";
} else {
    $_SESSION['error'] = "Erreur lors de l'acceptation : " . mysqli_error($conn);
}

header('Location: reservations.php');
exit;
?>