<?php
session_start();
include("config/header.php");
include("config/variables.php");

$userId = "";
// Ajout LG - Acces CAS via mod_auth-cas d'Apache
echo "<pre>";
if(array_key_exists('REMOTE_USER', $_SERVER)){
  $userId = $_SERVER['REMOTE_USER'];
  echo "Utilisateur connecté : " . $userId . "</br>";
}
$headers = getallheaders();
foreach ($headers as $key => $value) {
  if(strpos($key, 'CAS_') === 0){
    echo substr($key, 4) . " = " . $value . "</br>";
  }
}
echo "</pre>";
// fin verif login CAS

$_SESSION["userId"] = $userId;
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8"/>
    <title>Litho/Carto</title>
    <link rel="stylesheet" type="text/css" href="config/style.css"/>
  </head>
  <body>
    <?php
      //Acces a la page et aux inventaires
      if(in_array($_SESSION["userId"], $_SESSION["personnelDST"])){
        ?>
        <ul>
          <li><a href="lithotheque/index.php">Lithotheque</a></li>
          <li><a href="cartotheque/index.php">Cartotheque</a></li>
        </ul>
        <?php
        //Acces refusé a la page et aux inventaires
      } else {
        echo ("Vous n'êtes pas autorisé à accéder à cette page !");
        exit;
      }
    ?>
  </body>
</html>
