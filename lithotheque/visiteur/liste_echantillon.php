<?php
session_start();

include("../../config/connexion_lithotheque.php");
include("../../config/header.php");

if(isset($_POST['retirer_selection'])){
  if(isset($_POST["roche"])){
    $_SESSION["listeR"] = array_diff($_SESSION["listeR"], $_POST["roche"]);
    sort($_SESSION["listeR"]);
  } else if(isset($_POST["mineral"])){
    $_SESSION["listeM"] = array_diff($_SESSION["listeM"], $_POST["mineral"]);
    sort($_SESSION["listeM"]);
  } else if(isset($_POST["fossile"])){
    $_SESSION["listeF"] = array_diff($_SESSION["listeF"], $_POST["fossile"]);
    sort($_SESSION["listeF"]);
  }
}

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8"/>
    <title>Liste d'Echantillon</title>
    <link rel="stylesheet" type="text/css" media="print" href="../../config/print.css"/>
    <link rel="stylesheet" type="text/css" href="../../config/style.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css"/>

    <script src ="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src ="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src ="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="../../config/script.js"></script>
  </head>
  <body>
    <button onclick="window.print();">Cliquez ici pour imprimer la liste</button>
    <a href='accueil.php' id="titre">Retour à la liste</a>
    <?php
    $post = $_SESSION["listeR"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeRoche = $db -> prepare("SELECT * FROM roche WHERE numRoche IN ($in)");
    $listeRoche -> execute($post);
    $listes = $listeRoche -> fetchAll();
    ?>
    <h1>Roche</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_roche.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
    <?php
    $post = $_SESSION["listeM"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeMineral = $db -> prepare("SELECT * FROM mineral WHERE numMineral IN ($in)");
    $listeMineral -> execute($post);
    $listes = $listeMineral -> fetchAll();
    ?>
    <h1>Mineral</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_mineral.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
    <?php
    $post = $_SESSION["listeF"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeFossile = $db -> prepare("SELECT * FROM fossile WHERE numFossile IN ($in)");
    $listeFossile -> execute($post);
    $listes = $listeFossile -> fetchAll();
    ?>
    <h1>Fossile</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_fossile.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
  </body>
</html>
