<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$coach_id = isset($_GET['coach_id']) ? (int)$_GET['coach_id'] : 0;

if ($coach_id == 0) {
    header('Location: coaches.php');
    exit;
}

$sportif_id = $_SESSION['sportif_id'];
$page_title = "Réserver une séance";

// Informations du coach
$sql_coach = "
    SELECT 
        c.*,
        CONCAT(u.prenom, ' ', u.nom) as nom_complet
    FROM coachs c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.coach_id = $coach_id
";
$result_coach = mysqli_query($conn, $sql_coach);
$coach = mysqli_fetch_assoc($result_coach);

// Disciplines du coach
$sql_disciplines = "
    SELECT d.*
    FROM disciplines d
    JOIN disciplines_sportives ds ON d.discipline_id = ds.discipline_id
    WHERE ds.coach_id = $coach_id
";
$result_disciplines = mysqli_query($conn, $sql_disciplines);

include '../includes/header.php';
?>

<div class="container">
    <h1 style="margin-bottom: 2rem;">Réserver une séance avec <?php echo htmlspecialchars($coach['nom_complet']); ?></h1>
    
    <?php display_flash_message(); ?>
    
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <form action="process_reservation.php" method="POST" id="reservationForm">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="coach_id" value="<?php echo $coach_id; ?>">
                <input type="hidden" name="sportif_id" value="<?php echo $sportif_id; ?>">
                
                <div class="form-group">
                    <label for="discipline_id">Discipline *</label>
                    <select id="discipline_id" name="discipline_id" required>
                        <option value="">-- Choisir une discipline --</option>
                        <?php while ($disc = mysqli_fetch_assoc($result_disciplines)): ?>
                            <option value="<?php echo $disc['discipline_id']; ?>">
                                <?php echo htmlspecialchars($disc['nom']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date_seance">Date de la séance *</label>
                    <input type="date" id="date_seance" name="date_seance" 
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="heure_seance">Heure de la séance *</label>
                    <input type="time" id="heure_seance" name="heure_seance" required>
                </div>
                
                <div class="form-group">
                    <label for="duree_minutes">Durée *</label>
                    <select id="duree_minutes" name="duree_minutes" required>
                        <option value="60">1 heure (60 min)</option>
                        <option value="90">1h30 (90 min)</option>
                        <option value="120">2 heures (120 min)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="lieu">Lieu de la séance *</label>
                    <input type="text" id="lieu" name="lieu" placeholder="Ex: Stade Mohamed V, Casablanca" required>
                </div>
                
                <div class="form-group">
                    <label for="notes_sportif">Notes / Objectifs (optionnel)</label>
                    <textarea id="notes_sportif" name="notes_sportif" rows="4" 
                              placeholder="Décrivez vos objectifs ou besoins particuliers..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Prix estimé</label>
                    <p id="prix_estime" style="font-size: 1.5rem; font-weight: bold; color: var(--primary-color);">
                        <?php echo number_format($coach['tarif_horaire'], 2); ?> MAD
                    </p>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Envoyer la demande de réservation
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Calculer le prix en fonction de la durée
document.getElementById('duree_minutes').addEventListener('change', function() {
    const duree = parseInt(this.value);
    const tarifHoraire = <?php echo $coach['tarif_horaire']; ?>;
    const prix = (tarifHoraire * duree) / 60;
    document.getElementById('prix_estime').textContent = prix.toFixed(2) + ' MAD';
});
</script>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>