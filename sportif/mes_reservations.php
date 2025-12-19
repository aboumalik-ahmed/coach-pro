<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$sportif_id = $_SESSION['sportif_id'];
$page_title = "Mes Réservations";

// Filtrer par statut
$statut_filter = isset($_GET['statut']) ? clean_input($_GET['statut']) : 'all';

// Construire la requête
$sql = "
    SELECT 
        r.*,
        d.nom as discipline_nom,
        CONCAT(u.prenom, ' ', u.nom) as coach_nom,
        c.photo as coach_photo,
        c.coach_id
    FROM reservations r
    JOIN disciplines d ON r.discipline_id = d.discipline_id
    JOIN coachs co ON r.coach_id = co.coach_id
    JOIN users u ON co.user_id = u.user_id
    JOIN coachs c ON co.coach_id = c.coach_id
    WHERE r.sportif_id = $sportif_id
";

if ($statut_filter != 'all') {
    $sql .= " AND r.statut = '$statut_filter'";
}

$sql .= " ORDER BY r.date_seance DESC";

$result = mysqli_query($conn, $sql);

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Mes Réservations</h1>
    
    <!-- Filtres -->
    <div style="margin-bottom: 2rem;">
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="?statut=all" class="btn <?php echo $statut_filter == 'all' ? 'btn-primary' : 'btn-secondary'; ?>">
                Toutes
            </a>
            <a href="?statut=en_attente" class="btn <?php echo $statut_filter == 'en_attente' ? 'btn-warning' : 'btn-secondary'; ?>">
                En attente
            </a>
            <a href="?statut=acceptée" class="btn <?php echo $statut_filter == 'acceptée' ? 'btn-success' : 'btn-secondary'; ?>">
                Acceptées
            </a>
            <a href="?statut=terminée" class="btn <?php echo $statut_filter == 'terminée' ? 'btn-primary' : 'btn-secondary'; ?>">
                Terminées
            </a>
            <a href="?statut=refusée" class="btn <?php echo $statut_filter == 'refusée' ? 'btn-danger' : 'btn-secondary'; ?>">
                Refusées
            </a>
            <a href="?statut=annulée" class="btn <?php echo $statut_filter == 'annulée' ? 'btn-secondary' : 'btn-secondary'; ?>">
                Annulées
            </a>
        </div>
    </div>
    
    <!-- Liste des réservations -->
    <?php if (mysqli_num_rows($result) > 0): ?>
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($reservation = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo format_datetime($reservation['date_seance']); ?></td>
                            <td>
                                <a href="coach_profile.php?id=<?php echo $reservation['coach_id']; ?>">
                                    <?php echo htmlspecialchars($reservation['coach_nom']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($reservation['discipline_nom']); ?></td>
                            <td><?php echo $reservation['duree_minutes']; ?> min</td>
                            <td><?php echo htmlspecialchars($reservation['lieu']); ?></td>
                            <td><?php echo number_format($reservation['prix'], 2); ?> MAD</td>
                            <td>
                                <?php
                                $badge_class = 'badge-info';
                                switch ($reservation['statut']) {
                                    case 'acceptée':
                                        $badge_class = 'badge-success';
                                        break;
                                    case 'en_attente':
                                        $badge_class = 'badge-warning';
                                        break;
                                    case 'refusée':
                                    case 'annulée':
                                        $badge_class = 'badge-danger';
                                        break;
                                }
                                ?>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo ucfirst($reservation['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button onclick="viewDetails(<?php echo $reservation['reservation_id']; ?>)" class="btn btn-secondary btn-small">
                                        Détails
                                    </button>
                                    
                                    <?php if ($reservation['statut'] == 'en_attente' || $reservation['statut'] == 'acceptée'): ?>
                                        <a href="annuler_reservation.php?id=<?php echo $reservation['reservation_id']; ?>" 
                                           class="btn btn-danger btn-small cancel-reservation">
                                            Annuler
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- Modal détails (caché par défaut) -->
                        <div id="modal-<?php echo $reservation['reservation_id']; ?>" class="modal">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2>Détails de la réservation</h2>
                                    <button class="modal-close" onclick="closeModal('modal-<?php echo $reservation['reservation_id']; ?>')">&times;</button>
                                </div>
                                <div>
                                    <p><strong>Coach:</strong> <?php echo htmlspecialchars($reservation['coach_nom']); ?></p>
                                    <p><strong>Discipline:</strong> <?php echo htmlspecialchars($reservation['discipline_nom']); ?></p>
                                    <p><strong>Date:</strong> <?php echo format_datetime($reservation['date_seance']); ?></p>
                                    <p><strong>Durée:</strong> <?php echo $reservation['duree_minutes']; ?> minutes</p>
                                    <p><strong>Lieu:</strong> <?php echo htmlspecialchars($reservation['lieu']); ?></p>
                                    <p><strong>Prix:</strong> <?php echo number_format($reservation['prix'], 2); ?> MAD</p>
                                    <p><strong>Statut:</strong> <?php echo ucfirst($reservation['statut']); ?></p>
                                    
                                    <?php if ($reservation['notes_sportif']): ?>
                                        <p><strong>Mes notes:</strong></p>
                                        <p><?php echo nl2br(htmlspecialchars($reservation['notes_sportif'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($reservation['notes_coach']): ?>
                                        <p><strong>Notes du coach:</strong></p>
                                        <p><?php echo nl2br(htmlspecialchars($reservation['notes_coach'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <p><strong>Créée le:</strong> <?php echo format_datetime($reservation['date_creation']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Aucune réservation trouvée. <a href="coaches.php">Réserver une séance</a>
        </div>
    <?php endif; ?>
</div>

<script>
function viewDetails(id) {
    openModal('modal-' + id);
}
</script>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>