<?php
/**
 * form_post.php — Formulaire complet en méthode POST
 */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire POST</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Formulaire (POST)</h1>
            <p class="hint">Les données ne sont pas visibles dans l'URL.</p>
            
            <form action="handle_post.php" method="post">
                <div class="row">
                    <div>
                        <label for="nom">Nom complet *</label>
                        <input id="nom" name="nom" type="text" placeholder="Ex : Amine Ben Ali">
                    </div>
                    <div>
                        <label for="email">Email *</label>
                        <input id="email" name="email" type="text" placeholder="Ex : amine@mail.com">
                    </div>
                </div>
                
                <div class="row">
                    <div>
                        <label for="age">Âge *</label>
                        <input id="age" name="age" type="number" min="10" max="99" placeholder="Ex : 22">
                    </div>
                    <div>
                        <label for="niveau">Niveau *</label>
                        <select id="niveau" name="niveau">
                            <option value="">-- Choisir --</option>
                            <option value="debutant">Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="avance">Avancé</option>
                        </select>
                    </div>
                </div>
                
                <label for="ville">Ville (liste modifiable) *</label>
                <input id="ville" name="ville" list="villes" placeholder="Commencez à taper...">
                <datalist id="villes">
                    <option value="Tunis"></option>
                    <option value="Sfax"></option>
                    <option value="Sousse"></option>
                    <option value="Bizerte"></option>
                    <option value="Gabès"></option>
                    <option value="Nabeul"></option>
                </datalist>
                
                <label for="message">Message (optionnel)</label>
                <textarea id="message" name="message" placeholder="Votre message (min. 10 caractères si renseigné)..."></textarea>
                
                <label>
                    <input type="checkbox" name="cgu" value="1">
                    J'accepte les conditions générales d'utilisation *
                </label>
                
                <button class="btn" type="submit">📥 Envoyer (POST)</button>
                <a class="btn secondary" href="index.php">⬅ Retour</a>
            </form>
        </div>
    </div>
</body>
</html>