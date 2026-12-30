<?php
/**
 * index.php — Page d'accueil principale du projet
 * Redirige vers les différentes parties du projet
 */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activité n°4 — Données MySQL</title>
    <style>
        :root { --bg:#0b1220; --panel:#0f1a2f; --text:#e9eefc; --accent:#4cc3ff; --border:rgba(255,255,255,.12); --radius:12px; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:var(--bg); color:var(--text); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .container { max-width:700px; width:100%; padding:20px; }
        .card { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); padding:28px; margin:16px 0; }
        h1 { margin:0 0 18px 0; font-size:24px; color:var(--accent); }
        h2 { margin:20px 0 10px 0; font-size:18px; color:#e9eefc; }
        .btn { display:block; padding:12px 18px; border:0; border-radius:10px; background:var(--accent); color:#031019; font-weight:700; cursor:pointer; text-decoration:none; margin:8px 0; text-align:center; }
        .btn.secondary { background:transparent; color:var(--text); border:1px solid var(--border); }
        .hint { color:#b6c2e2; font-size:13px; margin:8px 0; }
        ul { margin:10px 0; padding-left:20px; }
        li { margin:6px 0; }
        code { background:#0b162a; padding:2px 6px; border-radius:4px; color:#4cc3ff; font-size:12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🎓 Activité n°4 — Données MySQL</h1>
            <p class="hint">Konan Ulrich — Développement Web Niveau Intermédiaire</p>
        </div>
        
        <div class="card">
            <h2>📁 Volet A — Atelier GET/POST</h2>
            <a class="btn" href="00_Atelier_GET_POST/get_form.php">🔗 Formulaire GET simple (A1)</a>
            <a class="btn" href="00_Atelier_GET_POST/post_form.php">🔗 Formulaire POST simple (A2)</a>
            <a class="btn" href="00_Atelier_GET_POST/atelier_get_post_form/">🔗 Formulaire complet GET/POST (A3)</a>
        </div>
        
        <div class="card">
            <h2>📁 Volet B — Connexions PHP</h2>
            <a class="btn" href="php/connect_pdo.php">🔗 Test Connexion PDO</a>
            <a class="btn" href="php/connect_mysqli.php">🔗 Test Connexion MySQLi</a>
        </div>
        
        <div class="card">
            <h