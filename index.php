<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = "Accueil";
$css_path = "assets/css/style.css";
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
                    <a href="index.php" class="logo">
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
                                <li class="nav-item"><a href="sportif/dashboard.php">Tableau de bord</a></li>
                            <?php else: ?>
                                <li class="nav-item"><a href="coach/dashboard.php">Tableau de bord</a></li>
                            <?php endif; ?>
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
            <!-- Hero Section -->
            <section class="hero">
                <h1>Bienvenue sur CoachPro</h1>
                <p>Trouvez votre coach sportif idéal et réservez vos séances en ligne</p>
                <?php if (!is_logged_in()): ?>
                    <a href="auth/register.php" class="btn btn-large">Commencer maintenant</a>
                <?php else: ?>
                    <a href="<?php echo $_SESSION['role'] == 'sportif' ? 'sportif/coaches.php' : 'coach/dashboard.php'; ?>" class="btn btn-large">
                        Accéder à mon espace
                    </a>
                <?php endif; ?>
            </section>

            <!-- Disciplines -->
            <section style="margin-top: 3rem;">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">Nos Disciplines</h2>
                
                <?php
                $sql = "SELECT * FROM disciplines ORDER BY nom";
                $result = mysqli_query($conn, $sql);
                ?>
                
                <div class="cards-grid">
                    <?php while ($discipline = mysqli_fetch_assoc($result)): ?>
                        <div class="card">
                            <h3><?php echo htmlspecialchars($discipline['nom']); ?></h3>
                            <p><?php echo htmlspecialchars($discipline['description']); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <!-- Statistiques -->
            <section style="margin-top: 3rem;">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">Nos Chiffres</h2>
                
                <?php
                // Compter les coachs
                $sql_coachs = "SELECT COUNT(*) as total FROM coachs";
                $result_coachs = mysqli_query($conn, $sql_coachs);
                $total_coachs = mysqli_fetch_assoc($result_coachs)['total'];

                // Compter les sportifs
                $sql_sportifs = "SELECT COUNT(*) as total FROM sportifs";
                $result_sportifs = mysqli_query($conn, $sql_sportifs);
                $total_sportifs = mysqli_fetch_assoc($result_sportifs)['total'];

                // Compter les réservations
                $sql_reservations = "SELECT COUNT(*) as total FROM reservations";
                $result_reservations = mysqli_query($conn, $sql_reservations);
                $total_reservations = mysqli_fetch_assoc($result_reservations)['total'];
                ?>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Coachs Professionnels</h3>
                        <div class="stat-number"><?php echo $total_coachs; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Sportifs Inscrits</h3>
                        <div class="stat-number"><?php echo $total_sportifs; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Séances Réservées</h3>
                        <div class="stat-number"><?php echo $total_reservations; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Disciplines</h3>
                        <div class="stat-number">9</div>
                    </div>
                </div>
            </section>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>