<?php

if (isset($_POST['numRoche'])){
  if (strcmp($_POST['numRoche'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
  }
} else if(isset($_POST['numMineral'])){
  if(strcmp($_POST['numMineral'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
  }
} else if(isset($_POST['numFossile'])){
  if(strcmp($_POST['numFossile'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
    }
}


include("../../config/connexion_lithotheque.php");
include("../../config/header.php");

if(isset($_POST['numRoche'])){
  $numRoche = $_POST['numRoche'];
  $nomRoche = $_POST['nomRoche'];
  $famille = $_POST['famille'];
  $gisement = $_POST['gisement'];
  $salle = $_POST['salle'];
  $meuble = $_POST['meuble'];
  $tiroir = $_POST['tiroir'];
  $sousFamille = $_POST['sousFamille'];
  $commentaire = $_POST['commentaire'];

  //Ajout d'une nouvelle roche
  $insertRoche = $db -> prepare('INSERT INTO roche(numRoche, nomRoche, famille, gisement, salle, meuble, tiroir, sousFamille, commentaire)
                                 VALUES (:numRoche, :nomRoche, :famille, :gisement, :salle, :meuble, :tiroir, :sousFamille, :commentaire)');
  $insertRoche -> execute(['numRoche' => $numRoche,
                            'nomRoche' => $nomRoche,
                            'famille' => $famille,
                            'gisement' => $gisement,
                            'salle' => $salle,
                            'meuble' => $meuble,
                            'tiroir' => $tiroir,
                            'sousFamille' => $sousFamille,
                            'commentaire' => $commentaire]);

} else if(isset($_POST['numMineral'])){
  $numMineral = $_POST['numMineral'];
  $nomMineral = $_POST['nomMineral'];
  $famille = $_POST['famille'];
  $sousFamille = $_POST['sousFamille'];
  $gisement = $_POST['gisement'];
  $salle = $_POST['salle'];
  $meuble = $_POST['meuble'];
  $tiroir = $_POST['tiroir'];
  $commentaire = $_POST['commentaire'];

  //Ajout d'un nouveeau mineral
  $insertMineral = $db -> prepare('INSERT INTO mineral(numMineral, nomMineral, famille, sousFamille, gisement, salle, meuble, tiroir, commentaire)
                                   VALUES (:numMineral, :nomMineral, :famille, :sousFamille, :gisement, :salle, :meuble, :tiroir, :commentaire)');
  $insertMineral -> execute(['numMineral' => $numMineral,
                            'nomMineral' => $nomMineral,
                            'famille' => $famille,
                            'sousFamille' => $sousFamille,
                            'gisement' => $gisement,
                            'salle' => $salle,
                            'meuble' => $meuble,
                            'tiroir' => $tiroir,
                            'commentaire' => $commentaire]);

} else if(isset($_POST['numFossile'])){
  $numFossile = $_POST['numFossile'];
  $embranchement = $_POST['embranchement'];
  $ordre = $_POST['ordre'];
  $classe = $_POST['classe'];
  $famille = $_POST['famille'];
  $nomFossile = $_POST['nomFossile'];
  $gisement = $_POST['gisement'];
  $salle = $_POST['salle'];
  $meuble = $_POST['meuble'];
  $tiroir = $_POST['tiroir'];
  $age = $_POST['age'];
  $commentaire = $_POST['commentaire'];

  //Ajout d'un nouveeau fossile
  $insertFossile = $db -> prepare('INSERT INTO fossile(numFossile, embranchement, ordre, classe, famille, nomFossile, gisement, salle, meuble, tiroir, age, commentaire)
                                   VALUES (:numFossile, :embranchement, :ordre, :classe, :famille, :nomFossile, :gisement, :salle, :meuble, :tiroir, :age, :commentaire)');
  $insertFossile -> execute(['numFossile' => $numFossile,
                            'embranchement' => $embranchement,
                            'ordre' => $ordre,
                            'classe' => $classe,
                            'famille' => $famille,
                            'nomFossile' => $nomFossile,
                            'gisement' => $gisement,
                            'salle' => $salle,
                            'meuble' => $meuble,
                            'tiroir' => $tiroir,
                            'age' => $age,
                            'commentaire' => $commentaire]);
}
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Ajout d'Echantillon</title>
    <link rel="stylesheet" type="text/css" href="../../config/style.css"/>
  </head>
  <body>
    <h1>Echantillon ajouté</h1>
    <a href='index.php'>Retour à la liste</a>
  </body>
</html>
