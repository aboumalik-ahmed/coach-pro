<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

// Vérifier CSRF
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['error'] = "Token CSRF invalide";
    header('Location: coaches.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $sportif_id = (int)$_POST['sportif_id'];
    $coach_id = (int)$_POST['coach_id'];
    $discipline_id = (int)$_POST['discipline_id'];
    $date_seance = clean_input($_POST['date_seance']);
    $heure_seance = clean_input($_POST['heure_seance']);
    $duree_minutes = (int)$_POST['duree_minutes'];
    $lieu = clean_input($_POST['lieu']);
    $notes_sportif = clean_input($_POST['notes_sportif']);
    
    // Validation
    $errors = [];
    
    if ($sportif_id != $_SESSION['sportif_id']) {
        $errors[] = "Erreur d'authentification";
    }
    
    if ($coach_id <= 0 || $discipline_id <= 0) {
        $errors[] = "Données invalides";
    }
    
    $date_complete = $date_seance . ' ' . $heure_seance . ':00';
    $timestamp = strtotime($date_complete);
    
    if ($timestamp < time()) {
        $errors[] = "La date de séance doit être dans le futur";
    }
    
    if (!in_array($duree_minutes, [60, 90, 120])) {
        $errors[] = "Durée invalide";
    }
    
    if (strlen($lieu) < 5) {
        $errors[] = "Lieu invalide";
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode(', ', $errors);
        header('Location: reserver.php?coach_id=' . $coach_id);
        exit;
    }
    
    // Calculer le prix
    $sql_tarif = "SELECT tarif_horaire FROM coachs WHERE coach_id = $coach_id";
    $result_tarif = mysqli_query($conn, $sql_tarif);
    $tarif = mysqli_fetch_assoc($result_tarif)['tarif_horaire'];
    $prix = ($tarif * $duree_minutes) / 60;
    
    // Insérer la réservation
    $sql = "INSERT INTO reservations 
            (sportif_id, coach_id, discipline_id, date_seance, duree_minutes, lieu, prix, notes_sportif, statut) 
            VALUES 
            ($sportif_id, $coach_id, $discipline_id, '$date_complete', $duree_minutes, '$lieu', $prix, '$notes_sportif', 'en_attente')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Demande de réservation envoyée avec succès ! Le coach va la traiter prochainement.";
        header('Location: mes_reservations.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de la réservation : " . mysqli_error($conn);
        header('Location: reserver.php?coach_id=' . $coach_id);
        exit;
    }
}

mysqli_close($conn);
?>