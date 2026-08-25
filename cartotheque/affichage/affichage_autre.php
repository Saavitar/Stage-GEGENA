<table id="example" class="table table-striped">
  <thead>
    <tr>
      <th></th>
      <th>Identifiant des autres cartes</th>
      <th>Noms des autres cartes</th>
    </tr>
  </thead>
  <tbody>
    <?php
    foreach ($listes as $liste) {
      echo "<tr style='text-align:center'><td><input type='checkbox' id='case' name='autre[]' value='".$liste['idAutre']."'/></td>";
      echo "<td>" . $liste['idAutre'] . "</td>".
           "<td>" . $liste['nom'] . "</td></tr>";
    }
    ?>
  </tbody>
</table>
