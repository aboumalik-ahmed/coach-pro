<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Vérifier CSRF token
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['error'] = "Token CSRF invalide";
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Email invalide";
        header('Location: login.php');
        exit;
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Mot de passe trop court";
        header('Location: login.php');
        exit;
    }
    
    // Chercher l'utilisateur
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Vérifier le mot de passe
        if (password_verify($password, $user['password_hash'])) {
            
            // Vérifier si le compte est actif
            if (!$user['is_active']) {
                $_SESSION['error'] = "Votre compte est désactivé";
                header('Location: login.php');
                exit;
            }
            
            // Mettre à jour la dernière connexion
            $user_id = $user['user_id'];
            $sql_update = "UPDATE users SET derniere_connexion = NOW() WHERE user_id = $user_id";
            mysqli_query($conn, $sql_update);
            
            // Créer la session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Récupérer l'ID du profil (sportif_id ou coach_id)
            if ($user['role'] == 'sportif') {
                $sql_profile = "SELECT sportif_id FROM sportifs WHERE user_id = $user_id";
                $result_profile = mysqli_query($conn, $sql_profile);
                $profile = mysqli_fetch_assoc($result_profile);
                $_SESSION['sportif_id'] = $profile['sportif_id'];
            } else {
                $sql_profile = "SELECT coach_id FROM coachs WHERE user_id = $user_id";
                $result_profile = mysqli_query($conn, $sql_profile);
                $profile = mysqli_fetch_assoc($result_profile);
                $_SESSION['coach_id'] = $profile['coach_id'];
            }
            
            // Rediriger selon le rôle
            if ($user['role'] == 'coach') {
                header('Location: ../coach/dashboard.php');
            } else {
                header('Location: ../sportif/dashboard.php');
            }
            exit;
            
        } else {
            $_SESSION['error'] = "Mot de passe incorrect";
            header('Location: login.php');
            exit;
        }
        
    } else {
        $_SESSION['error'] = "Email non trouvé";
        header('Location: login.php');
        exit;
    }
}

mysqli_close($conn);
?>