<?php
/**
 * Exercice A2 — Récupération POST avec validation email
 */
$email   = trim($_POST['email']   ?? '');
$message = trim($_POST['message'] ?? '');

$erreurs = [];
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = "L'email est obligatoire et doit être au format valide (ex: nom@domaine.com).";
}

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultat POST</title>
    <style>
        :root { --bg:#0b1220; --panel:#0f1a2f; --text:#e9eefc; --ok:#1b5e20; --err:#b00020; --accent:#4cc3ff; --border:rgba(255,255,255,.12); --radius:12px; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:var(--bg); color:var(--text); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .card { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); padding:28px; width:100%; max-width:480px; }
        h1 { margin:0 0 18px 0; font-size:22px; }
        .alert { padding:12px; border-radius:10px; margin:14px 0; }
        .alert.ok { background:rgba(27,94,32,.18); border:1px solid rgba(27,94,32,.35); color:#a5d6a7; }
        .alert.error { background:rgba(176,0,32,.15); border:1px solid rgba(176,0,32,.35); color:#ef9a9a; }
        .kv { display:grid; grid-template-columns:120px 1fr; gap:10px; margin-top:14px; }
        .kv div { padding:8px; border-bottom:1px dashed rgba(255,255,255,.10); }
        .btn { display:inline-block; padding:10px 18px; border:0; border-radius:10px; background:var(--accent); color:#031019; font-weight:700; cursor:pointer; margin-top:14px; text-decoration:none; }
        .hint { color:#b6c2e2; font-size:13px; margin-top:14px; }
        ul { margin:6px 0; padding-left:18px; }
        li { margin:4px 0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Résultat POST</h1>
        
        <?php if (!empty($erreurs)): ?>
            <div class="alert error">
                <strong>❌ Erreur(s) détectée(s) :</strong>
                <ul>
                    <?php foreach ($erreurs as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="post_form.php" class="btn">Retour au formulaire</a>
            
        <?php else: ?>
            <div class="alert ok">✅ Données valides</div>
            <div class="kv">
                <div><strong>Email</strong></div>
                <div><?= e($email) ?></div>
                <div><strong>Message</strong></div>
                <div><?= nl2br(e($message), false) ?></div>
            </div>
            <p class="hint">🔒 Protection XSS active + nl2br() pour les retours à la ligne.</p>
            <a href="post_form.php" class="btn">Nouveau test</a>
        <?php endif; ?>
    </div>
</body>
</html>