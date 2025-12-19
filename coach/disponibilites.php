<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'coach') {
    header('Location: ../auth/login.php');
    exit;
}

$coach_id = $_SESSION['coach_id'];
$page_title = "Mes Disponibilités";

// Récupérer les disponibilités
$sql = "
    SELECT * FROM disponibilites 
    WHERE coach_id = $coach_id
    ORDER BY FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'), heure_debut
";
$result = mysqli_query($conn, $sql);

// Traitement ajout disponibilité
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_disponibilite'])) {
    $jour_semaine = clean_input($_POST['jour_semaine']);
    $heure_debut = clean_input($_POST['heure_debut']);
    $heure_fin = clean_input($_POST['heure_fin']);
    
    // Validation
    if (strtotime($heure_fin) <= strtotime($heure_debut)) {
        $_SESSION['error'] = "L'heure de fin doit être après l'heure de début";
    } else {
        $sql_insert = "INSERT INTO disponibilites (coach_id, jour_semaine, heure_debut, heure_fin, est_disponible) 
                       VALUES ($coach_id, '$jour_semaine', '$heure_debut', '$heure_fin', 1)";
        
        if (mysqli_query($conn, $sql_insert)) {
            $_SESSION['success'] = "Disponibilité ajoutée avec succès";
            header('Location: disponibilites.php');
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de l'ajout : " . mysqli_error($conn);
        }
    }
}

// Traitement suppression
if (isset($_GET['delete'])) {
    $dispo_id = (int)$_GET['delete'];
    
    $sql_delete = "DELETE FROM disponibilites WHERE disponibilite_id = $dispo_id AND coach_id = $coach_id";
    
    if (mysqli_query($conn, $sql_delete)) {
        $_SESSION['success'] = "Disponibilité supprimée";
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression";
    }
    
    header('Location: disponibilites.php');
    exit;
}

// Traitement toggle disponibilité
if (isset($_GET['toggle'])) {
    $dispo_id = (int)$_GET['toggle'];
    
    $sql_toggle = "UPDATE disponibilites 
                   SET est_disponible = NOT est_disponible 
                   WHERE disponibilite_id = $dispo_id AND coach_id = $coach_id";
    
    if (mysqli_query($conn, $sql_toggle)) {
        $_SESSION['success'] = "Statut mis à jour";
    } else {
        $_SESSION['error'] = "Erreur lors de la mise à jour";
    }
    
    header('Location: disponibilites.php');
    exit;
}

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Gérer Mes Disponibilités</h1>
    
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 2rem;">
        
        <!-- Liste des disponibilités -->
        <div>
            <div class="card">
                <h2>Mes Créneaux Disponibles</h2>
                
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Jour</th>
                                    <th>Heure début</th>
                                    <th>Heure fin</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($dispo = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo ucfirst($dispo['jour_semaine']); ?></td>
                                        <td><?php echo substr($dispo['heure_debut'], 0, 5); ?></td>
                                        <td><?php echo substr($dispo['heure_fin'], 0, 5); ?></td>
                                        <td>
                                            <?php if ($dispo['est_disponible']): ?>
                                                <span class="badge badge-success">Disponible</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Indisponible</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem;">
                                                <a href="?toggle=<?php echo $dispo['disponibilite_id']; ?>" 
                                                   class="btn btn-secondary btn-small">
                                                    <?php echo $dispo['est_disponible'] ? 'Désactiver' : 'Activer'; ?>
                                                </a>
                                                <a href="?delete=<?php echo $dispo['disponibilite_id']; ?>" 
                                                   class="btn btn-danger btn-small"
                                                   onclick="return confirm('Supprimer cette disponibilité ?')">
                                                    Supprimer
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        Aucune disponibilité définie. Ajoutez vos créneaux horaires pour que les sportifs puissent réserver.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Formulaire ajout -->
        <div>
            <div class="card">
                <h2>Ajouter une Disponibilité</h2>
                
                <form method="POST" action="" id="dispoForm">
                    <input type="hidden" name="add_disponibilite" value="1">
                    
                    <div class="form-group">
                        <label for="jour_semaine">Jour de la semaine *</label>
                        <select id="jour_semaine" name="jour_semaine" required>
                            <option value="">-- Choisir --</option>
                            <option value="lundi">Lundi</option>
                            <option value="mardi">Mardi</option>
                            <option value="mercredi">Mercredi</option>
                            <option value="jeudi">Jeudi</option>
                            <option value="vendredi">Vendredi</option>
                            <option value="samedi">Samedi</option>
                            <option value="dimanche">Dimanche</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="heure_debut">Heure de début *</label>
                        <input type="time" id="heure_debut" name="heure_debut" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="heure_fin">Heure de fin *</label>
                        <input type="time" id="heure_fin" name="heure_fin" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Ajouter cette disponibilité
                    </button>
                </form>
            </div>
            
            <!-- Conseils -->
            <div class="card" style="margin-top: 1.5rem; background: var(--light-color);">
                <h3>💡 Conseils</h3>
                <ul style="margin-left: 1.5rem;">
                    <li>Ajoutez plusieurs créneaux pour offrir plus de flexibilité</li>
                    <li>Vous pouvez désactiver temporairement un créneau sans le supprimer</li>
                    <li>Les sportifs ne verront que vos créneaux disponibles</li>
                    <li>Pensez à mettre à jour régulièrement vos disponibilités</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Validation du formulaire
document.getElementById('dispoForm').addEventListener('submit', function(e) {
    const heureDebut = document.getElementById('heure_debut').value;
    const heureFin = document.getElementById('heure_fin').value;
    
    if (heureFin <= heureDebut) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'L\'heure de fin doit être après l\'heure de début'
        });
    }
});
</script>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>