<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Vérifier si connecté et sportif
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$sportif_id = $_SESSION['sportif_id'];
$page_title = "Tableau de bord";

// Statistiques du sportif
$sql_stats = "
    SELECT 
        COUNT(*) as total_reservations,
        SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
        SUM(CASE WHEN statut = 'acceptée' THEN 1 ELSE 0 END) as acceptees,
        SUM(CASE WHEN statut = 'terminée' THEN 1 ELSE 0 END) as terminees
    FROM reservations 
    WHERE sportif_id = $sportif_id
";
$result_stats = mysqli_query($conn, $sql_stats);
$stats = mysqli_fetch_assoc($result_stats);

// Prochaines séances
$sql_prochaines = "
    SELECT 
        r.*,
        d.nom as discipline_nom,
        CONCAT(u.prenom, ' ', u.nom) as coach_nom,
        c.photo as coach_photo
    FROM reservations r
    JOIN disciplines d ON r.discipline_id = d.discipline_id
    JOIN coachs co ON r.coach_id = co.coach_id
    JOIN users u ON co.user_id = u.user_id
    JOIN coachs c ON co.coach_id = c.coach_id
    WHERE r.sportif_id = $sportif_id 
    AND r.statut = 'acceptée'
    AND r.date_seance >= NOW()
    ORDER BY r.date_seance ASC
    LIMIT 5
";
$result_prochaines = mysqli_query($conn, $sql_prochaines);

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Tableau de bord</h1>
    
    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Réservations</h3>
            <div class="stat-number"><?php echo $stats['total_reservations']; ?></div>
        </div>
        <div class="stat-card">
            <h3>En Attente</h3>
            <div class="stat-number" style="color: var(--warning-color);"><?php echo $stats['en_attente']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Acceptées</h3>
            <div class="stat-number" style="color: var(--success-color);"><?php echo $stats['acceptees']; ?></div>
        </div>
        <div class="stat-card">
            <h3>Terminées</h3>
            <div class="stat-number" style="color: var(--primary-color);"><?php echo $stats['terminees']; ?></div>
        </div>
    </div>
    
    <!-- Actions rapides -->
    <div style="margin: 2rem 0;">
        <h2 style="margin-bottom: 1rem;">Actions rapides</h2>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="coaches.php" class="btn btn-primary">Trouver un coach</a>
            <a href="mes_reservations.php" class="btn btn-secondary">Mes réservations</a>
            <a href="profil.php" class="btn btn-secondary">Mon profil</a>
        </div>
    </div>
    
    <!-- Prochaines séances -->
    <div style="margin-top: 2rem;">
        <h2 style="margin-bottom: 1rem;">Mes Prochaines Séances</h2>
        
        <?php if (mysqli_num_rows($result_prochaines) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Coach</th>
                            <th>Discipline</th>
                            <th>Durée</th>
                            <th>Lieu</th>
                            <th>Prix</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($seance = mysqli_fetch_assoc($result_prochaines)): ?>
                            <tr>
                                <td><?php echo format_datetime($seance['date_seance']); ?></td>
                                <td><?php echo htmlspecialchars($seance['coach_nom']); ?></td>
                                <td><?php echo htmlspecialchars($seance['discipline_nom']); ?></td>
                                <td><?php echo $seance['duree_minutes']; ?> min</td>
                                <td><?php echo htmlspecialchars($seance['lieu']); ?></td>
                                <td><?php echo number_format($seance['prix'], 2); ?> MAD</td>
                                <td>
                                    <span class="badge badge-success">
                                        <?php echo ucfirst($seance['statut']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                Vous n'avez aucune séance prévue. <a href="coaches.php">Réserver une séance</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>