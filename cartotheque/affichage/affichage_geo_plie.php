<table id="example" class="table table-striped">
  <thead>
    <tr>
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
    <?php
    foreach ($listes as $liste) {
      echo "<tr style='text-align:center'><td><input type='checkbox' id='case' name='geo_plie[]' value='".$liste['numCarte']."'/></td>";
      echo "<td>" . $liste['nomCarte'] . "</td>".
           "<td>" . $liste['numCarte'] . "</td>".
           "<td>" . $liste['edition'] . "</td>".
           "<td>" . $liste['exemplaire'] . "</td>".
           "<td>" . $liste['emprunteur'] . "</td>".
           "<td>" . $liste['commentaire'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
