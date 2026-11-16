<?php
$titrePage = "Liste des Cartes";

$cartes = [
    [
        'id' => 1,
        'nom' => 'Alien Mars',
        'type' => "Effect Monster",
        'attribut' => "FIRE"
    ],
    [
        'id' => 2,
        'nom' => 'Magicien des ténèbres',
        'type' => "Monster",
        'attribut' => "DRAK"
    ],
    [
        'id' => 3,
        'nom' => 'Alector',
        'type' => "Monstre",
        'attribut' => "LIGHT"
    ]
];

require __DIR__ . '/../includes/header.php';
?>

<br>
<br>

<hr>

<table>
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



    <td><a href="detailCarte.php?id=<?= $carte['id'] ?>">Voir le détail</a></td>
</tr>
    
<?php } ?>
</table>
<hr>
<?php require __DIR__ . '/../includes/footer.php'; ?>