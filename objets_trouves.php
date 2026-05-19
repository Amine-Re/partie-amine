<?php
require_once 'config/database.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM objets WHERE id = ? AND statut IN ('trouve', 'recupere')");
    $stmt->execute([$id]);
    header('Location: objets_trouves.php?message=supprime');
    exit;
}

if (isset($_GET['recupere'])) {
    $id = (int) $_GET['recupere'];
    $stmt = $pdo->prepare("UPDATE objets SET statut = 'recupere' WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: objets_trouves.php?message=recupere');
    exit;
}

$stmt = $pdo->query("SELECT * FROM objets WHERE statut IN ('trouve', 'recupere') ORDER BY date_objet DESC, id DESC");
$objets = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Objets trouves';
require_once 'includes/header.php';
?>

<section class="section-title">
    <h2>Objets trouves</h2>
    <a class="btn" href="ajouter_trouve.php">Declarer un objet trouve</a>
</section>

<?php if (isset($_GET['message'])): ?>
    <div class="message">Operation effectuee avec succes.</div>
<?php endif; ?>

<input class="search" type="text" id="recherche" placeholder="Rechercher par titre, type, lieu ou contact...">

<?php if (count($objets) === 0): ?>
    <p class="empty">Aucun objet trouve pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Type</th>
                <th>Lieu</th>
                <th>Date</th>
                <th>Contact</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($objets as $objet): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($objet['titre']); ?></strong><br>
                        <?php echo htmlspecialchars($objet['description']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($objet['type_objet']); ?></td>
                    <td><?php echo htmlspecialchars($objet['lieu']); ?></td>
                    <td><?php echo htmlspecialchars($objet['date_objet']); ?></td>
                    <td><?php echo htmlspecialchars($objet['contact']); ?></td>
                    <td><span class="statut"><?php echo htmlspecialchars($objet['statut']); ?></span></td>
                    <td>
                        <div class="actions">
                            <?php if ($objet['statut'] === 'trouve'): ?>
                                <a class="btn" href="ajouter_reclamation.php?objet_id=<?php echo $objet['id']; ?>">Reclamer</a>
                                <a class="btn btn-secondary" href="objets_trouves.php?recupere=<?php echo $objet['id']; ?>">Recupere</a>
                            <?php endif; ?>
                            <a class="btn btn-danger" href="objets_trouves.php?delete=<?php echo $objet['id']; ?>" onclick="return confirmerSuppression()">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
