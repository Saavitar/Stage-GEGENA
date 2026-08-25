<?php
//Connexion a la database de la lithotheque
try {
  $db = new PDO('mysql:host=localhost;dbname=lithotheque;charset=utf8', 'root', 'root', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (\Exception $e) {
  die('Erreur : ' . $e->getMessage());
}

?>
