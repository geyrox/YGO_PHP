<?php
$titrePage = 'Détail de Carte';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

require_once __DIR__ . '/../src/donnees.php';

require_once __DIR__ . '/../src/fonctions.php';

$element = null;

if ($id !== false && $id !== null && $id > 0) {
    $element = rechercherParId($cartes, $id);
}

require __DIR__ . '/../includes/header.php';
?>

<hr>
<h2> Fiche détaillée </h2>
<main class="fiche-carte">
    <?php if ($element === null): ?>
        <p>Élément introuvable.</p>
    <?php else: ?>
        <section class="carte-carte">
            <h1><?= htmlspecialchars($element['nom']) ?></h1>
            <p>Type : <?= htmlspecialchars($element['type']) ?></p>
            <p>Attribut : <?= $element['attribut'] ?></p>
        </section>
    <?php endif; ?>
    <p><a href="listeCartes.php">Retour à la liste</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php';
?>