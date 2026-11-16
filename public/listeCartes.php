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
<th>Cartes</th>
<hr>
<?php foreach ($cartes as $carte) { ?>

    <td>
    <h2><?= $carte['nom'] ?></h2>
    </td>

    <td>
    <p>Type : <?= $carte['type'] ?></p>
    </td>

    <td>
    <?php if ($carte['type'] == "Monster") { ?>
        <p>Monstre Normal</p>
    <?php } else { ?>
        <p>Monstre a Effect</p>
    <?php } ?>
    </td>



    <td><a href="detailCarte.php?id=<?= $carte['id'] ?>">Voir le détail</a></td>

    <hr>
<?php } ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>