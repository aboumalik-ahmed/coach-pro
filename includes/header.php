<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - CoachPro' : 'CoachPro'; ?></title>
    <link rel="stylesheet" href="<?php echo isset($css_path) ? $css_path : '../assets/css/style.css'; ?>">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="<?php echo is_logged_in() ? (isset($_SESSION['role']) && $_SESSION['role'] == 'coach' ? '../coach/dashboard.php' : '../sportif/dashboard.php') : '../index.php'; ?>" class="logo">
                        <span class="logo-text">CoachPro</span>
                    </a>
                    
                    <button class="mobile-menu-btn" id="mobileMenuBtn">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    
                    <ul class="nav-links" id="navLinks">
                        <?php if (is_logged_in()): ?>
                            <li class="nav-item">
                                <span class="user-welcome">Bienvenue, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</span>
                            </li>
                            
                            <?php if ($_SESSION['role'] == 'sportif'): ?>
                                <li class="nav-item"><a href="../sportif/dashboard.php">Tableau de bord</a></li>
                                <li class="nav-item"><a href="../sportif/coaches.php">Nos Coachs</a></li>
                                <li class="nav-item"><a href="../sportif/mes_reservations.php">Mes Réservations</a></li>
                                <li class="nav-item"><a href="../sportif/profil.php">Mon Profil</a></li>
                            <?php else: ?>
                                <li class="nav-item"><a href="../coach/dashboard.php">Tableau de bord</a></li>
                                <li class="nav-item"><a href="../coach/reservations.php">Réservations</a></li>
                                <li class="nav-item"><a href="../coach/disponibilites.php">Disponibilités</a></li>
                                <li class="nav-item"><a href="../coach/profil.php">Mon Profil</a></li>
                            <?php endif; ?>
                            
                            <li class="nav-item"><a href="../auth/logout.php" class="btn-logout">Déconnexion</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a href="../auth/login.php">Connexion</a></li>
                            <li class="nav-item"><a href="../auth/register.php" class="btn-primary">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="main-content"></main>