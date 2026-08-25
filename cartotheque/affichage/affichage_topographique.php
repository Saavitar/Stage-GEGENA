<table id="example"  class="table table-striped">
  <thead>
    <tr>
      <th></th>
      <th>Identifiant de la carte Topo</th>
      <th>Nom de la carte Topo</th>
      <th>Echelle</th>
      <th>Quantite</th>
      <th>Remarque</th>
    </tr>
  </thead>
  <tbody>
    <?php
    foreach ($listes as $liste) {
      echo "<tr style='text-align:center'><td><input type='checkbox' id='case' name='topographique[]' value='".$liste['idTopo']."'/></td>";
      echo "<td>" . $liste['idTopo'] . "</td>".
           "<td>" . $liste['nomTopo'] . "</td>".
           "<td>" . $liste['echelle'] . "</td>".
           "<td>" . $liste['quantite'] . "</td>".
           "<td>" . $liste['remarque'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
