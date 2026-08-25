<?php
session_start();
include("../config/header.php");
include("../config/connexion_lithotheque.php");
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8"/>
    <title>Lithothèque</title>
    <link rel="stylesheet" type="text/css" href="../config/style.css"/>
  </head>
  <body>
    <?php
      //Acces a la partie edition
      if(in_array($_SESSION["userId"], $_SESSION["listeEditeur"])){
        ?>
        <ul>
          <li><a href="editeur/index.php">Mode Edition</a></li>
          <li><a href="visiteur/index.php">Mode Visiteur</a></li>
        </ul>
        <?php
        //Acces uniquement a la partie visiteur
      } else {
        header("location:visiteur/index.php");
      }
     ?>
  </body>
</html>
