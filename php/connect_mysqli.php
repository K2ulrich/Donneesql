<?php
/**
 * connect_mysqli.php — Connexion à MySQL via MySQLi (orienté objet)
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_formations');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

try {
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($mysqli->connect_errno) {
        throw new Exception("Erreur de connexion MySQLi : " . $mysqli->connect_error);
    }
    
    $mysqli->set_charset(DB_CHARSET);
    
} catch (Exception $e) {
    error_log("[MySQLi] Erreur de connexion : " . $e->getMessage());
    die("❌ Erreur de connexion à la base de données.");
}

// ============================================
// EXEMPLES DE REQUÊTES PRÉPARÉES MySQLi
// ============================================

function mysqli_ajouter_apprenant($mysqli, $nom, $prenom, $email, $telephone = null, $date_naissance = null) {
    $sql = "INSERT INTO apprenants (nom, prenom, email, telephone, date_naissance) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        throw new Exception("Erreur de préparation : " . $mysqli->error);
    }
    
    $stmt->bind_param('sssss', $nom, $prenom, $email, $telephone, $date_naissance);
    $stmt->execute();
    
    $insert_id = $stmt->insert_id;
    $stmt->close();
    
    return $insert_id;
}

function mysqli_lister_apprenants($mysqli) {
    $sql = "SELECT id, nom, prenom, email, telephone, date_naissance, date_inscription 
            FROM apprenants 
            ORDER BY date_inscription DESC";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    
    $stmt->close();
    return $data;
}

function mysqli_trouver_apprenant($mysqli, $id) {
    $sql = "SELECT * FROM apprenants WHERE id = ? LIMIT 1";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    $stmt->close();
    return $data;
}

function mysqli_modifier_apprenant($mysqli, $id, $nom, $prenom, $telephone) {
    $sql = "UPDATE apprenants 
            SET nom = ?, prenom = ?, telephone = ? 
            WHERE id = ?";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('sssi', $nom, $prenom, $telephone, $id);
    $stmt->execute();
    
    $affected = $stmt->affected_rows;
    $stmt->close();
    
    return $affected;
}

function mysqli_supprimer_apprenant($mysqli, $id) {
    $sql = "DELETE FROM apprenants WHERE id = ?";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    $affected = $stmt->affected_rows;
    $stmt->close();
    
    return $affected;
}

function mysqli_sessions_formation($mysqli, $formation_id) {
    $sql = "SELECT 
                s.id,
                s.date_debut,
                s.date_fin,
                s.lieu,
                s.nombre_places,
                COUNT(CASE WHEN i.statut = 'confirmee' THEN 1 END) AS inscrits_confirmes
            FROM sessions s
            LEFT JOIN inscriptions i ON s.id = i.session_id
            WHERE s.formation_id = ?
            GROUP BY s.id, s.date_debut, s.date_fin, s.lieu, s.nombre_places
            ORDER BY s.date_debut";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $formation_id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);
    
    $stmt->close();
    return $data;
}

function mysqli_inscrire_avec_verification($mysqli, $apprenant_id, $session_id) {
    $mysqli->begin_transaction();
    
    try {
        $sql_check = "SELECT nombre_places FROM sessions WHERE id = ? FOR UPDATE";
        $stmt = $mysqli->prepare($sql_check);
        $stmt->bind_param('i', $session_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if (!$result) {
            throw new Exception("Session introuvable.");
        }
        
        $places = $result['nombre_places'];
        
        $sql_count = "SELECT COUNT(*) AS total FROM inscriptions 
                      WHERE session_id = ? AND statut = 'confirmee'";
        $stmt = $mysqli->prepare($sql_count);
        $stmt->bind_param('i', $session_id);
        $stmt->execute();
        $inscrits = $stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();
        
        if ($inscrits >= $places) {
            throw new Exception("Plus de places disponibles.");
        }
        
        $sql_dup = "SELECT id FROM inscriptions WHERE apprenant_id = ? AND session_id = ?";
        $stmt = $mysqli->prepare($sql_dup);
        $stmt->bind_param('ii', $apprenant_id, $session_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Déjà inscrit à cette session.");
        }
        $stmt->close();
        
        $sql_insert = "INSERT INTO inscriptions (apprenant_id, session_id, statut) VALUES (?, ?, 'en_attente')";
        $stmt = $mysqli->prepare($sql_insert);
        $stmt->bind_param('ii', $apprenant_id, $session_id);
        $stmt->execute();
        $stmt->close();
        
        $mysqli->commit();
        return true;
        
    } catch (Exception $e) {
        $mysqli->rollback();
        error_log("[MySQLi Transaction] " . $e->getMessage());
        return false;
    }
}