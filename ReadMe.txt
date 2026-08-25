menu lithothèque/cartothèque si personne est dans la liste des personnes du DST
sinon pas accès

menu editeur/visiteur si personne est dans la liste des personnes Editeur
sinon juste visiteur

dans variables.php:
modifier $listeEditeur pour ajouter les identifiants des personnes qui auront accès à l'edition
modifier $personnelDST pour ajouter les identifiants des personnes du DST qui auront accès aux inventaires


dans style.css:
partie mise en forme des liens n'est pas fonctionnel je ne sais pourquoi je l'ai mis en commentaire du coup

dans connexion_lithotheque.php et connexion_cartotheque.php:
modifier user et password pour la connexion a la bdd
