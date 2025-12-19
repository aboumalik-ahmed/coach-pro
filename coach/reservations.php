<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'coach') {
    header('Location: ../auth/login.php');
    exit;
}

$coach_id = $_SESSION['coach_id'];
$page_title = "Mes Réservations";

// Filtrer par statut
$statut_filter = isset($_GET['statut']) ? clean_input($_GET['statut']) : 'all';

// Construire la requête
$sql = "
    SELECT 
        r.*,
        d.nom as discipline_nom,
        CONCAT(u.prenom, ' ', u.nom) as sportif_nom,
        u.phone as sportif_phone,
        s.niveau as sportif_niveau,
        s.sportif_id
    FROM reservations r
    JOIN disciplines d ON r.discipline_id = d.discipline_id
    JOIN sportifs s ON r.sportif_id = s.sportif_id
    JOIN users u ON s.user_id = u.user_id
    WHERE r.coach_id = $coach_id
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
    
    <h1 style="margin-bottom: 2rem;">Gestion des Réservations</h1>
    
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
        </div>
    </div>
    
    <!-- Liste des réservations -->
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date & Heure</th>
                        <th>Sportif</th>
                        <th>Contact</th>
                        <th>Niveau</th>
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
                            <td><?php echo htmlspecialchars($reservation['sportif_nom']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['sportif_phone']); ?></td>
                            <td>
                                <span class="badge badge-info">
                                    <?php echo ucfirst($reservation['sportif_niveau']); ?>
                                </span>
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
                                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <button onclick="viewDetails(<?php echo $reservation['reservation_id']; ?>)" 
                                            class="btn btn-secondary btn-small">
                                        Détails
                                    </button>
                                    
                                    <?php if ($reservation['statut'] == 'en_attente'): ?>
                                        <a href="accepter_reservation.php?id=<?php echo $reservation['reservation_id']; ?>" 
                                           class="btn btn-success btn-small"
                                           onclick="return confirm('Accepter cette réservation ?')">
                                            Accepter
                                        </a>
                                        <a href="refuser_reservation.php?id=<?php echo $reservation['reservation_id']; ?>" 
                                           class="btn btn-danger btn-small"
                                           onclick="return confirm('Refuser cette réservation ?')">
                                            Refuser
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($reservation['statut'] == 'acceptée' && strtotime($reservation['date_seance']) < time()): ?>
                                        <button onclick="marquerTerminee(<?php echo $reservation['reservation_id']; ?>)" 
                                                class="btn btn-primary btn-small">
                                            Marquer terminée
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- Modal détails -->
                        <div id="modal-<?php echo $reservation['reservation_id']; ?>" class="modal">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h2>Détails de la réservation #<?php echo $reservation['reservation_id']; ?></h2>
                                    <button class="modal-close" onclick="closeModal('modal-<?php echo $reservation['reservation_id']; ?>')">&times;</button>
                                </div>
                                <div>
                                    <h3>Informations Sportif</h3>
                                    <p><strong>Nom:</strong> <?php echo htmlspecialchars($reservation['sportif_nom']); ?></p>
                                    <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($reservation['sportif_phone']); ?></p>
                                    <p><strong>Niveau:</strong> <?php echo ucfirst($reservation['sportif_niveau']); ?></p>
                                    
                                    <h3 style="margin-top: 1.5rem;">Détails de la Séance</h3>
                                    <p><strong>Discipline:</strong> <?php echo htmlspecialchars($reservation['discipline_nom']); ?></p>
                                    <p><strong>Date:</strong> <?php echo format_datetime($reservation['date_seance']); ?></p>
                                    <p><strong>Durée:</strong> <?php echo $reservation['duree_minutes']; ?> minutes</p>
                                    <p><strong>Lieu:</strong> <?php echo htmlspecialchars($reservation['lieu']); ?></p>
                                    <p><strong>Prix:</strong> <?php echo number_format($reservation['prix'], 2); ?> MAD</p>
                                    <p><strong>Statut:</strong> <?php echo ucfirst($reservation['statut']); ?></p>
                                    
                                    <?php if ($reservation['notes_sportif']): ?>
                                        <h3 style="margin-top: 1.5rem;">Notes du Sportif</h3>
                                        <p><?php echo nl2br(htmlspecialchars($reservation['notes_sportif'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <?php if ($reservation['notes_coach']): ?>
                                        <h3 style="margin-top: 1.5rem;">Mes Notes</h3>
                                        <p><?php echo nl2br(htmlspecialchars($reservation['notes_coach'])); ?></p>
                                    <?php endif; ?>
                                    
                                    <p style="margin-top: 1rem;"><strong>Créée le:</strong> <?php echo format_datetime($reservation['date_creation']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Aucune réservation trouvée.
        </div>
    <?php endif; ?>
</div>

<script>
function viewDetails(id) {
    openModal('modal-' + id);
}

function marquerTerminee(id) {
    Swal.fire({
        title: 'Marquer comme terminée?',
        text: 'Cette action marquera la séance comme terminée',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Oui, marquer terminée',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'marquer_terminee.php?id=' + id;
        }
    });
}
</script>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>