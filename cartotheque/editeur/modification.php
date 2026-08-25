<?php

include("../../config/connexion_cartotheque.php");
include("../../config/header.php");

if(isset($_POST['geologique'])){
  $post = $_POST['geologique'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifGeo = $db -> prepare("SELECT * FROM geologique WHERE idGeo IN ($in)");
  $modifGeo -> execute($post);
  $listes = $modifGeo -> fetchAll();
} else if(isset($_POST['topographique'])){
  $post = $_POST['topographique'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifTopo = $db -> prepare("SELECT * FROM topographique WHERE idTopo IN ($in)");
  $modifTopo -> execute($post);
  $listes = $modifTopo -> fetchAll();
} else if(isset($_POST['geo_plie'])){
  $post = $_POST['geo_plie'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifGP = $db -> prepare("SELECT * FROM geo_plie_armoire_fond WHERE numCarte IN ($in)");
  $modifGP -> execute($post);
  $listes = $modifGP -> fetchAll();
} else if(isset($_POST['autre'])){
  $post = $_POST['autre'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifAutre = $db -> prepare("SELECT * FROM autre WHERE idAutre IN ($in)");
  $modifAutre -> execute($post);
  $listes = $modifAutre -> fetchAll();
}

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Modification/Suppression de Carte</title>
    <link rel="stylesheet" type="text/css" href="../../config/style.css"/>
  </head>
  <body>
    <table class="table table-striped">
      <thead>
        <tr>
          <?php if(isset($_POST['geologique'])){
          ?>
          <th></th>
          <th>Identifiant de la carte geo</th>
          <th>Meuble</th>
          <th>Tiroir</th>
          <th>Nom de la carte Geo</th>
          <th>Echelle</th>
          <th>Edition</th>
          <th>Quantite</th>
        </tr>
      </thead>
      <tbody>
        <?php
          foreach($listes as $liste){
        ?>
        <tr>
          <form method="post">
            <?php
            echo "<td>Ajout d'echantillon</td>";
            echo "<td><input type='number' id='idGeo' name='idGeo' value='".$liste['idGeo']."'/></td>";
            echo "<td><input type='number' id='meuble' name='meuble' value='".$liste['meuble']."'/></td>";
            echo "<td><input type='number' id='tiroir' name='tiroir' value='".$liste['tiroir']."'/></td>";
            echo "<td><input type='text' id='nomGeo' name='nomGeo' maxlength='50' value='".$liste['nomGeo']."'/></td>";
            echo "<td><input type='text' id='echelle' name='echelle' maxlength='15' value='".$liste['echelle']."'/></td>";
            echo "<td><input type='number' id='edition' name='edition' value='".$liste['edition']."'/></td>";
            echo "<td><input type='number' id='quantite' name='quantite' value='".$liste['quantite']."'/></td>";
            echo "<input type='hidden' name='idGeologique' value='".$liste['idGeo']."'/>";
            ?>
            <td><input type="submit" class="button" name="Validation" value="Validation"></td>
            <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
          </form>
        </tr>
      </tbody>
      <?php
        }
    } else if(isset($_POST['topographique'])){
    ?>
          <th></th>
          <th>Identifiant de la carte Topo</th>
          <th>Nom de la carte Topo</th>
          <th>Echelle</th>
          <th>Quantite</th>
          <th>Remarque</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($listes as $liste){
          ?>
          <tr>
            <form method="post">
              <?php
              echo "<td>Ajout d'echantillon</td>";
              echo "<td><input type='number' id='idTopo' name='idTopo' value='".$liste['idTopo']."'/></td>";
              echo "<td><input type='text' id='nomTopo' name='nomTopo' maxlength='50' value='".$liste['nomTopo']."'/></td>";
              echo "<td><input type='text' id='echelle' name='echelle' maxlength='15' value='".$liste['echelle']."'/></td>";
              echo "<td><input type='number' id='quantite' name='quantite' value='".$liste['quantite']."'/></td>";
              echo "<td><input type='text' id='remarque' name='remarque' maxlength='50' value='".$liste['remarque']."'/></td>";
              echo "<input type='hidden' name='idTopographique' value='".$liste['idTopo']."'/>";
              ?>
              <td><input type="submit" class="button" name="Validation" value="Validation"></td>
              <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
            </form>
          </tr>
        </tbody>
          <?php
        }
    } else if(isset($_POST['geo_plie'])){
      ?>
          <th></th>
          <th>Nom de la carte geo plié</th>
          <th>Numero de la carte geo plié</th>
          <th>Edition</th>
          <th>Exemplaire</th>
          <th>Emprunteur</th>
          <th>Commentaire</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($listes as $liste){
          ?>
          <tr>
            <form method="post">
              <?php
              echo "<td>Ajout d'echantillon</td>";
              echo "<td><input type='text' id='nomCarte' name='nomCarte' maxlength='50' value='".$liste['nomCarte']."'/></td>";
              echo "<td><input type='number' id='numCarte' name='numCarte' value='".$liste['numCarte']."'/></td>";
              echo "<td><input type='number' id='edition' name='edition' value='".$liste['edition']."'/></td>";
              echo "<td><input type='number' id='exemplaire' name='exemplaire' value='".$liste['exemplaire']."'/></td>";
              echo "<td><input type='text' id='emprunteur' name='emprunteur' maxlength='50' value='".$liste['emprunteur']."'/></td>";
              echo "<td><input type='text' id='commentaire' name='commentaire' maxlength='50' value='".$liste['commentaire']."'/></td>";
              echo "<input type='hidden' name='idGP' value='".$liste['numCarte']."'/>";
              ?>
              <td><input type="submit" class="button" name="Validation" value="Validation"></td>
              <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
            </form>
          </tr>
        </tbody>
        <?php
        }
      } else if(isset($_POST['autre'])){
        ?>
            <th></th>
            <th>Identifiant des autres cartes</th>
            <th>Noms des autres cartes</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($listes as $liste){
            ?>
            <tr>
              <form method="post">
                <?php
                echo "<td>Ajout d'echantillon</td>";
                echo "<td><input type='number' id='idAutre' name='idAutre' value='".$liste['idAutre']."'/></td>";
                echo "<td><input type='text' id='nom' name='nom' maxlength='100' value='".$liste['nom']."'/></td>";
                echo "<input type='hidden' name='idA' value='".$liste['idAutre']."'/>";
                ?>
                <td><input type="submit" class="button" name="Validation" value="Validation"></td>
                <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
              </form>
            </tr>
          </tbody>
          <?php
          }
        }
      if(isset($_POST['idGeo'])){
        if(isset($_POST['Validation'])){
          $idGeo = $_POST['idGeo'];
          $meuble = $_POST['meuble'];
          $tiroir = $_POST['tiroir'];
          $nomGeo = $_POST['nomGeo'];
          $echelle = $_POST['echelle'];
          $edition = $_POST['edition'];
          $quantite = $_POST['quantite'];
          $idGeologique = $_POST['idGeologique'];
          //Modification d'une carte geo
          $updateGeo = $db -> prepare('UPDATE geologique SET idGeo = :idGeo,
                                                             meuble = :meuble,
                                                             tiroir = :tiroir,
                                                             nomGeo = :nomGeo,
                                                             echelle = :echelle,
                                                             edition = :edition,
                                                             quantite = :quantite
                                                             WHERE idGeo = :idGeologique');
          $updateGeo -> execute(['idGeo' => $idGeo,
                                    'meuble' => $meuble,
                                    'tiroir' => $tiroir,
                                    'nomGeo' => $nomGeo,
                                    'echelle' => $echelle,
                                    'edition' => $edition,
                                    'quantite' => $quantite,
                                    'idGeologique' => $idGeologique]);
        ?>
        <h1>Carte Geo Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $idGeo = $_POST['idGeo'];
          //Suppression d'une carte geo
          $deleteGeo = $db -> prepare('DELETE FROM geologique WHERE idGeo = :idGeo');
          $deleteGeo -> execute(['idGeo' => $idGeo]);
          ?>
          <h1>Carte Geo Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      } else if(isset($_POST['idTopo'])){
        if(isset($_POST['Validation'])){
          $idTopo = $_POST['idTopo'];
          $nomTopo = $_POST['nomTopo'];
          $echelle = $_POST['echelle'];
          $quantite = $_POST['quantite'];
          $remarque = $_POST['remarque'];
          $idTopographique = $_POST['idTopographique'];
          //Modification d'une carte topo
          $updateTopo = $db -> prepare('UPDATE topographique SET idTopo = :idTopo,
                                                                 nomTopo = :nomTopo,
                                                                 echelle = :echelle,
                                                                 quantite = :quantite,
                                                                 remarque = :remarque
                                                                 WHERE idTopo = :idTopographique');
          $updateTopo -> execute(['idTopo' => $idTopo,
                                    'nomTopo' => $nomTopo,
                                    'echelle' => $echelle,
                                    'quantite' => $quantite,
                                    'remarque' => $remarque,
                                    'idTopographique' => $idTopographique]);
        ?>
        <h1>Carte Topo Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $idTopo = $_POST['idTopo'];
          //Suppression d'une carte topo
          $deleteTopo = $db -> prepare('DELETE FROM topographique WHERE idTopo = :idTopo');
          $deleteTopo -> execute(['idTopo' => $idTopo]);
          ?>
          <h1>Carte Topo Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      } else if(isset($_POST['numCarte'])){
        if(isset($_POST['Validation'])){
          $nomCarte = $_POST['nomCarte'];
          $numCarte = $_POST['numCarte'];
          $edition = $_POST['edition'];
          $exemplaire = $_POST['exemplaire'];
          $emprunteur = $_POST['emprunteur'];
          $commentaire = $_POST['commentaire'];
          $idGP = $_POST['idGP'];
          //Modification d'une carte geo plie
          $updateGP = $db -> prepare('UPDATE geo_plie_armoire_fond SET nomCarte = :nomCarte,
                                                                       numCarte = :numCarte,
                                                                       edition = :edition,
                                                                       exemplaire = :exemplaire,
                                                                       emprunteur = :emprunteur,
                                                                       commentaire = :commentaire
                                                                       WHERE numCarte = :idGP');
          $updateGP -> execute(['nomCarte' => $nomCarte,
                                    'numCarte' => $numCarte,
                                    'edition' => $edition,
                                    'exemplaire' => $exemplaire,
                                    'emprunteur' => $emprunteur,
                                    'commentaire' => $commentaire,
                                    'idGP' => $idGP]);
        ?>
        <h1>Carte geo plié Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $numCarte = $_POST['numCarte'];
          //Suppression d'une carte geo plié
          $deleteGP = $db -> prepare('DELETE FROM geo_plie_armoire_fond WHERE numCarte = :numCarte');
          $deleteGP -> execute(['numCarte' => $numCarte]);
          ?>
          <h1>Carte geo plié Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      } else if(isset($_POST['idAutre'])){
        if(isset($_POST['Validation'])){
          $idAutre = $_POST['idAutre'];
          $nom = $_POST['nom'];
          $idA = $_POST['idA'];
          //Modification d'une autre carte
          $updateAutre = $db -> prepare('UPDATE autre SET idAutre = :idAutre,
                                                          nom = :nom
                                                          WHERE idAutre = :idA');
          $updateAutre -> execute(['idAutre' => $idAutre,
                                'nom' => $nom,
                                'idA' => $idA]);
        ?>
        <h1>Carte Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $idAutre = $_POST['idAutre'];
          //Suppression d'une autre carte
          $deleteAutre = $db -> prepare('DELETE FROM autre WHERE idAutre = :idAutre');
          $deleteAutre -> execute(['idAutre' => $idAutre]);
          ?>
          <h1>Carte Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      }
      ?>
      <br>
      <a href='index.php'>Retour à la liste</a>
    </table>
  </body>
</html>
