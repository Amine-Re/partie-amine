<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO objets (titre, description, type_objet, lieu, date_objet, contact, statut) VALUES (?, ?, ?, ?, ?, ?, 'trouve')");
    $stmt->execute([
        $_POST['titre'],
        $_POST['description'],
        $_POST['type_objet'],
        $_POST['lieu'],
        $_POST['date_objet'],
        $_POST['contact']
    ]);

    header('Location: objets_trouves.php?message=ajoute');
    exit;
}

$pageTitle = 'Declarer un objet trouve';
require_once 'includes/header.php';
?>

<section class="section-title">
    <h2>Declarer un objet trouve</h2>
    <a class="btn btn-secondary" href="objets_trouves.php">Retour a la liste</a>
</section>

<div class="card">
    <form method="POST" onsubmit="return validerObjet()">
        <div class="form-grid">
            <label>
                Titre de l'objet *
                <input type="text" id="titre" name="titre" placeholder="Ex: Carte etudiant">
            </label>

            <label>
                Type *
                <select id="type_objet" name="type_objet">
                    <option value="">Choisir un type</option>
                    <option>Electronique</option>
                    <option>Document</option>
                    <option>Vetement</option>
                    <option>Accessoire</option>
                    <option>Autre</option>
                </select>
            </label>

            <label>
                Lieu trouve *
                <input type="text" id="lieu" name="lieu" placeholder="Ex: Cafeteria">
            </label>

            <label>
                Date *
                <input type="date" id="date_objet" name="date_objet">
            </label>

            <label>
                Contact *
                <input type="text" id="contact" name="contact" placeholder="Email ou telephone">
            </label>
        </div>

        <label>
            Description
            <textarea name="description" placeholder="Details utiles pour reconnaitre l'objet"></textarea>
        </label>

        <button class="btn" type="submit">Enregistrer</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
