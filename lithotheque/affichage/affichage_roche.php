<table id="example" class="table table-striped">
  <thead>
    <tr>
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
    foreach ($listes as $liste) {
      echo "<tr><td><input type='checkbox' id='case' name='roche[]' value='".$liste['numRoche']."'/></td>";
      echo "<td>" . $liste['numRoche'] . "</td>".
           "<td>" . $liste['nomRoche'] . "</td>".
           "<td>" . $liste['famille'] . "</td>".
           "<td>" . $liste['gisement'] . "</td>".
           "<td>" . $liste['salle'] . "</td>".
           "<td>" . $liste['meuble'] . "</td>".
           "<td>" . $liste['tiroir'] . "</td>".
           "<td>" . $liste['sousFamille'] . "</td>".
           "<td>" . $liste['commentaire'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
