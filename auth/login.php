<?php
session_start();

// Rediriger si déjà connecté
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'coach') {
        header('Location: ../coach/dashboard.php');
    } else {
        header('Location: ../sportif/dashboard.php');
    }
    exit;
}

$page_title = "Connexion";
$css_path = "../assets/css/style.css";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - CoachPro</title>
    <link rel="stylesheet" href="<?php echo $css_path; ?>">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="../index.php" class="logo">CoachPro</a>
                    <ul class="nav-links">
                        <li class="nav-item"><a href="../index.php">Accueil</a></li>
                        <li class="nav-item"><a href="register.php">Inscription</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="form-container">
                <h1 style="text-align: center; margin-bottom: 2rem;">Se connecter</h1>
                
                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                    unset($_SESSION['success']);
                }
                ?>
                
                <form id="loginForm" action="process_login.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); ?>">
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Se connecter</button>
                </form>
                
                <p style="text-align: center; margin-top: 1.5rem;">
                    Pas encore de compte ? <a href="register.php" style="color: var(--primary-color); font-weight: 600;">S'inscrire</a>
                </p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>