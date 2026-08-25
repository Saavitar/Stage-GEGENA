<?php

if(isset($_POST['liste'])){
  if(isset($_POST['geologique'])){
    $post = $_POST['geologique'];
    foreach($post as $p){
      array_push($_SESSION["listeG"], $p);
    }
  } else if(isset($_POST['topographique'])){
    $post = $_POST['topographique'];
    foreach($post as $p){
      array_push($_SESSION["listeT"], $p);
    }
  } else if(isset($_POST['geo_plie'])){
    $post = $_POST['geo_plie'];
    foreach($post as $p){
      array_push($_SESSION["listeGP"], $p);
    }
  } else if(isset($_POST['autre'])){
    $post = $_POST['autre'];
    foreach($post as $p){
      array_push($_SESSION["listeA"], $p);
    }
  }
}
?>
