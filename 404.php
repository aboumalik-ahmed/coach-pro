<?php
session_start();
$page_title = "Page non trouvée";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - CoachPro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .error-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
            text-align: center;
            padding: 2rem;
        }
        
        .error-code {
            font-size: 10rem;
            font-weight: bold;
            color: var(--primary-color);
            line-height: 1;
            margin-bottom: 1rem;
        }
        
        .error-title {
            font-size: 2rem;
            color: var(--dark-color);
            margin-bottom: 1rem;
        }
        
        .error-message {
            font-size: 1.2rem;
            color: var(--text-color);
            margin-bottom: 2rem;
            max-width: 600px;
        }
        
        .error-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .error-illustration {
            width: 300px;
            height: 300px;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="index.php" class="logo">
                        <span class="logo-text">CoachPro</span>
                    </a>
                    <ul class="nav-links">
                        <li class="nav-item"><a href="index.php">Accueil</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item"><a href="auth/logout.php" class="btn-logout">Déconnexion</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a href="auth/login.php">Connexion</a></li>
                            <li class="nav-item"><a href="auth/register.php" class="btn btn-primary">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="error-container">
                <div class="error-code">404</div>
                
                <h1 class="error-title">Oups ! Page non trouvée</h1>
                
                <p class="error-message">
                    La page que vous recherchez n'existe pas ou a été déplacée. 
                    Ne vous inquiétez pas, nous pouvons vous aider à retrouver votre chemin !
                </p>
                
                <div class="error-actions">
                    <a href="index.php" class="btn btn-primary">
                        Retour à l'accueil
                    </a>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'coach'): ?>
                            <a href="coach/dashboard.php" class="btn btn-secondary">
                                Mon tableau de bord
                            </a>
                        <?php else: ?>
                            <a href="sportif/dashboard.php" class="btn btn-secondary">
                                Mon tableau de bord
                            </a>
                            <a href="sportif/coaches.php" class="btn btn-secondary">
                                Voir les coachs
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="auth/register.php" class="btn btn-secondary">
                            S'inscrire
                        </a>
                    <?php endif; ?>
                </div>
                
                <div style="margin-top: 3rem;">
                    <p style="color: var(--text-color);">
                        Besoin d'aide ? <a href="mailto:contact@coachpro.ma" style="color: var(--primary-color); font-weight: 600;">Contactez-nous</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>CoachPro</h3>
                    <p>Votre plateforme de réservation de séances sportives personnalisées.</p>
                </div>
                <div class="footer-section">
                    <h3>Liens rapides</h3>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="auth/register.php">S'inscrire</a></li>
                        <li><a href="auth/login.php">Connexion</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact</h3>
                    <p>Email: contact@coachpro.ma</p>
                    <p>Tél: +212 6 12 34 56 78</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 CoachPro. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>