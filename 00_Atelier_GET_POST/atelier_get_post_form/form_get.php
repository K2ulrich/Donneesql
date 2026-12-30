<?php
/**
 * form_get.php — Formulaire complet en méthode GET
 */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire GET</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Formulaire (GET)</h1>
            <p class="hint">Les données seront visibles dans l'URL (query string).</p>
            
            <form action="handle_get.php" method="get">
                <div class="row">
                    <div>
                        <label for="nom">Nom complet *</label>
                        <input id="nom" name="nom" type="text" placeholder="Ex : Amine Ben Ali" value="<?= isset($_GET['nom']) ? htmlspecialchars($_GET['nom'], ENT_QUOTES, 'UTF-8') : '' ?>">
                    </div>
                    <div>
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="text" placeholder="Ex : amine@mail.com" value="<?= isset($_GET['email']) ? htmlspecialchars($_GET['email'], ENT_QUOTES, 'UTF-8') : '' ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div>
                        <label for="age">Âge *</label>
                        <input id="age" name="age" type="number" min="10" max="99" placeholder="Ex : 22" value="<?= isset($_GET['age']) ? htmlspecialchars($_GET['age'], ENT_QUOTES, 'UTF-8') : '' ?>">
                    </div>
                    <div>
                        <label for="niveau">Niveau *</label>
                        <select id="niveau" name="niveau">
                            <option value="">-- Choisir --</option>
                            <option value="debutant" <?= (isset($_GET['niveau']) && $_GET['niveau'] === 'debutant') ? 'selected' : '' ?>>Débutant</option>
                            <option value="intermediaire" <?= (isset($_GET['niveau']) && $_GET['niveau'] === 'intermediaire') ? 'selected' : '' ?>>Intermédiaire</option>
                            <option value="avance" <?= (isset($_GET['niveau']) && $_GET['niveau'] === 'avance') ? 'selected' : '' ?>>Avancé</option>
                        </select>
                    </div>
                </div>
                
                <label for="ville">Ville (liste modifiable) *</label>
                <input id="ville" name="ville" list="villes" placeholder="Commencez à taper..." value="<?= isset($_GET['ville']) ? htmlspecialchars($_GET['ville'], ENT_QUOTES, 'UTF-8') : '' ?>">
                <datalist id="villes">
                    <option value="Tunis"></option>
                    <option value="Sfax"></option>
                    <option value="Sousse"></option>
                    <option value="Bizerte"></option>
                    <option value="Gabès"></option>
                    <option value="Nabeul"></option>
                </datalist>
                
                <label for="message">Message (optionnel)</label>
                <textarea id="message" name="message" placeholder="Votre message (min. 10 caractères si renseigné)..."><?= isset($_GET['message']) ? htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>
                
                <label>
                    <input type="checkbox" name="cgu" value="1" <?= (isset($_GET['cgu']) && $_GET['cgu'] === '1') ? 'checked' : '' ?>>
                    J'accepte les conditions générales d'utilisation *
                </label>
                
                <button class="btn" type="submit">📤 Envoyer (GET)</button>
                <a class="btn secondary" href="index.php">⬅ Retour</a>
            </form>
        </div>
    </div>
</body>
</html>