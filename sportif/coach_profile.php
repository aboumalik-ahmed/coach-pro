<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$coach_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($coach_id == 0) {
    header('Location: coaches.php');
    exit;
}

$page_title = "Profil Coach";

// Informations du coach
$sql_coach = "
    SELECT 
        c.*,
        CONCAT(u.prenom, ' ', u.nom) as nom_complet,
        u.email,
        u.phone,
        u.adresse
    FROM coachs c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.coach_id = $coach_id AND u.is_active = 1
";
$result_coach = mysqli_query($conn, $sql_coach);

if (mysqli_num_rows($result_coach) == 0) {
    header('Location: coaches.php');
    exit;
}

$coach = mysqli_fetch_assoc($result_coach);

// Disciplines du coach
$sql_disciplines = "
    SELECT d.nom
    FROM disciplines d
    JOIN disciplines_sportives ds ON d.discipline_id = ds.discipline_id
    WHERE ds.coach_id = $coach_id
";
$result_disciplines = mysqli_query($conn, $sql_disciplines);

// Certifications du coach
$sql_certifications = "
    SELECT * FROM certifications 
    WHERE coach_id = $coach_id 
    ORDER BY date_obtenu DESC
";
$result_certifications = mysqli_query($conn, $sql_certifications);

// Disponibilités du coach
$sql_disponibilites = "
    SELECT * FROM disponibilites 
    WHERE coach_id = $coach_id AND est_disponible = 1
    ORDER BY FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche')
";
$result_disponibilites = mysqli_query($conn, $sql_disponibilites);

include '../includes/header.php';
?>

<div class="container">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; margin-bottom: 2rem;">
        
        <!-- Colonne gauche - Photo et infos -->
        <div>
            <div class="card">
                <img src="../assets/images/coaches/<?php echo htmlspecialchars($coach['photo']); ?>" 
                     alt="<?php echo htmlspecialchars($coach['nom_complet']); ?>"
                     onerror="this.src='../assets/images/coaches/default-coach.jpg'"
                     style="width: 100%; height: auto; border-radius: 12px;">
                
                <h2 style="margin-top: 1rem;"><?php echo htmlspecialchars($coach['nom_complet']); ?></h2>
                
                <p><strong>Niveau:</strong> <?php echo ucfirst($coach['niveau']); ?></p>
                <p><strong>Expérience:</strong> <?php echo $coach['annees_experience']; ?> ans</p>
                
                <?php if ($coach['tarif_horaire']): ?>
                    <p><strong>Tarif:</strong> <?php echo number_format($coach['tarif_horaire'], 2); ?> MAD/heure</p>
                <?php endif; ?>
                
                <p>
                    <strong>Note:</strong> 
                    <?php echo number_format($coach['note_moyenne'], 1); ?>/5 
                    <small>(<?php echo $coach['nombre_avis']; ?> avis)</small>
                </p>
                
                <a href="reserver.php?coach_id=<?php echo $coach_id; ?>" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    Réserver une séance
                </a>
            </div>
        </div>
        
        <!-- Colonne droite - Détails -->
        <div>
            <!-- Biographie -->
            <?php if ($coach['bio']): ?>
                <div class="card" style="margin-bottom: 1.5rem;">
                    <h3>À propos</h3>
                    <p><?php echo nl2br(htmlspecialchars($coach['bio'])); ?></p>
                </div>
            <?php endif; ?>
            
            <!-- Disciplines -->
            <div class="card" style="margin-bottom: 1.5rem;">
                <h3>Disciplines enseignées</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem;">
                    <?php while ($disc = mysqli_fetch_assoc($result_disciplines)): ?>
                        <span class="badge badge-info">
                            <?php echo htmlspecialchars($disc['nom']); ?>
                        </span>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <!-- Certifications -->
            <?php if (mysqli_num_rows($result_certifications) > 0): ?>
                <div class="card" style="margin-bottom: 1.5rem;">
                    <h3>Certifications</h3>
                    <ul style="list-style: none; padding: 0;">
                        <?php while ($cert = mysqli_fetch_assoc($result_certifications)): ?>
                            <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                                <strong><?php echo htmlspecialchars($cert['nom']); ?></strong>
                                <?php if ($cert['organisme']): ?>
                                    <br><small><?php echo htmlspecialchars($cert['organisme']); ?></small>
                                <?php endif; ?>
                                <br><small>Obtenu le <?php echo format_date($cert['date_obtenu']); ?></small>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!-- Disponibilités -->
            <?php if (mysqli_num_rows($result_disponibilites) > 0): ?>
                <div class="card">
                    <h3>Disponibilités</h3>
                    <table style="width: 100%; margin-top: 1rem;">
                        <thead>
                            <tr>
                                <th>Jour</th>
                                <th>Horaires</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($dispo = mysqli_fetch_assoc($result_disponibilites)): ?>
                                <tr>
                                    <td><?php echo ucfirst($dispo['jour_semaine']); ?></td>
                                    <td>
                                        <?php echo substr($dispo['heure_debut'], 0, 5); ?> - 
                                        <?php echo substr($dispo['heure_fin'], 0, 5); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>