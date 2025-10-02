<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter</title>
</head>
<body>

<?php
require("connexion.php");

if(isset($_POST["button"])){//si  le bouton du formulaire a bien été cliqué alors effectuer le traitement
    $nom = $_POST["nom"];
    $prenom =$_POST["prenom"];
    $age = $_POST["age"];

    if(!empty($nom) && !empty($prenom) && !empty($age)){//Si les champs ne sont pas vides alors executer le traitement sinon message d'erreur
        try {
            $sql = $conn->prepare("INSERT INTO employe (nom, prenom, age) 
                                   VALUES (:nom, :prenom, :age)");

            $sql->bindParam(":nom", $nom);
            $sql->bindParam(":prenom", $prenom);
            $sql->bindParam(":age", $age);

            $sql->execute();
            echo "Enregistrement effectué";
            header("location: index.php");
        } catch(PDOException $e) {
            echo "Echec d'enregistrement : " . $e->getMessage();
        }
    } else {
        echo "Veuillez remplir tous les champs";
    }
}
?>

    <div class="form">

        <a href="index.php" class="back_btn"> <img src="images/back.png" >Retour</a>
        <h2>Ajouter un employé</h2>
        

        <form action="" method="post">
            <label>Nom</label>
            <input type="text" name="nom">

            <label>Prénom</label>
            <input type="text" name="prenom">

            <label>âge</label>
            <input type="number" name="age">

            <input type="submit" value="Ajouter" name="button">
        </form>
    </div>
</body>
</html>