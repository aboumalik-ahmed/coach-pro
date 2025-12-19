<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$reservation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sportif_id = $_SESSION['sportif_id'];

if ($reservation_id == 0) {
    $_SESSION['error'] = "Réservation invalide";
    header('Location: mes_reservations.php');
    exit;
}

// Vérifier que la réservation appartient au sportif
$sql_check = "
    SELECT * FROM reservations 
    WHERE reservation_id = $reservation_id 
    AND sportif_id = $sportif_id
    AND statut IN ('en_attente', 'acceptée')
";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) == 0) {
    $_SESSION['error'] = "Réservation introuvable ou ne peut pas être annulée";
    header('Location: mes_reservations.php');
    exit;
}

// Annuler la réservation
$sql_update = "UPDATE reservations SET statut = 'annulée' WHERE reservation_id = $reservation_id";

if (mysqli_query($conn, $sql_update)) {
    $_SESSION['success'] = "Réservation annulée avec succès";
} else {
    $_SESSION['error'] = "Erreur lors de l'annulation : " . mysqli_error($conn);
}

header('Location: mes_reservations.php');
exit;
?>