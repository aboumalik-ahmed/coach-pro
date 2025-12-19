<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'coach') {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$coach_id = $_SESSION['coach_id'];
$page_title = "Mon Profil";

// Récupérer les informations
$sql = "
    SELECT u.*, c.*
    FROM users u
    JOIN coachs c ON u.user_id = c.user_id
    WHERE u.user_id = $user_id
";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Disciplines du coach
$sql_disciplines = "
    SELECT d.*,
    CASE WHEN ds.coach_id IS NOT NULL THEN 1 ELSE 0 END as is_selected
    FROM disciplines d
    LEFT JOIN disciplines_sportives ds ON d.discipline_id = ds.discipline_id AND ds.coach_id = $coach_id
    ORDER BY d.nom
";
$result_disciplines = mysqli_query($conn, $sql_disciplines);

// Certifications
$sql_certifications = "
    SELECT * FROM certifications 
    WHERE coach_id = $coach_id 
    ORDER BY date_obtenu DESC
";
$result_certifications = mysqli_query($conn, $sql_certifications);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $nom = clean_input($_POST['nom']);
    $prenom = clean_input($_POST['prenom']);
    $phone = clean_input($_POST['phone']);
    $adresse = clean_input($_POST['adresse']);
    $age = (int)$_POST['age'];
    $niveau = clean_input($_POST['niveau']);
    $annees_experience = (int)$_POST['annees_experience'];
    $tarif_horaire = (float)$_POST['tarif_horaire'];
    $bio = clean_input($_POST['bio']);
    
    // Mise à jour users
    $sql_user = "UPDATE users SET 
                 nom = '$nom', 
                 prenom = '$prenom', 
                 phone = '$phone', 
                 adresse = '$adresse', 
                 age = $age 
                 WHERE user_id = $user_id";
    
    // Mise à jour coachs
    $sql_coach = "UPDATE coachs SET 
                  niveau = '$niveau',
                  annees_experience = $annees_experience,
                  tarif_horaire = $tarif_horaire,
                  bio = '$bio'
                  WHERE user_id = $user_id";
    
    if (mysqli_query($conn, $sql_user) && mysqli_query($conn, $sql_coach)) {
        
        // Mise à jour des disciplines
        if (isset($_POST['disciplines'])) {
            // Supprimer toutes les disciplines
            $sql_delete = "DELETE FROM disciplines_sportives WHERE coach_id = $coach_id";
            mysqli_query($conn, $sql_delete);
            
            // Ajouter les nouvelles
            foreach ($_POST['disciplines'] as $discipline_id) {
                $discipline_id = (int)$discipline_id;
                $sql_insert = "INSERT INTO disciplines_sportives (coach_id, discipline_id) VALUES ($coach_id, $discipline_id)";
                mysqli_query($conn, $sql_insert);
            }
        }
        
        $_SESSION['success'] = "Profil mis à jour avec succès";
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        header('Location: profil.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de la mise à jour";
    }
}

// Traitement ajout certification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_certification'])) {
    $cert_nom = clean_input($_POST['cert_nom']);
    $cert_organisme = clean_input($_POST['cert_organisme']);
    $cert_date = clean_input($_POST['cert_date']);
    
    $sql_cert = "INSERT INTO certifications (coach_id, nom, organisme, date_obtenu) 
                 VALUES ($coach_id, '$cert_nom', '$cert_organisme', '$cert_date')";
    
    if (mysqli_query($conn, $sql_cert)) {
        $_SESSION['success'] = "Certification ajoutée avec succès";
        header('Location: profil.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de l'ajout de la certification";
    }
}

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Mon Profil Coach</h1>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        
        <!-- Formulaire principal -->
        <div>
            <div class="card">
                <h2>Informations personnelles</h2>
                <form method="POST" action="">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($user['prenom']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                        <small>L'email ne peut pas être modifié</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="age">Âge *</label>
                        <input type="number" id="age" name="age" value="<?php echo $user['age']; ?>" min="18" max="99" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" id="adresse" name="adresse" value="<?php echo htmlspecialchars($user['adresse']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="niveau">Niveau *</label>
                        <select id="niveau" name="niveau" required>
                            <option value="débutant" <?php echo $user['niveau'] == 'débutant' ? 'selected' : ''; ?>>Débutant</option>
                            <option value="intermédiaire" <?php echo $user['niveau'] == 'intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                            <option value="avancé" <?php echo $user['niveau'] == 'avancé' ? 'selected' : ''; ?>>Avancé</option>
                            <option value="expert" <?php echo $user['niveau'] == 'expert' ? 'selected' : ''; ?>>Expert</option>
                            <option value="professionnel" <?php echo $user['niveau'] == 'professionnel' ? 'selected' : ''; ?>>Professionnel</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="annees_experience">Années d'expérience *</label>
                        <input type="number" id="annees_experience" name="annees_experience" 
                               value="<?php echo $user['annees_experience']; ?>" min="0" max="50" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tarif_horaire">Tarif horaire (MAD) *</label>
                        <input type="number" id="tarif_horaire" name="tarif_horaire" 
                               value="<?php echo $user['tarif_horaire']; ?>" min="0" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="bio">Biographie</label>
                        <textarea id="bio" name="bio" rows="5"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Disciplines enseignées *</label>
                        <?php 
                        mysqli_data_seek($result_disciplines, 0);
                        while ($disc = mysqli_fetch_assoc($result_disciplines)): 
                        ?>
                            <div style="margin-bottom: 0.5rem;">
                                <label style="display: flex; align-items: center; font-weight: normal;">
                                    <input type="checkbox" name="disciplines[]" 
                                           value="<?php echo $disc['discipline_id']; ?>"
                                           <?php echo $disc['is_selected'] ? 'checked' : ''; ?>
                                           style="margin-right: 0.5rem;">
                                    <?php echo htmlspecialchars($disc['nom']); ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Mettre à jour mon profil
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Certifications -->
        <div>
            <div class="card" style="margin-bottom: 2rem;">
                <h2>Mes Certifications</h2>
                
                <?php if (mysqli_num_rows($result_certifications) > 0): ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php while ($cert = mysqli_fetch_assoc($result_certifications)): ?>
                            <li style="padding: 1rem 0; border-bottom: 1px solid var(--border-color);">
                                <strong><?php echo htmlspecialchars($cert['nom']); ?></strong>
                                <?php if ($cert['organisme']): ?>
                                    <br><small><?php echo htmlspecialchars($cert['organisme']); ?></small>
                                <?php endif; ?>
                                <br><small>Obtenu le <?php echo format_date($cert['date_obtenu']); ?></small>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>Aucune certification ajoutée.</p>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <h2>Ajouter une certification</h2>
                <form method="POST" action="">
                    <input type="hidden" name="add_certification" value="1">
                    
                    <div class="form-group">
                        <label for="cert_nom">Nom de la certification *</label>
                        <input type="text" id="cert_nom" name="cert_nom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cert_organisme">Organisme</label>
                        <input type="text" id="cert_organisme" name="cert_organisme">
                    </div>
                    
                    <div class="form-group">
                        <label for="cert_date">Date d'obtention *</label>
                        <input type="date" id="cert_date" name="cert_date" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        Ajouter la certification
                    </button>
                </form>
            </div>
            
            <!-- Statistiques -->
            <div class="card" style="margin-top: 2rem;">
                <h2>Mon profil public</h2>
                <p><strong>Note moyenne:</strong> <?php echo number_format($user['note_moyenne'], 1); ?>/5</p>
                <p><strong>Nombre d'avis:</strong> <?php echo $user['nombre_avis']; ?></p>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>