<table id="example" class="table table-striped">
  <thead>
    <tr>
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
    <?php
    foreach ($listes as $liste) {
      echo "<tr><td><input type='checkbox' id='case' name='mineral[]' value='".$liste['numMineral']."'/></td>";
      echo "<td>" . $liste['numMineral'] . "</td>".
           "<td>" . $liste['nomMineral'] . "</td>".
           "<td>" . $liste['famille'] . "</td>".
           "<td>" . $liste['sousFamille'] . "</td>".
           "<td>" . $liste['gisement'] . "</td>".
           "<td>" . $liste['salle'] . "</td>".
           "<td>" . $liste['meuble'] . "</td>".
           "<td>" . $liste['tiroir'] . "</td>".
           "<td>" . $liste['commentaire'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
