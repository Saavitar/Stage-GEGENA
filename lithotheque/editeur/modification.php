<?php

include("../../config/connexion_lithotheque.php");
include("../../config/header.php");

if(isset($_POST['roche'])){
  $post = $_POST['roche'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifRoche = $db -> prepare("SELECT * FROM roche WHERE numRoche IN ($in)");
  $modifRoche -> execute($post);
  $listes = $modifRoche -> fetchAll();
} else if(isset($_POST['mineral'])){
  $post = $_POST['mineral'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifMineral = $db -> prepare("SELECT * FROM mineral WHERE numMineral IN ($in)");
  $modifMineral -> execute($post);
  $listes = $modifMineral -> fetchAll();
} else if(isset($_POST['fossile'])){
  $post = $_POST['fossile'];
  $in = join(',', array_fill(0, count($post), '?'));
  $modifFossile = $db -> prepare("SELECT * FROM fossile WHERE numFossile IN ($in)");
  $modifFossile -> execute($post);
  $listes = $modifFossile -> fetchAll();
}

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Modification/Suppression d'Echantillon</title>
    <link rel="stylesheet" type="text/css" href="../../config/style.css"/>
  </head>
  <body>
    <table class="table table-striped">
      <thead>
        <tr>
          <?php if(isset($_POST['roche'])){
          ?>
          <th></th>
          <th>Numero de la Roche</th>
          <th>Nom de la Roche</th>
          <th>Famille de la Roche</th>
          <th>Gisement</th>
          <th>Salle</th>
          <th>Meuble</th>
          <th>Tiroir</th>
          <th>Sous-Famille de la Roche</th>
          <th>Commentaire sur la Roche</th>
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
            echo "<td><input type='number' id='numRoche' name='numRoche' value='".$liste['numRoche']."'/></td>";
            echo "<td><input type='text' id='nomRoche' name='nomRoche' maxlength='100' value='".$liste['nomRoche']."'/></td>";
            ?>
            <td>
              <select name="famille" id="famille">
            <?php
                echo "<option value='".$liste['famille']."'>".$liste['famille']."</option>";
            ?>
                <option value="Roche Volcanique">Roche Volcanique</option>
                <option value="Roche Sedimentaire">Roche Sédimentaire</option>
                <option value="Roche Metamorphique">Roche Métamorphique</option>
                <option value="Roche Plutonique">Roche Plutonique</option>
              </select>
            </td>
            <?php
            echo "<td><input type='text' id='gisement' name='gisement' maxlength='150' value='".$liste['gisement']."'/></td>";
            echo "<td><input type='text' id='salle' name='salle' maxlength='25' value='".$liste['salle']."'/></td>";
            echo "<td><input type='text' id='meuble' name='meuble' maxlength='10' value='".$liste['meuble']."'/></td>";
            echo "<td><input type='text' id='tiroir' name='tiroir' maxlength='10' value='".$liste['tiroir']."'/></td>";
            echo "<td><input type='text' id='sousFamille' name='sousFamille' maxlength='30' value='".$liste['sousFamille']."'/></td>";
            echo "<td><textarea id='commentaire' name='commentaire'>".$liste['commentaire']."</textarea></td>";
            echo "<input type='hidden' name='idRoche' value='".$liste['numRoche']."'/>";
            ?>
            <td><input type="submit" class="button" name="Validation" value="Validation"></td>
            <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
          </form>
        </tr>
      </tbody>
      <?php
        }
    } else if(isset($_POST['mineral'])){
    ?>
          <th></th>
          <th>Numero du Mineral</th>
          <th>Nom du Mineral</th>
          <th>Famille du Mineral</th>
          <th>Sous-Famille du Mineral</th>
          <th>Gisement</th>
          <th>Salle</th>
          <th>Meuble</th>
          <th>Tiroir</th>
          <th>Commentaire sur le Mineral</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($listes as $liste){
          ?>
          <tr>
            <form method="post">
              <?php
              echo "<td>Ajout d'echantillon</td>";
              echo "<td><input type='text' id='numMineral' name='numMineral' value='".$liste['numMineral']."'/></td>";
              echo "<td><input type='text' id='nomMineral' name='nomMineral' maxlength='100' value='".$liste['nomMineral']."'/></td>";
              echo "<td><input type='text' id='famille' name='famille' maxlength='50' value='".$liste['famille']."'/></td>";
              echo "<td><input type='text' id='sousFamille' name='sousFamille' maxlength='50' value='".$liste['sousFamille']."'/></td>";
              echo "<td><input type='text' id='gisement' name='gisement' maxlength='150' value='".$liste['gisement']."'/></td>";
              echo "<td><input type='text' id='salle' name='salle' maxlength='25' value='".$liste['salle']."'/></td>";
              echo "<td><input type='text' id='meuble' name='meuble' maxlength='10' value='".$liste['meuble']."'/></td>";
              echo "<td><input type='text' id='tiroir' name='tiroir' maxlength='10' value='".$liste['tiroir']."'/></td>";
              echo "<td><textarea id='commentaire' name='commentaire'>".$liste['commentaire']."</textarea></td>";
              echo "<input type='hidden' name='idMineral' value='".$liste['numMineral']."'/>";
              ?>
              <td><input type="submit" class="button" name="Validation" value="Validation"></td>
              <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
            </form>
          </tr>
        </tbody>
          <?php
        }
    } else if(isset($_POST['fossile'])){
      ?>
          <th></th>
          <th>Numero du Fossile</th>
          <th>Embranchement du Fossile</th>
          <th>Ordre du Fossile</th>
          <th>Classe du Fossile</th>
          <th>Famille du Fossile</th>
          <th>Nom du Fossile</th>
          <th>Gisement</th>
          <th>Salle</th>
          <th>Meuble</th>
          <th>Tiroir</th>
          <th>Age du Fossile</th>
          <th>Commentaire sur le Fossile</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($listes as $liste){
          ?>
          <tr>
            <form method="post">
              <?php
              echo "<td>Ajout d'echantillon</td>";
              echo "<td><input type='text' id='numFossile' name='numFossile' value='".$liste['numFossile']."'/></td>";
              echo "<td><input type='text' id='embranchement' name='embranchement' maxlength='50' value='".$liste['embranchement']."'/></td>";
              echo "<td><input type='text' id='ordre' name='ordre' maxlength='50' value='".$liste['ordre']."'/></td>";
              echo "<td><input type='text' id='classe' name='classe' maxlength='50' value='".$liste['classe']."'/></td>";
              echo "<td><input type='text' id='famille' name='famille' maxlength='50' value='".$liste['famille']."'/></td>";
              echo "<td><input type='text' id='nomFossile' name='nomFossile' maxlength='100' value='".$liste['nomFossile']."'/></td>";
              echo "<td><input type='text' id='gisement' name='gisement' maxlength='150' value='".$liste['gisement']."'/></td>";
              echo "<td><input type='text' id='salle' name='salle' maxlength='25' value='".$liste['salle']."'/></td>";
              echo "<td><input type='text' id='meuble' name='meuble' maxlength='10' value='".$liste['meuble']."'/></td>";
              echo "<td><input type='text' id='tiroir' name='tiroir' maxlength='10' value='".$liste['tiroir']."'/></td>";
              echo "<td><input type='text' id='age' name='age' maxlength='50' value='".$liste['age']."'/></td>";
              echo "<td><textarea id='commentaire' name='commentaire'>".$liste['commentaire']."</textarea></td>";
              echo "<input type='hidden' name='idFossile' value='".$liste['numFossile']."'/>";
              ?>
              <td><input type="submit" class="button" name="Validation" value="Validation"></td>
              <td><input type="submit" class="button" name="Suppression" value="Suppression"></td>
            </form>
          </tr>
        </tbody>
        <?php
        }
      }
      if(isset($_POST['numRoche'])){
        if(isset($_POST['Validation'])){
          $numRoche = $_POST['numRoche'];
          $nomRoche = $_POST['nomRoche'];
          $famille = $_POST['famille'];
          $gisement = $_POST['gisement'];
          $salle = $_POST['salle'];
          $meuble = $_POST['meuble'];
          $tiroir = $_POST['tiroir'];
          $sousFamille = $_POST['sousFamille'];
          $commentaire = $_POST['commentaire'];
          $idRoche = $_POST['idRoche'];
          //Modification d'une roche
          $updateRoche = $db -> prepare('UPDATE roche SET numRoche = :numRoche,
                                                          nomRoche = :nomRoche,
                                                          famille = :famille,
                                                          gisement = :gisement,
                                                          salle = :salle,
                                                          meuble = :meuble,
                                                          tiroir = :tiroir,
                                                          sousFamille = :sousFamille,
                                                          commentaire = :commentaire
                                                          WHERE numRoche = :idRoche');
          $updateRoche -> execute(['numRoche' => $numRoche,
                                    'nomRoche' => $nomRoche,
                                    'famille' => $famille,
                                    'gisement' => $gisement,
                                    'salle' => $salle,
                                    'meuble' => $meuble,
                                    'tiroir' => $tiroir,
                                    'sousFamille' => $sousFamille,
                                    'commentaire' => $commentaire,
                                    'idRoche' => $idRoche]);
        ?>
        <h1>Roche Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $numRoche = $_POST['numRoche'];
          //Suppression d'une roche
          $deleteRoche = $db -> prepare('DELETE FROM roche WHERE numRoche = :numRoche');
          $deleteRoche -> execute(['numRoche' => $numRoche]);
          ?>
          <h1>Roche Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      } else if(isset($_POST['numMineral'])){
        if(isset($_POST['Validation'])){
          $numMineral = $_POST['numMineral'];
          $nomMineral = $_POST['nomMineral'];
          $famille = $_POST['famille'];
          $sousFamille = $_POST['sousFamille'];
          $gisement = $_POST['gisement'];
          $salle = $_POST['salle'];
          $meuble = $_POST['meuble'];
          $tiroir = $_POST['tiroir'];
          $commentaire = $_POST['commentaire'];
          $idMineral = $_POST['idMineral'];
          //Modification d'un mineral
          $updateMineral = $db -> prepare('UPDATE mineral SET numMineral = :numMineral,
                                                              nomMineral = :nomMineral,
                                                              famille = :famille,
                                                              sousFamille = :sousFamille,
                                                              gisement = :gisement,
                                                              salle = :salle,
                                                              meuble = :meuble,
                                                              tiroir = :tiroir,
                                                              commentaire = :commentaire
                                                              WHERE numMineral = :idMineral');
          $updateMineral -> execute(['numMineral' => $numMineral,
                                    'nomMineral' => $nomMineral,
                                    'famille' => $famille,
                                    'sousFamille' => $sousFamille,
                                    'gisement' => $gisement,
                                    'salle' => $salle,
                                    'meuble' => $meuble,
                                    'tiroir' => $tiroir,
                                    'commentaire' => $commentaire,
                                    'idMineral' => $idMineral]);
        ?>
        <h1>Mineral Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $numMineral = $_POST['numMineral'];
          //Suppression d'un mineral
          $deleteMineral = $db -> prepare('DELETE FROM mineral WHERE numMineral = :numMineral');
          $deleteMineral -> execute(['numMineral' => $numMineral]);
          ?>
          <h1>Mineral Supprimé</h1>
          <button onclick="history.back()">Retour à la modification</button>
          <?php
        }
      } else if(isset($_POST['numFossile'])){
        if(isset($_POST['Validation'])){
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
          $commentaire = $_POST['commentaire'];
          $idFossile = $_POST['idFossile'];
          //Modification d'un fossile
          $updateFossile = $db -> prepare('UPDATE fossile SET numFossile = :numFossile,
                                                              embranchement = :embranchement,
                                                              ordre = :ordre,
                                                              classe = :classe,
                                                              famille = :famille,
                                                              nomFossile = :nomFossile,
                                                              gisement = :gisement,
                                                              salle = :salle,
                                                              meuble = :meuble,
                                                              tiroir = :tiroir,
                                                              commentaire = :commentaire
                                                              WHERE numFossile = :idFossile');
          $updateFossile -> execute(['numFossile' => $numFossile,
                                    'embranchement' => $embranchement,
                                    'ordre' => $ordre,
                                    'classe' => $classe,
                                    'famille' => $famille,
                                    'nomFossile' => $nomFossile,
                                    'gisement' => $gisement,
                                    'salle' => $salle,
                                    'meuble' => $meuble,
                                    'tiroir' => $tiroir,
                                    'commentaire' => $commentaire,
                                    'idFossile' => $idFossile]);
        ?>
        <h1>Fossile Modifié</h1>
        <button onclick="history.back()">Retour à la modification</button>
        <?php
        } else if(isset($_POST['Suppression'])){
          $numFossile = $_POST['numFossile'];
          //Suppression d'un fossile
          $deleteFossile = $db -> prepare('DELETE FROM fossile WHERE numFossile = :numFossile');
          $deleteFossile -> execute(['numFossile' => $numFossile]);
          ?>
          <h1>Fossile Supprimé</h1>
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
