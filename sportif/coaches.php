<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = "Nos Coachs";

// Filtres
$discipline_filter = isset($_GET['discipline']) ? (int)$_GET['discipline'] : 0;
$niveau_filter = isset($_GET['niveau']) ? clean_input($_GET['niveau']) : '';

// Construire la requête avec filtres
$sql = "
    SELECT DISTINCT
        c.coach_id,
        c.niveau,
        c.annees_experience,
        c.photo,
        c.tarif_horaire,
        c.note_moyenne,
        c.nombre_avis,
        CONCAT(u.prenom, ' ', u.nom) as nom_complet,
        GROUP_CONCAT(DISTINCT d.nom SEPARATOR ', ') as disciplines
    FROM coachs c
    JOIN users u ON c.user_id = u.user_id
    LEFT JOIN disciplines_sportives ds ON c.coach_id = ds.coach_id
    LEFT JOIN disciplines d ON ds.discipline_id = d.discipline_id
    WHERE u.is_active = 1
";

if ($discipline_filter > 0) {
    $sql .= " AND ds.discipline_id = $discipline_filter";
}

if (!empty($niveau_filter)) {
    $sql .= " AND c.niveau = '$niveau_filter'";
}

$sql .= " GROUP BY c.coach_id ORDER BY c.note_moyenne DESC";

$result = mysqli_query($conn, $sql);

// Liste des disciplines pour le filtre
$sql_disciplines = "SELECT * FROM disciplines ORDER BY nom";
$result_disciplines = mysqli_query($conn, $sql_disciplines);

include '../includes/header.php';
?>

<div class="container">
    <h1 style="margin-bottom: 2rem;">Découvrez Nos Coachs Professionnels</h1>
    
    <!-- Filtres -->
    <div style="background: var(--white); padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; box-shadow: var(--shadow);">
        <form method="GET" action="">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="discipline">Discipline</label>
                    <select id="discipline" name="discipline">
                        <option value="0">Toutes les disciplines</option>
                        <?php while ($disc = mysqli_fetch_assoc($result_disciplines)): ?>
                            <option value="<?php echo $disc['discipline_id']; ?>" 
                                <?php echo $discipline_filter == $disc['discipline_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($disc['nom']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="niveau">Niveau du coach</label>
                    <select id="niveau" name="niveau">
                        <option value="">Tous les niveaux</option>
                        <option value="débutant" <?php echo $niveau_filter == 'débutant' ? 'selected' : ''; ?>>Débutant</option>
                        <option value="intermédiaire" <?php echo $niveau_filter == 'intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                        <option value="avancé" <?php echo $niveau_filter == 'avancé' ? 'selected' : ''; ?>>Avancé</option>
                        <option value="expert" <?php echo $niveau_filter == 'expert' ? 'selected' : ''; ?>>Expert</option>
                        <option value="professionnel" <?php echo $niveau_filter == 'professionnel' ? 'selected' : ''; ?>>Professionnel</option>
                    </select>
                </div>
                
                <div style="display: flex; align-items: flex-end; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="coaches.php" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Liste des coachs -->
    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="cards-grid">
            <?php while ($coach = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <img src="../assets/images/coaches/<?php echo htmlspecialchars($coach['photo']); ?>" 
                         alt="<?php echo htmlspecialchars($coach['nom_complet']); ?>"
                         onerror="this.src='../assets/images/coaches/default-coach.jpg'">
                    
                    <h3><?php echo htmlspecialchars($coach['nom_complet']); ?></h3>
                    
                    <p><strong>Niveau:</strong> <?php echo ucfirst($coach['niveau']); ?></p>
                    <p><strong>Expérience:</strong> <?php echo $coach['annees_experience']; ?> ans</p>
                    <p><strong>Disciplines:</strong> <?php echo htmlspecialchars($coach['disciplines']); ?></p>
                    
                    <?php if ($coach['tarif_horaire']): ?>
                        <p><strong>Tarif:</strong> <?php echo number_format($coach['tarif_horaire'], 2); ?> MAD/heure</p>
                    <?php endif; ?>
                    
                    <p>
                        <strong>Note:</strong> 
                        <?php echo number_format($coach['note_moyenne'], 1); ?>/5 
                        <small>(<?php echo $coach['nombre_avis']; ?> avis)</small>
                    </p>
                    
                    <div class="card-actions">
                        <a href="coach_profile.php?id=<?php echo $coach['coach_id']; ?>" class="btn btn-secondary btn-small">
                            Voir profil
                        </a>
                        <a href="reserver.php?coach_id=<?php echo $coach['coach_id']; ?>" class="btn btn-primary btn-small">
                            Réserver
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Aucun coach ne correspond à vos critères de recherche.
        </div>
    <?php endif; ?>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>