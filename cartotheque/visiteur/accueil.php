<?php
session_start();
include("../../config/header.php");
include("../../config/connexion_cartotheque.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8"/>
    <title>Cartothèque</title>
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
    <h1 id="titre">Cartothèque</h1>
    <button onclick="window.print();">Cliquez ici pour imprimer la liste</button>

    <form method="post">
      <div class="button">
        <input type="submit" class="button" name="geologique" value="geologique"/>
        <input type="submit" class="button" name="topographique" value="topographique"/>
        <input type="submit" class="button" name="geo_plie" value="geo plié 1/50 000 armoire du fond"/>
        <input type="submit" class="button" name="autre" value="autre"/>
      </div>
    </form>

    <form action="liste_carte.php" method="post">
      <input type="submit" class="button" name="consulter_selection" value="Consulter la Selection"/>
    </form>

    <form method="post">
      <input type="submit" class="button" name="vide_selection" value="Vider la Selection"/>
    </form>

    <?php
    if(isset($_POST['geologique'])){
      $listeGeologique = $db -> prepare('SELECT * FROM geologique');
      $listeGeologique -> execute();
      $listes = $listeGeologique -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_geologique.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    } else if(isset($_POST['topographique'])){
      $listeTopographique = $db -> prepare('SELECT * FROM topographique');
      $listeTopographique -> execute([]);
      $listes = $listeTopographique -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_topographique.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    } else if(isset($_POST['geo_plie'])){
      $listeGP = $db -> prepare('SELECT * FROM geo_plie_armoire_fond');
      $listeGP -> execute([]);
      $listes = $listeGP -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_geo_plie.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    } else if(isset($_POST['autre'])){
      $listeAutre = $db -> prepare('SELECT * FROM autre');
      $listeAutre -> execute([]);
      $listes = $listeAutre -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_autre.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    }
        include_once('liste.php');
        if(isset($_POST['vide_selection'])){
        $_SESSION["listeG"] = array("0");
        $_SESSION["listeT"] = array("0");
        $_SESSION["listeGP"] = array("0");
        $_SESSION["listeA"] = array("0");
      }
    ?>
  </body>
</html>
