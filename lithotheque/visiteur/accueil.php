<?php
session_start();
include("../../config/connexion_lithotheque.php");
include("../../config/header.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Lithothèque</title>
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
    <h1 id="titre">Lithothèque</h1>
    <button onclick="window.print();">Cliquez ici pour imprimer la liste</button>

    <form method="post">
      <div class="button">
        <input type="submit" class="button" name="roche" value="roche"/>
        <input type="submit" class="button" name="mineral" value="mineral"/>
        <input type="submit" class="button" name="fossile" value="fossile"/>
      </div>
    </form>

    <form action="liste_echantillon.php" method="post">
      <input type="submit" class="button" name="consulter_selection" value="Consulter la Selection"/>
    </form>

    <form method="post">
      <input type="submit" class="button" name="vide_selection" value="Vider la Selection"/>
    </form>

    <?php
    if(isset($_POST['roche'])){
      $listeRoche = $db -> prepare('SELECT * FROM roche');
      $listeRoche -> execute();
      $listes = $listeRoche -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_roche.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    } else if(isset($_POST['mineral'])){
      $listeMineral = $db -> prepare('SELECT * FROM mineral');
      $listeMineral -> execute([]);
      $listes = $listeMineral -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_mineral.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    } else if(isset($_POST['fossile'])){
      $listeFossile = $db -> prepare('SELECT * FROM fossile');
      $listeFossile -> execute([]);
      $listes = $listeFossile -> fetchAll();
      ?>
      <form method="post">
        <?php
          include("../affichage/affichage_fossile.php");
        ?>
        <input type="submit" id="ajout_liste" name="liste" value="Ajouter à la Selection">
      </form>
      <?php
    }
        include_once('liste.php');
        if(isset($_POST['vide_selection'])){
        $_SESSION["listeR"] = array("0");
        $_SESSION["listeM"] = array("0");
        $_SESSION["listeF"] = array("0");
      }
    ?>
  </body>
</html>
