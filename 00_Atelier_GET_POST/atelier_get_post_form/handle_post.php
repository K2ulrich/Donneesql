<?php
/**
 * handle_post.php — Traitement du formulaire POST avec validation serveur complète
 */
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$nom     = trim($_POST['nom']     ?? '');
$email   = trim($_POST['email']   ?? '');
$age     = trim($_POST['age']     ?? '');
$niveau  = trim($_POST['niveau']  ?? '');
$ville   = trim($_POST['ville']   ?? '');
$message = trim($_POST['message'] ?? '');
$cgu     = isset($_POST['cgu']);

$erreurs = [];

if ($nom === '' || mb_strlen($nom) < 5 || mb_strlen($nom) > 30) {
    $erreurs['nom'] = 'Nom invalide (5 à 30 caractères requis).';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs['email'] = 'Email invalide (format attendu : nom@domaine.com).';
}
if ($age === '' || !ctype_digit($age) || (int)$age < 10 || (int)$age > 99) {
    $erreurs['age'] = 'Âge invalide (valeur numérique entre 10 et 99 requise).';
}
$nivOK = ['debutant', 'intermediaire', 'avance'];
if ($niveau === '' || !in_array($niveau, $nivOK, true)) {
    $erreurs['niveau'] = 'Niveau invalide (choisir parmi : Débutant, Intermédiaire, Avancé).';
}
if ($ville === '' || mb_strlen($ville) < 2 || mb_strlen($ville) > 40) {
    $erreurs['ville'] = 'Ville invalide (2 à 40 caractères requis).';
}
if (!$cgu) {
    $erreurs['cgu'] = 'Vous devez accepter les conditions générales d\'utilisation.';
}
if ($message !== '' && mb_strlen($message) < 10) {
    $erreurs['message'] = 'Message trop court (minimum 10 caractères si renseigné).';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultat POST</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📥 Résultat (POST)</h1>
            
            <?php if (!empty($erreurs)): ?>
                <div class="alert error">
                    <strong>❌ Erreurs détectées :</strong>
                    <ul>
                        <?php foreach ($erreurs as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <p><a class="btn" href="form_post.php">⬅ Retour au formulaire</a></p>
                
            <?php else: ?>
                <div class="alert ok">✅ Données valides — aucune erreur détectée.</div>
                <div class="kv">
                    <div><strong>Nom complet</strong></div><div><?= e($nom) ?></div>
                    <div><strong>Email</strong></div><div><?= e($email) ?></div>
                    <div><strong>Âge</strong></div><div><?= e($age) ?> ans</div>
                    <div><strong>Niveau</strong></div><div><?= e(ucfirst($niveau)) ?></div>
                    <div><strong>Ville</strong></div><div><?= e($ville) ?></div>
                    <div><strong>Message</strong></div><div><?= $message !== '' ? nl2br(e($message), false) : '<em style="color:#b6c2e2;">(non renseigné)</em>' ?></div>
                    <div><strong>CGU</strong></div><div>✅ Acceptées</div>
                </div>
                <p class="hint"><small>💡 Remarque : en POST, les données ne sont pas visibles dans l'URL.</small></p>
                <p>
                    <a class="btn" href="form_post.php">🔄 Nouveau test</a>
                    <a class="btn secondary" href="index.php">🏠 Accueil</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>