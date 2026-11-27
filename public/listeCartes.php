<?php
$titrePage = "Liste des Cartes";

require_once __DIR__ . '/../src/donnees.php';
require __DIR__ . '/../includes/header.php';
?>

<br>
<br>

<hr>

<table class="tableau-cartes">
    <tr>
        <th>Nom</th><th>Type</th><th>Attribut</th><th>Détail</th>
</tr>
        <?php foreach ($cartes as $carte) { ?>
<tr>
    <td>
    <h2><?= $carte['nom'] ?></h2>
    </td>

    <td>
    <p><?= $carte['type'] ?></p>
    </td>

    <td>
    <p><?= $carte['attribut'] ?></p>
    </td>



    <td><a href="detailCartes.php?id=<?= $carte['id'] ?>">Voir le détail</a></td>
</tr>
    
<?php } ?>
</table>
<hr>


<?php require __DIR__ . '/../includes/footer.php'; ?>