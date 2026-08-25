<?php
session_start();

include("../../config/connexion_cartotheque.php");
include("../../config/header.php");

if(isset($_POST['retirer_selection'])){
  if(isset($_POST["geologique"])){
    $_SESSION["listeG"] = array_diff($_SESSION["listeG"], $_POST["geologique"]);
    sort($_SESSION["listeG"]);
  } else if(isset($_POST["topographique"])){
    $_SESSION["listeT"] = array_diff($_SESSION["listeT"], $_POST["topographique"]);
    sort($_SESSION["listeT"]);
  } else if(isset($_POST["geo_plie"])){
    $_SESSION["listeGP"] = array_diff($_SESSION["listeGP"], $_POST["geo_plie"]);
    sort($_SESSION["listeGP"]);
  } else if(isset($_POST["autre"])){
    $_SESSION["listeA"] = array_diff($_SESSION["listeA"], $_POST["autre"]);
    sort($_SESSION["listeA"]);
  }
}

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8"/>
    <title>Liste de Carte</title>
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
    $post = $_SESSION["listeG"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeGeo = $db -> prepare("SELECT * FROM geologique WHERE idGeo IN ($in)");
    $listeGeo -> execute($post);
    $listes = $listeGeo -> fetchAll();
    ?>
    <h1>Carte Geo</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_geologique.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
    <?php
    $post = $_SESSION["listeT"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeTopo = $db -> prepare("SELECT * FROM topographique WHERE idTopo IN ($in)");
    $listeTopo -> execute($post);
    $listes = $listeTopo -> fetchAll();
    ?>
    <h1>Carte Topo</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_topographique.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
    <?php
    $post = $_SESSION["listeGP"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeGP = $db -> prepare("SELECT * FROM geo_plie_armoire_fond WHERE numCarte IN ($in)");
    $listeGP -> execute($post);
    $listes = $listeGP -> fetchAll();
    ?>
    <h1>Carte Geo Plié</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_geo_plie.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
    <?php
    $post = $_SESSION["listeA"];
    $in = join(',', array_fill(0, count($post), '?'));
    $listeAutre = $db -> prepare("SELECT * FROM autre WHERE idAutre IN ($in)");
    $listeAutre -> execute($post);
    $listes = $listeAutre -> fetchAll();
    ?>
    <h1>Autre Carte</h1>
    <form method="post">
      <?php
        include("../affichage/affichage_autre.php");
      ?>
      <input type="submit" id="ajout_liste" name="retirer_selection" value="Retirer de la Selection">
    </form>
  </body>
</html>
