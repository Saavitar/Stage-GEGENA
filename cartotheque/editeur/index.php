<?php
include("../../config/connexion_cartotheque.php");
include("../../config/header.php"); ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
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
    <h2>Ajout d'une Carte</h2>
    <form method="post">
      <input type="submit" class="button" name="geologique" value="geologique"/>
      <input type="submit" class="button" name="topographique" value="topographique"/>
      <input type="submit" class="button" name="geo_plie" value="geo plié 1/50 000 armoire du fond"/>
      <input type="submit" class="button" name="autre" value="autre"/>
    </form>

    <?php
        if(isset($_POST['geologique'])){
          ?>
          <form action="submit_carte.php" method="post">
            <label for="idGeo">Identifiant de la carte geo</label>
            <input type="number" id="idGeo" name="idGeo"/>
            </br>
            <label for="meuble">Meuble</label>
            <input type="number" id="meuble" name="meuble"/>
            </br>
            <label for="tiroir">Tiroir</label>
            <input type="number" id="tiroir" name="tiroir"/>
            </br>
            <label for="nomGeo">Nom de la carte Geo</label>
            <input type="text" id="nomGeo" name="nomGeo" maxlength="50"/>
            </br>
            <label for="echelle">Echelle</label>
            <input type="text" id="echelle" name="echelle" maxlength="15"/>
            </br>
            <label for="edition">Edition</label>
            <input type="number" id="edition" name="edition"/>
            </br>
            <label for="quantite">Quantite</label>
            <input type="number" id="quantite" name="quantite"/>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeGeologique = $db -> prepare('SELECT * FROM geologique');
          $listeGeologique -> execute();
          $listes = $listeGeologique -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_geologique.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        if(isset($_POST['topographique'])){
          ?>
          <form action="submit_carte.php" method="post">
            <label for="idTopo">Identifiant de la carte Topo</label>
            <input type="number" id="idTopo" name="idTopo"/>
            </br>
            <label for="nomTopo">Nom de la carte Topo</label>
            <input type="text" id="nomTopo" name="nomTopo" maxlength="50"/>
            </br>
            <label for="echelle">Echelle</label>
            <input type="text" id="echelle" name="echelle" maxlength="15"/>
            </br>
            <label for="quantite">Quantite</label>
            <input type="number" id="quantite" name="quantite"/>
            </br>
            <label for="remarque">Remarque</label>
            <input type="text" id="remarque" name="remarque" maxlength="50"/>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeTopographique = $db -> prepare('SELECT * FROM topographique');
          $listeTopographique -> execute([]);
          $listes = $listeTopographique -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_topographique.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        if(isset($_POST['geo_plie'])){
          ?>
          <form action="submit_carte.php" method="post">
            <label for="nomCarte">Nom de la carte geo plié</label>
            <input type="text" id="nomCarte" name="nomCarte" maxlength="50"/>
            </br>
            <label for="numCarte">Numero de la carte geo plié</label>
            <input type="number" id="numCarte" name="numCarte"/>
            </br>
            <label for="edition">Edition</label>
            <input type="number" id="edition" name="edition"/>
            </br>
            <label for="exemplaire">Exemplaire</label>
            <input type="number" id="exemplaire" name="exemplaire"/>
            </br>
            <label for="emprunteur">Emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur" maxlength="50"/>
            </br>
            <label for="commentaire">Commentaire</label>
            <input type="text" id="commentaire" name="commentaire" maxlength="50"/>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeGP = $db -> prepare('SELECT * FROM geo_plie_armoire_fond');
          $listeGP -> execute([]);
          $listes = $listeGP -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_geo_plie.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        if(isset($_POST['autre'])){
          ?>
          <form action="submit_carte.php" method="post">
            <label for="idAutre">Identifiants des autres cartes</label>
            <input type="number" id="idAutre" name="idAutre"/>
            </br>
            <label for="nom">Noms des autres cartes</label>
            <input type="text" id="nom" name="nom" maxlength="100"/>
            </br>
            <input type="submit" value="Ajouter">
          </form>
          <?php
          $listeAutre = $db -> prepare('SELECT * FROM autre');
          $listeAutre -> execute([]);
          $listes = $listeAutre -> fetchAll();
          ?>
          <form action="../editeur/modification.php" method="post">
            <?php
              include("../affichage/affichage_autre.php");
            ?>
            <input type="submit" id="modif" value="Modifier">
          </form>
          <?php
        }
        ?>
  </body>
</html>
