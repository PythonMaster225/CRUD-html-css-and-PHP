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

       $id = $_GET['id'];
       // Charger les données de l'employé
       $sql = $conn->prepare("SELECT * FROM employe WHERE id = :id");
       $sql->bindParam(":id", $id);
       $sql->execute();
       $employe = $sql->fetch();

       if(isset($_POST["button"])){
           $nom = $_POST["nom"];
           $prenom = $_POST["prenom"];
           $age = $_POST["age"];
           $id = $_POST["id"]; // Récupérer l'id du champ caché

           if(!empty($nom) && !empty($prenom) && !empty($age)){
             try{
                $sql= $conn-> prepare("UPDATE employe set 
                nom =:nom, prenom = :prenom, age = :age where id = :id");

                $sql-> bindParam(":nom",$nom);
                $sql-> bindParam(":prenom",$prenom);
                $sql-> bindParam(":age",$age);
                $sql-> bindParam(":id",$id); // Lier l'id
                $sql->execute();
                echo"Modification réussite";
                header("location: index.php");
                exit;
             }catch(PDOException $e){
                echo"Erreur lors de la modification".$e->getMessage();
             }
           }else{
             $message="Veuillez remplir tout les champs";
           }
       }
    ?>

    <div class="form">

        <a href="index.php" class="back_btn"> <img src="images/back.png" >Retour</a>
        <h2>Modifier l'employé:</h2>
        <p class="erreur_message">
            Veuillez remplir tous les champs!
        </p>

        <form action="" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($employe['id']) ?>">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>">

            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($employe['prenom']) ?>">

            <label>âge</label>
            <input type="number" name="age" value="<?= htmlspecialchars($employe['age']) ?>">

            <input type="submit" value="Modifier" name="button">
        </form>
    </div>
</body>
</html>