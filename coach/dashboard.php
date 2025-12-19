<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'coach') {
    header('Location: ../auth/login.php');
    exit;
}

$coach_id = $_SESSION['coach_id'];
$page_title = "Dashboard Coach";

// Statistiques
$sql_stats = "
    SELECT 
        COUNT(*) as total_reservations,
        SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
        SUM(CASE WHEN statut = 'acceptée' THEN 1 ELSE 0 END) as acceptees,
        SUM(CASE WHEN statut = 'terminée' THEN 1 ELSE 0 END) as terminees,
        SUM(CASE WHEN statut = 'terminée' THEN prix ELSE 0 END) as revenu_total
    FROM reservations 
    WHERE coach_id = $coach_id
";
$result_stats = mysqli_query($conn, $sql_stats);
$stats = mysqli_fetch_assoc($result_stats);

// Séances aujourd'hui
$today = date('Y-m-d');
$sql_today = "
    SELECT COUNT(*) as today_count
    FROM reservations
    WHERE coach_id = $coach_id
    AND DATE(date_seance) = '$today'
    AND statut = 'acceptée'
";
$result_today = mysqli_query($conn, $sql_today);
$today_count = mysqli_fetch_assoc($result_today)['today_count'];

// Séances demain
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$sql_tomorrow = "
    SELECT COUNT(*) as tomorrow_count
    FROM reservations
    WHERE coach_id = $coach_id
    AND DATE(date_seance) = '$tomorrow'
    AND statut = 'acceptée'
";
$result_tomorrow = mysqli_query($conn, $sql_tomorrow);
$tomorrow_count = mysqli_fetch_assoc($result_tomorrow)['tomorrow_count'];

// Prochaine séance
$sql_next = "
    SELECT 
        r.*,
        d.nom as discipline_nom,
        CONCAT(u.prenom, ' ', u.nom) as sportif_nom
    FROM reservations r
    JOIN disciplines d ON r.discipline_id = d.discipline_id
    JOIN sportifs s ON r.sportif_id = s.sportif_id
    JOIN users u ON s.user_id = u.user_id
    WHERE r.coach_id = $coach_id
    AND r.statut = 'acceptée'
    AND r.date_seance >= NOW()
    ORDER BY r.date_seance ASC
    LIMIT 1
";
$result_next = mysqli_query($conn, $sql_next);
$next_seance = mysqli_fetch_assoc($result_next);

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Tableau de bord Coach</h1>
    
    <!-- Statistiques principales -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Demandes en attente</h3>
            <div class="stat-number" style="color: var(--warning-color);"><?php echo $stats['en_attente']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Séances aujourd'hui</h3>
            <div class="stat-number" style="color: var(--success-color);"><?php echo $today_count; ?></div>
        </div>
        <div class="stat-card">
            <h3>Séances demain</h3>
            <div class="stat-number" style="color: var(--primary-color);"><?php echo $tomorrow_count; ?></div>
        </div>
        <div class="stat-card">
            <h3>Revenu total</h3>
            <div class="stat-number" style="color: var(--success-color);">
                <?php echo number_format($stats['revenu_total'], 2); ?> MAD
            </div>
        </div>
    </div>
    
    <!-- Actions rapides -->
    <div style="margin: 2rem 0;">
        <h2 style="margin-bottom: 1rem;">Actions rapides</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="reservations.php?statut=en_attente" class="btn btn-warning">
                Voir les demandes (<?php echo $stats['en_attente']; ?>)
            </a>
            <a href="reservations.php" class="btn btn-primary">Toutes les réservations</a>
            <a href="disponibilites.php" class="btn btn-secondary">Gérer mes disponibilités</a>
            <a href="profil.php" class="btn btn-secondary">Mon profil</a>
        </div>
    </div>
    
    <!-- Prochaine séance -->
    <?php if ($next_seance): ?>
        <div class="card" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; margin-top: 2rem;">
            <h2 style="color: white; margin-bottom: 1rem;">🏃 Prochaine Séance</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <p><strong>Sportif:</strong></p>
                    <p style="font-size: 1.2rem;"><?php echo htmlspecialchars($next_seance['sportif_nom']); ?></p>
                </div>
                <div>
                    <p><strong>Discipline:</strong></p>
                    <p style="font-size: 1.2rem;"><?php echo htmlspecialchars($next_seance['discipline_nom']); ?></p>
                </div>
                <div>
                    <p><strong>Date & Heure:</strong></p>
                    <p style="font-size: 1.2rem;"><?php echo format_datetime($next_seance['date_seance']); ?></p>
                </div>
                <div>
                    <p><strong>Lieu:</strong></p>
                    <p style="font-size: 1.2rem;"><?php echo htmlspecialchars($next_seance['lieu']); ?></p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning" style="margin-top: 2rem;">
            Aucune séance prévue prochainement.
        </div>
    <?php endif; ?>
    
    <!-- Statistiques globales -->
    <div style="margin-top: 3rem;">
        <h2 style="margin-bottom: 1rem;">Statistiques globales</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Réservations</h3>
                <div class="stat-number"><?php echo $stats['total_reservations']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Acceptées</h3>
                <div class="stat-number" style="color: var(--success-color);"><?php echo $stats['acceptees']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Terminées</h3>
                <div class="stat-number" style="color: var(--primary-color);"><?php echo $stats['terminees']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Taux d'acceptation</h3>
                <div class="stat-number">
                    <?php 
                    $taux = $stats['total_reservations'] > 0 ? 
                            ($stats['acceptees'] / $stats['total_reservations']) * 100 : 0;
                    echo number_format($taux, 1);
                    ?>%
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>