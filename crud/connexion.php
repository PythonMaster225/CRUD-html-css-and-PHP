<?php
   //connexion à la base de données
   $host="localhost";
   $user="root";
   $pwd="";
   $db="entreprise";
    
   try{
    $conn = new PDO("mysql:host=$host;dbname=$db",$user,$pwd);
    $conn-> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    //echo"Connexion réussite";
   }catch(PDOException $e){
      echo"Erreur de connexion" .$e-> getMessage();
   }
?>