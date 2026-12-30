<?php
/**
 * Exercice A1 — Récupération et affichage sécurisé des données GET
 */
$nom   = trim($_GET['nom']   ?? '');
$ville = trim($_GET['ville'] ?? '');

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultat GET</title>
    <style>
        :root { --bg:#0b1220; --panel:#0f1a2f; --text:#e9eefc; --ok:#1b5e20; --accent:#4cc3ff; --border:rgba(255,255,255,.12); --radius:12px; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:var(--bg); color:var(--text); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .card { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); padding:28px; width:100%; max-width:480px; }
        h1 { margin:0 0 18px 0; font-size:22px; }
        .alert { padding:12px; border-radius:10px; background:rgba(27,94,32,.18); border:1px solid rgba(27,94,32,.35); margin:14px 0; }
        .kv { display:grid; grid-template-columns:120px 1fr; gap:10px; margin-top:14px; }
        .kv div { padding:8px; border-bottom:1px dashed rgba(255,255,255,.10); }
        .btn { display:inline-block; padding:10px 18px; border:0; border-radius:10px; background:var(--accent); color:#031019; font-weight:700; cursor:pointer; margin-top:14px; text-decoration:none; }
        .hint { color:#b6c2e2; font-size:13px; margin-top:14px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Résultat GET</h1>
        <div class="alert">✅ Données reçues avec succès</div>
        <div class="kv">
            <div><strong>Nom</strong></div>
            <div><?= e($nom) ?></div>
            <div><strong>Ville</strong></div>
            <div><?= e($ville) ?></div>
        </div>
        <p class="hint">🔒 Protection XSS active : htmlspecialchars() appliqué sur chaque affichage.</p>
        <a href="get_form.php" class="btn">Nouveau test</a>
    </div>
</body>
</html>