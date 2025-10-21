<?php
if (isset($_POST['transmettre'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $radio = $_POST['radio'];

    if (empty($email)) {
        echo "veuillez saisir un email ";
    } else {
        echo "vous avez saisi : $email";
    }
    if (empty($password)) {
        echo " veuillez saisir un mot de passe ";
    } else {
        echo "  $password";
    }
    if (empty($nom)) {
        echo " veuillez saisir un nom ";
    } else {
        echo "  $nom";
    }
    if (empty($prenom)) {
        echo " veuillez saisir un prenom ";
    } else {
        echo "  $prenom";
    }
    if (empty($radio)) {
        echo " veuillez choisir un genre ";
    } else {
        echo "  $radio";
    }

    //on protège l'inscription en vérifiant que les données ne sont pas vides 
    if ((!empty($email)) && (!empty($password)) && (!empty($nom)) && (!empty($prenom))) {
      // on prépare une requête d'insertion qui associe une colonne de la table avec une donnée
        $sql = $dbh->prepare("INSERT INTO user(`nom`, `prenom`, `email`, `password`) VALUES (:nom, :prenom, :email, :password)");
        //j'associe une variable de la requête avec une variable php en précisant son type 
        $sql->bindParam(':nom', $nom, PDO::PARAM_STR);
        $sql->bindParam(':prenom', $prenom, PDO::PARAM_STR);
        $sql->bindParam(':email', $email, PDO::PARAM_STR);
        $sql->bindParam(':password', $password, PDO::PARAM_STR);

        // j'execute la requête préparée et je mets le résultat dans $r
        $r = $sql->execute();
        if($r){
          echo "  inscription réussie !";
        } else {
          echo "  echec de l'inscription";
        }
    }
}

?>
<h1 class="text-secondary text-center">Inscription</h1>
<form action="index.php?page=signup" method="post">
  <div class="col-12 col-md-6">
    <div>
      <label for="exampleInputNom1" class="form-label mt-4">Nom</label>
      <input name="nom" type="text" class="form-control" id="exampleInputNom1" aria-describedby="NomHelp" placeholder="Entrer votre nom">
    </div>
    <div>
      <label for="exampleInputPrenom1" class="form-label mt-4">Prénom</label>
      <input name="prenom" type="text" class="form-control" id="exampleInputPrenom1" aria-describedby="PrenomHelp" placeholder="Entrer votre prénom">
    </div>
  </div>
  <div class="col-12 col-md-6">
    <div>
      <label for="exampleInputEmail1" class="form-label mt-4">Adresse Email</label>
      <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entrer votre email">
    </div>
    <div>
      <label for="exampleInputPassword1" class="form-label mt-4">Mot de Passe</label>
      <input name="password" type="password" class="form-control" id="exampleInputPassword1" placeholder="Entrer votre mot de passe" autocomplete="off">
    </div>
    <div>
    <legend class="mt-4">Genre</legend>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radio" id="GenreM" value="option1" checked="">
        <label class="form-check-label" for="GenreM">
          Homme
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radio" id="GenreF" value="option2">
        <label class="form-check-label" for="GenreF">
          Femme
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="radio" id="GenreAutre" value="option3">
        <label class="form-check-label" for="GenreAutre">
          Autre
        </label>
      </div>
    </div>
</div>
<div>
    <button name="transmettre" type="submit" class="btn btn-primary mt-4">Envoyer</button>
</div>
</form>
