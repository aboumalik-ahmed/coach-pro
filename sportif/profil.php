<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'sportif') {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$sportif_id = $_SESSION['sportif_id'];
$page_title = "Mon Profil";

// Récupérer les informations
$sql = "
    SELECT u.*, s.niveau, s.photo_profil, s.objectifs
    FROM users u
    JOIN sportifs s ON u.user_id = s.user_id
    WHERE u.user_id = $user_id
";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = clean_input($_POST['nom']);
    $prenom = clean_input($_POST['prenom']);
    $phone = clean_input($_POST['phone']);
    $adresse = clean_input($_POST['adresse']);
    $age = (int)$_POST['age'];
    $niveau = clean_input($_POST['niveau']);
    $objectifs = clean_input($_POST['objectifs']);
    
    // Mise à jour users
    $sql_user = "UPDATE users SET 
                 nom = '$nom', 
                 prenom = '$prenom', 
                 phone = '$phone', 
                 adresse = '$adresse', 
                 age = $age 
                 WHERE user_id = $user_id";
    
    // Mise à jour sportifs
    $sql_sportif = "UPDATE sportifs SET 
                    niveau = '$niveau',
                    objectifs = '$objectifs'
                    WHERE user_id = $user_id";
    
    if (mysqli_query($conn, $sql_user) && mysqli_query($conn, $sql_sportif)) {
        $_SESSION['success'] = "Profil mis à jour avec succès";
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        header('Location: profil.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de la mise à jour";
    }
}

include '../includes/header.php';
?>

<div class="container">
    <?php display_flash_message(); ?>
    
    <h1 style="margin-bottom: 2rem;">Mon Profil</h1>
    
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="card">
            <form method="POST" action="">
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
                    <input type="number" id="age" name="age" value="<?php echo $user['age']; ?>" min="10" max="99" required>
                </div>
                
                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <input type="text" id="adresse" name="adresse" value="<?php echo htmlspecialchars($user['adresse']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="niveau">Niveau sportif</label>
                    <select id="niveau" name="niveau">
                        <option value="débutant" <?php echo $user['niveau'] == 'débutant' ? 'selected' : ''; ?>>Débutant</option>
                        <option value="intermédiaire" <?php echo $user['niveau'] == 'intermédiaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                        <option value="avancé" <?php echo $user['niveau'] == 'avancé' ? 'selected' : ''; ?>>Avancé</option>
                        <option value="compétiteur" <?php echo $user['niveau'] == 'compétiteur' ? 'selected' : ''; ?>>Compétiteur</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="objectifs">Mes objectifs sportifs</label>
                    <textarea id="objectifs" name="objectifs" rows="4"><?php echo htmlspecialchars($user['objectifs']); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Mettre à jour mon profil
                </button>
            </form>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
mysqli_close($conn);
?>