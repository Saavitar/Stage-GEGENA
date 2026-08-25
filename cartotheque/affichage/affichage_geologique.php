<table id="example" class="table table-striped">
  <thead>
    <tr>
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
    foreach ($listes as $liste) {
      echo "<tr style='text-align:center'><td><input type='checkbox' id='case' name='geologique[]' value='".$liste['idGeo']."'/></td>";
      echo "<td>" . $liste['idGeo'] . "</td>".
           "<td>" . $liste['meuble'] . "</td>".
           "<td>" . $liste['tiroir'] . "</td>".
           "<td>" . $liste['nomGeo'] . "</td>".
           "<td>" . $liste['echelle'] . "</td>".
           "<td>" . $liste['edition'] . "</td>".
           "<td>" . $liste['quantite'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
