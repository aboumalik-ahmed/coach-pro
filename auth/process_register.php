<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Vérifier CSRF token
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['error'] = "Token CSRF invalide";
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Récupérer et nettoyer les données
    $nom = clean_input($_POST['nom']);
    $prenom = clean_input($_POST['prenom']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $age = (int)$_POST['age'];
    $adresse = clean_input($_POST['adresse']);
    $password = $_POST['password'];
    $role = clean_input($_POST['role']);
    
    // Validation côté serveur
    $errors = [];
    
    if (strlen($nom) < 2 || !preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $nom)) {
        $errors[] = "Nom invalide";
    }
    
    if (strlen($prenom) < 2 || !preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $prenom)) {
        $errors[] = "Prénom invalide";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email invalide";
    }
    
    if (!preg_match("/^0[5-7][0-9]{8}$/", $phone)) {
        $errors[] = "Téléphone invalide";
    }
    
    if ($age < 10 || $age > 99) {
        $errors[] = "Âge invalide";
    }
    
    if (strlen($password) < 8 || !preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])/", $password)) {
        $errors[] = "Mot de passe faible";
    }
    
    if (!in_array($role, ['sportif', 'coach'])) {
        $errors[] = "Rôle invalide";
    }
    
    if (!empty($errors)) {
        $_SESSION['error'] = implode(', ', $errors);
        header('Location: register.php');
        exit;
    }
    
    // Vérifier si l'email existe déjà
    $sql_check = "SELECT email FROM users WHERE email = '$email'";
    $result_check = mysqli_query($conn, $sql_check);
    
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['error'] = "Cet email est déjà utilisé";
        header('Location: register.php');
        exit;
    }
    
    // Hacher le mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Commencer une transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insérer dans users
        $sql_user = "INSERT INTO users (nom, prenom, email, phone, age, adresse, password_hash, role) 
                     VALUES ('$nom', '$prenom', '$email', '$phone', $age, '$adresse', '$password_hash', '$role')";
        
        if (!mysqli_query($conn, $sql_user)) {
            throw new Exception("Erreur lors de l'insertion de l'utilisateur");
        }
        
        $user_id = mysqli_insert_id($conn);
        
        // Insérer dans sportifs ou coachs
        if ($role == 'sportif') {
            $sql_profile = "INSERT INTO sportifs (user_id) VALUES ($user_id)";
        } else {
            $sql_profile = "INSERT INTO coachs (user_id) VALUES ($user_id)";
        }
        
        if (!mysqli_query($conn, $sql_profile)) {
            throw new Exception("Erreur lors de la création du profil");
        }
        
        // Valider la transaction
        mysqli_commit($conn);
        
        $_SESSION['success'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        header('Location: login.php');
        exit;
        
    } catch (Exception $e) {
        // Annuler la transaction
        mysqli_rollback($conn);
        $_SESSION['error'] = "Erreur lors de l'inscription : " . $e->getMessage();
        header('Location: register.php');
        exit;
    }
}

mysqli_close($conn);
?>