<?php
include("../../config/connexion_lithotheque.php");
include("../../config/header.php"); ?>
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
    <h2>Ajout d'un Echantillon</h2>
    <form method="post">
      <input type="submit" class="button" name="roche" value="roche"/>
      <input type="submit" class="button" name="mineral" value="mineral"/>
      <input type="submit" class="button" name="fossile" value="fossile"/>
    </form>

    <?php
        if(isset($_POST['roche'])){
          ?>
          <form action="submit_echantillon.php" method="post">
            <label for="numRoche">Numero de la Roche</label>
            <input type="number" id="numRoche" name="numRoche">
            </br>
            <label for="nomRoche">Nom de la Roche</label>
            <input type="text" id="nomRoche" name="nomRoche" maxlength="100">
            </br>
            <label for="famille">Famille de Roche</label>
            <select name="famille" id="famille">
              <option value="Roche Volcanique">Roche Volcanique</option>
              <option value="Roche Sedimentaire">Roche Sédimentaire</option>
              <option value="Roche Metamorphique">Roche Métamorphique</option>
              <option value="Roche Plutonique">Roche Plutonique</option>
            </select>
            </br>
            <label for="gisement">Gisement</label>
            <input type="text" id="gisement" name="gisement" maxlength="150">
            </br>
            <label for="salle">Salle</label>
            <input type="text" id="salle" name="salle" maxlength="25">
            </br>
            <label for="meuble">Meuble</label>
            <input type="text" id="meuble" name="meuble" maxlength="10">
            </br>
            <label for="tiroir">Tiroir</label>
            <input type="text" id="tiroir" name="tiroir" maxlength="10">
            </br>
            <label for="sousFamille">Sous-Famille de la Roche</label>
            <input type="text" id="sousFamille" name="sousFamille" maxlength="30">
            </br>
            <label for="commentaire">Commentaire sur la roche</label>
            <textarea id="commentaire" name="commentaire"></textarea>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeRoche = $db -> prepare('SELECT * FROM roche');
          $listeRoche -> execute();
          $listes = $listeRoche -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_roche.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        if(isset($_POST['mineral'])){
          ?>
          <form action="submit_echantillon.php" method="post">
            <label for="numMineral">Numero du Mineral</label>
            <input type="text" id="numMineral" name="numMineral">
            </br>
            <label for="nomMineral">Nom du Mineral</label>
            <input type="text" id="nomMineral" name="nomMineral" maxlength="100">
            </br>
            <label for="famille">Famille du Mineral</label>
            <input type="text" id="famille" name="famille" maxlength="50">
            </br>
            <label for="sousFamille">Sous-Famille du Mineral</label>
            <input type="text" id="sousFamille" name="sousFamille" maxlength="50">
            </br>
            <label for="gisement">Gisement</label>
            <input type="text" id="gisement" name="gisement" maxlength="150">
            </br>
            <label for="salle">Salle</label>
            <input type="text" id="salle" name="salle" maxlength="25">
            </br>
            <label for="meuble">Meuble</label>
            <input type="text" id="meuble" name="meuble" maxlength="10">
            </br>
            <label for="tiroir">Tiroir</label>
            <input type="text" id="tiroir" name="tiroir" maxlength="10">
            </br>
            <label for="commentaire">Commentaire sur le Mineral</label>
            <textarea id="commentaire" name="commentaire"></textarea>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeMineral = $db -> prepare('SELECT * FROM mineral');
          $listeMineral -> execute([]);
          $listes = $listeMineral -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_mineral.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        if(isset($_POST['fossile'])){
          ?>
          <form action="submit_echantillon.php" method="post">
            <label for="numFossile">Numero du Fossile</label>
            <input type="text" id="numFossile" name="numFossile">
            </br>
            <label for="embranchement">Embranchement du Fossile</label>
            <input type="embranchement" id="embranchement" name="embranchement" maxlength="50">
            </br>
            <label for="ordre">Ordre du Fossile</label>
            <input type="ordre" id="ordre" name="ordre" maxlength="50">
            </br>
            <label for="classe">Classe du Fossile</label>
            <input type="classe" id="classe" name="classe" maxlength="50">
            </br>
            <label for="famille">Famille du Fossile</label>
            <input type="famille" id="famille" name="famille" maxlength="50">
            </br>
            <label for="nomFossile">Nom du Fossile</label>
            <input type="text" id="nomFossile" name="nomFossile" maxlength="100">
            </br>
            <label for="gisement">Gisement</label>
            <input type="text" id="gisement" name="gisement" maxlength="150">
            </br>
            <label for="salle">Salle</label>
            <input type="text" id="salle" name="salle" maxlength="25">
            </br>
            <label for="meuble">Meuble</label>
            <input type="text" id="meuble" name="meuble" maxlength="10">
            </br>
            <label for="tiroir">Tiroir</label>
            <input type="text" id="tiroir" name="tiroir" maxlength="10">
            </br>
            <label for="age">Age du Fossile</label>
            <input type="age" id="age" name="age" maxlength="50">
            </br>
            <label for="commentaire">Commentaire sur le Fossile</label>
            <textarea id="commentaire" name="commentaire"></textarea>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeFossile = $db -> prepare('SELECT * FROM fossile');
          $listeFossile -> execute([]);
          $listes = $listeFossile -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_fossile.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        ?>
  </body>
</html>
