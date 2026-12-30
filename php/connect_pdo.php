<?php
/**
 * connect_pdo.php — Connexion à MySQL via PDO
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_formations');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    error_log("[PDO] Erreur de connexion : " . $e->getMessage());
    die("❌ Erreur de connexion à la base de données.");
}

// ============================================
// EXEMPLES DE REQUÊTES PRÉPARÉES PDO
// ============================================

function pdo_ajouter_apprenant($pdo, $nom, $prenom, $email, $telephone = null, $date_naissance = null) {
    $sql = "INSERT INTO apprenants (nom, prenom, email, telephone, date_naissance) 
            VALUES (:nom, :prenom, :email, :telephone, :date_naissance)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom'           => $nom,
        ':prenom'        => $prenom,
        ':email'         => $email,
        ':telephone'     => $telephone,
        ':date_naissance'=> $date_naissance
    ]);
    
    return $pdo->lastInsertId();
}

function pdo_lister_apprenants($pdo) {
    $sql = "SELECT id, nom, prenom, email, telephone, date_naissance, date_inscription 
            FROM apprenants 
            ORDER BY date_inscription DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll();
}

function pdo_trouver_apprenant_par_email($pdo, $email) {
    $sql = "SELECT * FROM apprenants WHERE email = :email LIMIT 1";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    
    return $stmt->fetch();
}

function pdo_modifier_apprenant($pdo, $id, $nom, $prenom, $telephone) {
    $sql = "UPDATE apprenants 
            SET nom = :nom, prenom = :prenom, telephone = :telephone 
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':nom',       $nom,       PDO::PARAM_STR);
    $stmt->bindValue(':prenom',    $prenom,    PDO::PARAM_STR);
    $stmt->bindValue(':telephone', $telephone, PDO::PARAM_STR);
    $stmt->bindValue(':id',        $id,        PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->rowCount();
}

function pdo_supprimer_apprenant($pdo, $id) {
    $sql = "DELETE FROM apprenants WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->rowCount();
}

function pdo_inscriptions_apprenant($pdo, $apprenant_id) {
    $sql = "SELECT 
                f.titre AS formation,
                f.niveau,
                s.date_debut,
                s.date_fin,
                s.lieu,
                i.statut,
                i.note_finale
            FROM inscriptions i
            JOIN sessions s ON i.session_id = s.id
            JOIN formations f ON s.formation_id = f.id
            WHERE i.apprenant_id = :apprenant_id
            ORDER BY s.date_debut DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':apprenant_id', $apprenant_id, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetchAll();
}

function pdo_verifier_places_disponibles($pdo, $session_id) {
    $sql = "SELECT 
                s.nombre_places,
                COUNT(CASE WHEN i.statut = 'confirmee' THEN 1 END) AS inscrits
            FROM sessions s
            LEFT JOIN inscriptions i ON s.id = i.session_id
            WHERE s.id = :session_id
            GROUP BY s.id, s.nombre_places";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetch();
    if (!$result) return false;
    
    return ($result['inscrits'] < $result['nombre_places']);
}