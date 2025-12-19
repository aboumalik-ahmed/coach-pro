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

// Vérifier que la réservation appartient au coach et est acceptée
$sql_check = "
    SELECT * FROM reservations 
    WHERE reservation_id = $reservation_id 
    AND coach_id = $coach_id
    AND statut = 'acceptée'
    AND date_seance < NOW()
";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) == 0) {
    $_SESSION['error'] = "Réservation introuvable ou ne peut pas être marquée comme terminée";
    header('Location: reservations.php');
    exit;
}

// Marquer comme terminée
$sql_update = "UPDATE reservations SET statut = 'terminée' WHERE reservation_id = $reservation_id";

if (mysqli_query($conn, $sql_update)) {
    $_SESSION['success'] = "Séance marquée comme terminée";
} else {
    $_SESSION['error'] = "Erreur : " . mysqli_error($conn);
}

header('Location: reservations.php');
exit;
?>