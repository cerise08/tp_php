<?php
if(isset($_POST['envoyer'])){
  $email = $_POST['email'];
  $option = $_POST['option'];
  $text = $_POST['text'];
  
  if(empty($email)){
    echo " veuillez saisir un email ";
  } else {
    echo " vous avez saisi : $email";
  }
  if(empty($option)){
    echo " veuillez choisir une option ";
  } else {
    echo " vous avez saisi : $option";
  }
  if(empty($text)){
    echo " veuillez saisir une description ";
  } else {
    echo " vous avez saisi : $text";
  }
}
?>

<form action="index.php?page=contact" method="post">
    <div>
      <label for="exampleInputEmail1" class="form-label mt-4">Email address</label>
      <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
    </div>
    <div>
      <label for="exampleSelect1" class="form-label mt-4">Selectionner pourquoi nous contacter :</label>
      <select name="option" class="form-select" id="exampleDisabledSelect1">
        <option>Problème de connection</option>
        <option>Erreur de chargement</option>
        <option>Suggestion d'amélioration</option>
       </select>
    </div>
    <div>
      <label for="exampleTextarea" class="form-label mt-4">Ecrivez votre message...</label>
      <textarea name="text" class="form-control" id="exampleTextarea" rows="3"></textarea>
    </div>
    <button name="envoyer" type="submit" class="btn btn-primary mt-4">Envoyer</button>
</form>