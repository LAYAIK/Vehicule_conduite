<?php 
session_start();
error_reporting(0);
require_once('include/config.php');
$msg = ""; 

if(isset($_POST['submit'])) {
  $email = trim($_POST['email']);
  $password = md5(($_POST['password']));

  if($email != "" && $password != "") {
    try {
      $query = "select id, name, email, mobile, password from tbladmin where email=:email and password=:password";
      $stmt = $dbh->prepare($query);
      $stmt->bindParam('email', $email, PDO::PARAM_STR);
      $stmt->bindValue('password', $password, PDO::PARAM_STR);
      $stmt->execute();

      $count = $stmt->rowCount();
      $row   = $stmt->fetch(PDO::FETCH_ASSOC);

      if($count == 1 && !empty($row)) {
        $_SESSION['adminid'] = $row['id'];
        $_SESSION['email']   = $row['email'];
        $_SESSION['name']    = $row['fname'];
        header("location: dashboard.php");
      } else {
        $msg = "Nom d’utilisateur ou mot de passe incorrect !";
      }
    } catch (PDOException $e) {
      echo "Erreur : ".$e->getMessage();
    }
  } else {
    $msg = "Tous les champs sont obligatoires !";
  }
}

// Mot de passe oublié
if(isset($_POST['reset'])) {
  $email = $_POST['femail'];
  $mobile = $_POST['fmobno'];
  $newpassword = md5($_POST['newpwd']);

  $sql ="SELECT email FROM tbladmin WHERE email=:email and mobile=:mobile";
  $query= $dbh->prepare($sql);
  $query->bindParam(':email', $email, PDO::PARAM_STR);
  $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
  $query->execute();

  if($query->rowCount() > 0) {
    $con="update tbladmin set password=:newpassword where email=:email and mobile=:mobile";
    $chngpwd1 = $dbh->prepare($con);
    $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
    $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
    $chngpwd1->execute();
    echo "<script>alert('Votre mot de passe a été modifié avec succès');</script>";
  } else {
    echo "<script>alert('Adresse email ou numéro de téléphone invalide');</script>"; 
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" type="text/css" href="../css/main.css">
  <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

  <title>Connexion - Administration du système de véhicules</title>
</head>

<body>

<section class="material-half-bg">
  <div class="cover"></div>
</section>

<section class="login-content">
  <div class="logo">
    <h1>Système d’enregistrement des véhicules</h1>
  </div>

  <div class="login-box">

    <!-- FORMULAIRE DE CONNEXION -->
    <form class="login-form" method="post">
      <h3 class="login-head">
        <i class="fa fa-lg fa-fw fa-user"></i> Connexion | Administrateur
      </h3>

      <?php 
      if($error){ ?>
        <div class="errorWrap"><strong>ERREUR</strong> : <?php echo htmlentities($error); ?></div>
      <?php } 
      else if($msg){ ?>
        <div style="color:red"><strong>Erreur</strong> : <?php echo htmlentities($msg); ?></div>
      <?php } ?>

      <div class="form-group">
        <label class="control-label">NOM D’UTILISATEUR</label>
        <input class="form-control" name="email" type="text" placeholder="Adresse email" autofocus>
      </div>

      <div class="form-group">
        <label class="control-label">MOT DE PASSE</label>
        <input class="form-control" name="password" type="password" placeholder="Mot de passe">
      </div>

      <div class="form-group">
        <p class="semibold-text mb-2">
          <a href="#" data-toggle="flip">Mot de passe oublié ?</a>
        </p>
      </div>

      <div class="form-group btn-container">
        <input type="submit" name="submit" value="SE CONNECTER" class="btn btn-primary btn-block">
        <a href="../index.php" class="btn btn-info btn-block">Page d’accueil</a>
      </div>
    </form>

    <!-- FORMULAIRE MOT DE PASSE OUBLIÉ -->
    <form class="forget-form" method="post">
      <h3 class="login-head">
        <i class="fa fa-lg fa-fw fa-lock"></i> Mot de passe oublié
      </h3>

      <div class="form-group">
        <label class="control-label">EMAIL</label>
        <input class="form-control" type="text" placeholder="Adresse email" name="femail" required>
      </div>

      <div class="form-group">
        <label class="control-label">NUMÉRO DE TÉLÉPHONE</label>
        <input class="form-control" type="text" placeholder="Numéro de téléphone" name="fmobno" required>
      </div>

      <div class="form-group">
        <label class="control-label">NOUVEAU MOT DE PASSE</label>
        <input class="form-control" type="password" placeholder="Nouveau mot de passe" name="newpwd" required>
      </div>

      <div class="form-group btn-container">
        <button class="btn btn-primary btn-block" type="submit" name="reset">
          <i class="fa fa-unlock fa-lg fa-fw"></i> RÉINITIALISER
        </button>
      </div>

      <div class="form-group mt-3">
        <p class="semibold-text mb-0">
          <a href="#" data-toggle="flip">
            <i class="fa fa-angle-left fa-fw"></i> Retour à la connexion
          </a>
        </p>
      </div>
    </form>

  </div>
</section>

<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script src="../js/plugins/pace.min.js"></script>

<script>
  $('.login-content [data-toggle="flip"]').click(function() {
    $('.login-box').toggleClass('flipped');
    return false;
  });
</script>

</body>
</html>
