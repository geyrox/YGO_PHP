<?php
$titrePage = "Liste des Cartes";

$cartes = [
    [
        'nom' => 'Alien Mars',
        'type' => "Effect Monster",
        'attribut' => "FIRE"
    ],
    [
        'nom' => 'Magicien des ténèbres',
        'type' => "Monster",
        'attribut' => "DRAK"
    ],
    [
        'nom' => 'Alector',
        'type' => "Monstre",
        'attribut' => "LIGHT"
    ]
];

require __DIR__ . '/../includes/header.php';
?>

<?php foreach ($cartes as $carte) { ?>

    <h2><?= $carte['nom'] ?></h2>
    <p>Type : <?= $carte['type'] ?></p>

    <?php if ($carte['type'] == "Monster") { ?>
        <p>Monstre Normal</p>
    <?php } else { ?>
        <p>Monstre a Effect</p>
    <?php } ?>

<?php } ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>