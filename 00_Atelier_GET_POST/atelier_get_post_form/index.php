<?php
/**
 * index.php — Page d'accueil de l'atelier GET/POST
 */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atelier GET/POST</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🎓 Atelier — Formulaire GET/POST</h1>
            <p class="hint">Cet atelier compare les méthodes GET et POST avec validation serveur complète.</p>
            <p>
                <a class="btn" href="form_get.php">📤 Version GET</a>
                <a class="btn secondary" href="form_post.php">📥 Version POST</a>
            </p>
            <p class="hint">
                <small>
                    <strong>GET</strong> : données visibles dans l'URL, idéal pour la recherche/filtrage.<br>
                    <strong>POST</strong> : données cachées dans le corps de la requête, recommandé pour les données sensibles.
                </small>
            </p>
        </div>
    </div>
</body>
</html>