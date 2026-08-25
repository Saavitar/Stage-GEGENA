<?php
//Connexion a la database de la cartotheque
try {
  $db = new PDO('mysql:host=localhost;dbname=cartotheque;charset=utf8', 'root', 'root', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (\Exception $e) {
  die('Erreur : ' . $e->getMessage());
}
?>
