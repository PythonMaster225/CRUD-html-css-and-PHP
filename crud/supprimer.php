<?php
  require("connexion.php");
   
  //recupérer l'id dans le lien
  $id= $_GET['id'];
  //requête de suppression
  try{
    $sql= $conn-> prepare("DELETE from employe where id=:id");
    $sql->bindParam(":id",$id);
    $sql->execute();
    echo "Suppression effectuée";
    header("location:index.php");
    exit;
  }catch(PDOException $e){
    $message="Erreur lors de la suppression";
  }
?>