<?php
session_start();
$page_title = "Inscription";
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
                        <li class="nav-item"><a href="login.php">Connexion</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="form-container">
                <h1 style="text-align: center; margin-bottom: 2rem;">Créer un compte</h1>
                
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
                
                <form id="registerForm" action="process_register.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); ?>">
                    
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" placeholder="0612345678" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="age">Âge *</label>
                        <input type="number" id="age" name="age" min="10" max="99" required>
                        <span class="form-error"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" id="adresse" name="adresse">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mot de passe *</label>
                        <input type="password" id="password" name="password" required>
                        <span class="form-error"></span>
                        <small style="color: #6b7280;">Min 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre, 1 caractère spécial</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Je suis *</label>
                        <select id="role" name="role" required>
                            <option value="">-- Choisir --</option>
                            <option value="sportif">Sportif</option>
                            <option value="coach">Coach</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">S'inscrire</button>
                </form>
                
                <p style="text-align: center; margin-top: 1.5rem;">
                    Déjà inscrit ? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Se connecter</a>
                </p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>