<table id="example" class="table table-striped">
  <thead>
    <tr>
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
    <?php
    foreach ($listes as $liste) {
      echo "<tr><td><input type='checkbox' id='case' name='fossile[]' value='".$liste['numFossile']."'/></td>";
      echo "<td>" . $liste['numFossile'] . "</td>".
           "<td>" . $liste['embranchement'] . "</td>".
           "<td>" . $liste['ordre'] . "</td>".
           "<td>" . $liste['classe'] . "</td>".
           "<td>" . $liste['famille'] . "</td>".
           "<td>" . $liste['nomFossile'] . "</td>".
           "<td>" . $liste['gisement'] . "</td>".
           "<td>" . $liste['salle'] . "</td>".
           "<td>" . $liste['meuble'] . "</td>".
           "<td>" . $liste['tiroir'] . "</td>".
           "<td>" . $liste['age'] . "</td>".
           "<td>" . $liste['commentaire'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
