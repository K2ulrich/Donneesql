<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire GET</title>
    <style>
        :root { --bg:#0b1220; --panel:#0f1a2f; --text:#e9eefc; --accent:#4cc3ff; --border:rgba(255,255,255,.12); --radius:12px; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:var(--bg); color:var(--text); display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .card { background:var(--panel); border:1px solid var(--border); border-radius:var(--radius); padding:28px; width:100%; max-width:420px; }
        h1 { margin:0 0 18px 0; font-size:22px; }
        label { display:block; margin:14px 0 6px; font-size:14px; }
        input { width:100%; padding:10px; border-radius:10px; border:1px solid var(--border); background:#0b162a; color:var(--text); }
        .btn { display:inline-block; padding:10px 18px; border:0; border-radius:10px; background:var(--accent); color:#031019; font-weight:700; cursor:pointer; margin-top:14px; }
        .hint { color:#b6c2e2; font-size:13px; margin-bottom:8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Exercice A1 — Formulaire GET</h1>
        <p class="hint">Les données seront visibles dans l'URL.</p>
        <form action="get_result.php" method="get">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
            
            <label for="ville">Ville :</label>
            <input type="text" id="ville" name="ville" placeholder="Votre ville" required>
            
            <button type="submit" class="btn">Envoyer</button>
        </form>
    </div>
</body>
</html>