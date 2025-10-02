<?php
require("connexion.php");

$sql = $conn->query("SELECT * FROM employe");
$employes = $sql->fetchAll();//transforme le résultat en tableau PHP contenant toutes les lignes.
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion des employés</title>
</head>
<body>
    <div class="container">
        <a href="ajouter.php" class="Btn_add"> <img src="images/plus.png">Ajouter </a>
        
        <table>
            <tr id="items">
                <th>Nom</th>
                <th>Prénom</th>
                <th>Age</th>
                <th>Modifier</th>
                <th>Supprimer</th>
            </tr>
            <?php foreach($employes as $employe): ?>
            <tr>
                <td><?= htmlspecialchars($employe['nom']) ?></td>
                <td><?= htmlspecialchars($employe['prenom']) ?></td>
                <td><?= htmlspecialchars($employe['age']) ?> ans</td>
                <td><a href="modifier.php?id=<?= $employe['id'] ?>"> <img src="images/pen.png" alt=""> </a></td>
                <td><a href="supprimer.php?id=<?= $employe['id'] ?>"> <img src="images/trash.png"> </a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>