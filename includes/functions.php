cat > includes/functions.php << 'ENDOFFUNCTIONS'
<?php
/**
 * Fonctions réutilisables pour CoachPro
 */

/**
 * Nettoyer les données entrées par l'utilisateur
 * Protection contre XSS et injections SQL
 */
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifier le rôle de l'utilisateur
 */
function check_role($required_role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != $required_role) {
        header('Location: ../auth/login.php');
        exit;
    }
}

/**
 * Rediriger selon le rôle
 */
function redirect_by_role() {
    if ($_SESSION['role'] == 'coach') {
        header('Location: ../coach/dashboard.php');
    } else {
        header('Location: ../sportif/dashboard.php');
    }
    exit;
}

/**
 * Générer un token CSRF
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifier un token CSRF
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Formater une date
 */
function format_date($date) {
    if (empty($date)) return '';
    return date('d/m/Y', strtotime($date));
}

/**
 * Formater une date avec heure
 */
function format_datetime($datetime) {
    if (empty($datetime)) return '';
    return date('d/m/Y à H:i', strtotime($datetime));
}

/**
 * Afficher les messages flash
 */
function display_flash_message() {
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
}

/**
 * Valider un email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Valider un numéro de téléphone marocain
 */
function validate_phone($phone) {
    return preg_match("/^0[5-7][0-9]{8}$/", $phone);
}

/**
 * Valider un mot de passe fort
 */
function validate_password($password) {
    // Min 8 caractères, 1 maj, 1 min, 1 chiffre, 1 caractère spécial
    return preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password);
}

/**
 * Valider un nom ou prénom
 */
function validate_name($name) {
    return preg_match("/^[a-zA-ZÀ-ÿ\s'-]{2,}$/", $name);
}

/**
 * Générer un slug sécurisé pour les fichiers
 */
function generate_slug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Calculer l'âge à partir d'une date de naissance
 */
function calculate_age($birthdate) {
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    $age = $today->diff($birth);
    return $age->y;
}

/**
 * Formater un prix en MAD
 */
function format_price($price) {
    return number_format($price, 2, ',', ' ') . ' MAD';
}

/**
 * Vérifier si une date est dans le futur
 */
function is_future_date($date) {
    return strtotime($date) > time();
}

/**
 * Vérifier si une date est aujourd'hui
 */
function is_today($date) {
    return date('Y-m-d', strtotime($date)) == date('Y-m-d');
}

/**
 * Obtenir le jour de la semaine en français
 */
function get_day_name($date) {
    $days = [
        'Monday' => 'lundi',
        'Tuesday' => 'mardi',
        'Wednesday' => 'mercredi',
        'Thursday' => 'jeudi',
        'Friday' => 'vendredi',
        'Saturday' => 'samedi',
        'Sunday' => 'dimanche'
    ];
    $english_day = date('l', strtotime($date));
    return $days[$english_day];
}

/**
 * Limiter le texte à un nombre de caractères
 */
function limit_text($text, $limit = 100) {
    if (strlen($text) <= $limit) {
        return $text;
    }
    return substr($text, 0, $limit) . '...';
}

/**
 * Échapper les données pour l'affichage HTML
 */
function escape_html($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Rediriger vers une page
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Définir un message flash de succès
 */
function set_success($message) {
    $_SESSION['success'] = $message;
}

/**
 * Définir un message flash d'erreur
 */
function set_error($message) {
    $_SESSION['error'] = $message;
}

/**
 * Vérifier si un fichier uploadé est une image valide
 */
function validate_image($file) {
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }
    
    if ($file['size'] > $max_size) {
        return false;
    }
    
    return true;
}

/**
 * Upload d'une image
 */
function upload_image($file, $destination_folder) {
    if (!validate_image($file)) {
        return false;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $destination_folder . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    
    return false;
}

/**
 * Supprimer une image
 */
function delete_image($filename, $folder) {
    $filepath = $folder . '/' . $filename;
    if (file_exists($filepath) && $filename != 'default-coach.jpg' && $filename != 'default-sportif.jpg') {
        return unlink($filepath);
    }
    return false;
}

/**
 * Générer un mot de passe aléatoire
 */
function generate_random_password($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@$!%*?&';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

/**
 * Logger une action (simple)
 */
function log_action($user_id, $action) {
    global $conn;
    $action = clean_input($action);
    $timestamp = date('Y-m-d H:i:s');
    
    // Vous pouvez créer une table logs pour stocker les actions
    // Pour l'instant, on peut juste écrire dans un fichier
    $log_message = "[$timestamp] User $user_id: $action\n";
    file_put_contents('logs/actions.log', $log_message, FILE_APPEND);
}

/**
 * Vérifier si l'utilisateur a le droit d'accéder à une ressource
 */
function check_ownership($resource_user_id) {
    if (!is_logged_in() || $_SESSION['user_id'] != $resource_user_id) {
        set_error("Vous n'avez pas accès à cette ressource");
        redirect('../index.php');
    }
}

/**
 * Pagination - Calculer l'offset
 */
function get_offset($page, $per_page) {
    return ($page - 1) * $per_page;
}

/**
 * Pagination - Calculer le nombre total de pages
 */
function get_total_pages($total_items, $per_page) {
    return ceil($total_items / $per_page);
}

/**
 * Obtenir l'URL actuelle
 */
function current_url() {
    return $_SERVER['REQUEST_URI'];
}

/**
 * Vérifier si on est sur une page spécifique
 */
function is_active_page($page) {
    return strpos(current_url(), $page) !== false;
}

/**
 * Convertir les retours à la ligne en <br>
 */
function nl2br_safe($text) {
    return nl2br(escape_html($text));
}

/**
 * Générer des étoiles pour une note
 */
function generate_stars($rating, $max = 5) {
    $full_stars = floor($rating);
    $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = $max - $full_stars - $half_star;
    
    $html = '';
    for ($i = 0; $i < $full_stars; $i++) {
        $html .= '⭐';
    }
    if ($half_star) {
        $html .= '⭐';
    }
    for ($i = 0; $i < $empty_stars; $i++) {
        $html .= '☆';
    }
    
    return $html;
}

/**
 * Debug - Afficher une variable (à utiliser en développement uniquement)
 */
function debug($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}

/**
 * Vérifier si c'est une requête AJAX
 */
function is_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * Envoyer une réponse JSON
 */
function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Obtenir l'adresse IP du client
 */
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Vérifier si l'utilisateur est sur mobile
 */
function is_mobile() {
    return preg_match("/(android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini)/i", 
                     $_SERVER['HTTP_USER_AGENT']);
}
?>
ENDOFFUNCTIONS