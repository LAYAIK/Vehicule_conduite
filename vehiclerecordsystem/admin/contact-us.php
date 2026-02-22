<?php
session_start();
error_reporting(0);
require_once('include/config.php');

if(strlen($_SESSION["adminid"])==0) {   
    header('location:logout.php');
} else {

    if(isset($_POST['update'])) {
        $abtdetails = $_POST['aboutus'];
        $phonenumber = $_POST['phonenumber'];
        $emailid = $_POST['emailid'];
        $pagetype = "contactus";

        $sql = "UPDATE tblpage SET PageDescription=:abtdetails, Email=:emailid, MobileNumber=:phonenumber WHERE PageType=:pagetype";
        $query = $dbh->prepare($sql);
        $query->bindParam(':abtdetails', $abtdetails, PDO::PARAM_STR);
        $query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
        $query->bindParam(':phonenumber', $phonenumber, PDO::PARAM_STR);
        $query->bindParam(':emailid', $emailid, PDO::PARAM_STR);
        $query->execute();

        echo "<script>alert('Succès : Les détails de la page Contactez-nous ont été mis à jour avec succès');</script>";
        echo "<script>window.location.href='contact-us.php'</script>";
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta name="description" content="Système d'enregistrement des véhicules">
    <title>Système d'enregistrement des véhicules || Contactez-nous</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS principal -->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icons -->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="http://js.nicedit.com/nicEdit-latest.js" type="text/javascript"></script>
    <script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
</head>

<body class="app sidebar-mini rtl">
    <!-- Navbar -->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu -->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>

    <main class="app-content">
        <div class="row">
            <div class="col-md-6">
                <div class="tile">
                    <h2 align="center">Mettre à jour la page Contactez-nous</h2>
                    <hr />

                    <div class="tile-body">
                        <?php
                        $pagetype="contactus";            
                        $sql = "SELECT * FROM tblpage WHERE PageType=:pagetype";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        if($query->rowCount() > 0) {
                            foreach($results as $row) {
                        ?>
                        <form method="post">
                            <div class="form-group col-md-12">
                                <label class="control-label">Description de la page</label>
                                <textarea class="form-control" name="aboutus" required rows="8"><?php echo htmlentities($row->PageDescription);?></textarea>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Numéro de téléphone</label>
                                <input class="form-control" type="text" name="phonenumber" value="<?php echo htmlentities($row->MobileNumber);?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Adresse email</label>
                                <input class="form-control" type="email" name="emailid" value="<?php echo htmlentities($row->Email);?>" required>
                            </div>

                            <div class="form-group col-md-4 align-self-end">
                                <input type="submit" name="update" id="update" class="btn btn-primary" value="Mettre à jour">
                            </div>
                        </form>
                        <?php $cnt=$cnt+1; } } ?>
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
    <script src="../js/plugins/pace.min.js"></script>
    <script type="text/javascript" src="../js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/plugins/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">$('#sampleTable').DataTable();</script>
</body>
</html>
<?php } ?>
