<?php

if (isset($_POST['idGeo'])){
  if (strcmp($_POST['idGeo'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
  }
} else if(isset($_POST['idTopo'])){
  if(strcmp($_POST['idTopo'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
  }
} else if(isset($_POST['numCarte'])){
  if(strcmp($_POST['numCarte'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
    }
} else if(isset($_POST['idAutre'])){
  if(strcmp($_POST['idAutre'],"") == 0){
    echo("Il faut un numero d'echantillon pour ajouter un nouvel echantillon.");
    exit;
  }
}

include("../../config/connexion_cartotheque.php");
include("../../config/header.php");

if(isset($_POST['idGeo'])){
  $idGeo = $_POST['idGeo'];
  $meuble = $_POST['meuble'];
  $tiroir = $_POST['tiroir'];
  $nomGeo = $_POST['nomGeo'];
  $echelle = $_POST['echelle'];
  $edition = $_POST['edition'];
  $quantite = $_POST['quantite'];

  //Ajout d'une nouvelle carte geo
  $insertGeo = $db -> prepare('INSERT INTO geologique(idGeo, meuble, tiroir, nomGeo, echelle, edition, quantite)
                               VALUES (:idGeo, :meuble, :tiroir, :nomGeo, :echelle, :edition, :quantite)');
  $insertGeo -> execute(['idGeo' => $idGeo,
                            'meuble' => $meuble,
                            'tiroir' => $tiroir,
                            'nomGeo' => $nomGeo,
                            'echelle' => $echelle,
                            'edition' => $edition,
                            'quantite' => $quantite]);

} else if(isset($_POST['idTopo'])){
  $idTopo = $_POST['idTopo'];
  $nomTopo = $_POST['nomTopo'];
  $echelle = $_POST['echelle'];
  $quantite = $_POST['quantite'];
  $remarque = $_POST['remarque'];

  //Ajout d'une nouvelle carte topo
  $insertTopo = $db -> prepare('INSERT INTO topographique(idTopo, nomTopo, echelle, quantite, remarque)
                                VALUES (:idTopo, :nomTopo, :echelle, :quantite, :remarque)');
  $insertTopo -> execute(['idTopo' => $idTopo,
                            'nomTopo' => $nomTopo,
                            'echelle' => $echelle,
                            'quantite' => $quantite,
                            'remarque' => $remarque]);

} else if(isset($_POST['numCarte'])){
  $nomCarte = $_POST['nomCarte'];
  $numCarte = $_POST['numCarte'];
  $edition = $_POST['edition'];
  $exemplaire = $_POST['exemplaire'];
  $emprunteur = $_POST['emprunteur'];
  $commentaire = $_POST['commentaire'];

  //Ajout d'une nouvelle carte geo plie
  $insertCarto = $db -> prepare('INSERT INTO geo_plie_armoire_fond(nomCarte, numCarte, edition, exemplaire, emprunteur, commentaire)
                                 VALUES (:nomCarte, :numCarte, :edition, :exemplaire, :emprunteur, :commentaire)');
  $insertCarto -> execute(['nomCarte' => $nomCarte,
                            'numCarte' => $numCarte,
                            'edition' => $edition,
                            'exemplaire' => $exemplaire,
                            'emprunteur' => $emprunteur,
                            'commentaire' => $commentaire]);

} else if(isset($_POST['idAutre'])){
  $idAutre = $_POST['idAutre'];
  $nom = $_POST['nom'];

  //Ajout d'une nouvelle autre carte
  $insertAutre = $db -> prepare('INSERT INTO autre(idAutre, nom)
                                 VALUES (:idAutre, :nom)');
  $insertAutre -> execute(['idAutre' => $idAutre,
                            'nom' => $nom]);
}
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Ajout de Carte</title>
  </head>
  <body>
    <h1>Carte recu</h1>
    <a href='index.php'>Retour à la liste</a>
  </body>
</html>
