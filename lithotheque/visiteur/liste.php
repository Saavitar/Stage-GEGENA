<?php
if(isset($_POST['liste'])){
  if(isset($_POST['roche'])){
    $post = $_POST['roche'];
    foreach($post as $p){
      array_push($_SESSION["listeR"], $p);
    }
  } else if(isset($_POST['mineral'])){
    $post = $_POST['mineral'];
    foreach($post as $p){
      array_push($_SESSION["listeM"], $p);
    }
  } else if(isset($_POST['fossile'])){
    $post = $_POST['fossile'];
    foreach($post as $p){
      array_push($_SESSION["listeF"], $p);
    }
  }
}
?>
