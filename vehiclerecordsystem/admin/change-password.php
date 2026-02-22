<?php
session_start();
error_reporting(0);
require_once('include/config.php');

if(strlen($_SESSION["adminid"])==0) {   
    header('location:logout.php');
} else {
    // Code pour changer le mot de passe 
    if(isset($_POST['submit'])) {
        $password = md5($_POST['password']);
        $newpassword = md5($_POST['newpassword']);
        $email = $_SESSION['email'];

        $sql = "SELECT password FROM tbladmin WHERE email=:email AND password=:password";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if($query->rowCount() > 0) {
            $con = "UPDATE tbladmin SET password=:newpassword WHERE email=:email";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
            $chngpwd1->execute();

            echo "<script>alert('Votre mot de passe a été modifié avec succès');</script>";
        } else {
            echo "<script>alert('Votre mot de passe actuel n’est pas valide');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta name="description" content="Système d'enregistrement des véhicules">
    <title>Système d'enregistrement des véhicules || Changer le mot de passe</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="app sidebar-mini rtl">
    <!-- Navbar-->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>

    <main class="app-content">
        <div class="row">
            <div class="col-md-6">
                <div class="tile">
                    <h2 align="center">Changer le mot de passe</h2>
                    <hr />
                    <div class="tile-body">
                        <form class="row" method="post" name="chngpwd" onsubmit="return valid();">
                            <div class="form-group col-md-12">
                                <label class="control-label">Ancien mot de passe</label>
                                <input type="password" name="password" id="password" placeholder="Ancien mot de passe" class="form-control" autocomplete="off">
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label">Nouveau mot de passe</label>
                                <input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="Nouveau mot de passe" autocomplete="off">
                            </div>
                            <div class="form-group col-md-12">
                                <label class="control-label">Confirmer le mot de passe</label>
                                <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirmer le mot de passe" autocomplete="off" class="form-control">
                            </div>
                            <div class="form-group col-md-4 align-self-end">
                                <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Valider">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts essentiels -->
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="js/plugins/pace.min.js"></script>

    <!-- Vérification mot de passe -->
    <script type="text/javascript">
        function valid() {
            if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
                alert("Le nouveau mot de passe et la confirmation ne correspondent pas !");
                document.chngpwd.confirmpassword.focus();
                return false;
            }
            return true;
        }
    </script>

    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
    </style>
</body>
</html>
<?php } ?>
