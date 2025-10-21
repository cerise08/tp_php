<!-- important : mettre balise PHP -->
<?php
// si le bouton avec le nom valider est pressé alors
if (isset($_POST['valider'])) {
// remplir le tableau des données
    // var_dump($_POST);
    $email = $_POST['email'];
    $password = $_POST['password'];
    // oblige à rentrer les infos
    if(empty($email)){
      echo "veuillez saisir un email ";
    } else {
      echo "vous avez saisi : $email";
    }
    if(empty($password)){
      echo " veuillez saisir un mot de passe ";
    } else {
      echo "  $password";
    }
}
?>
<!-- l'action permet de rediriger vers une page et method="post" sert à envoyer vers une base de données -->
<form action="index.php?page=connecter" method="post">
  <div>
    <!-- important : mettre un name pour savoir où a été enregistré la donnée -->
      <label for="exampleInputEmail1" class="form-label mt-4">Adresse Email</label>
      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entrer votre email" name="email">
    </div>
    <div>
      <label for="exampleInputPassword1" class="form-label mt-4">Mot de passe</label>
      <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Entrer votre mot de passe" autocomplete="off" name="password">
  </div>
  <div>
  <button type="submit" class="btn btn-primary mt-4" name="valider">Envoyer</button>
</div>
</form>
