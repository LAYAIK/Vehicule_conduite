<?php
session_start();
//error_reporting(0);
require_once('include/config.php');
if(strlen($_SESSION["adminid"])==0) {   
    header('location:logout.php');
} else {
    $vehid = $_GET['vehid'];

    if(isset($_POST['submit'])) {
        $brandid = $_POST['brandid'];
        $vehiclename = $_POST['vehiclename'];
        $modelnumber = $_POST['modelnumber'];
        $regnumber = $_POST['regnumber'];
        $vehicletype = $_POST['vehicletype'];
        $vehiclesubtype = $_POST['vehiclesubtype'];
        $varient = $_POST['varient'];
        $transmission = $_POST['transmission'];
        $chasisnum = $_POST['chasisnum'];
        $enginenumber = $_POST['enginenumber'];
        $description = $_POST['description'];

        $sql = "UPDATE tblvehicle SET BrandID=:brandid, VehicleName=:vehiclename, ModelNum=:modelnumber, RegNum=:regnumber, VehicleType=:vehicletype, VehcleSubtype=:vehiclesubtype, Varient=:varient, Transmission=:transmission, ChasisNumber=:chasisnum, EngineNumber=:enginenumber, Description=:description WHERE ID=:vehid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':brandid', $brandid, PDO::PARAM_STR);
        $query->bindParam(':vehiclename', $vehiclename, PDO::PARAM_STR);
        $query->bindParam(':modelnumber', $modelnumber, PDO::PARAM_STR);
        $query->bindParam(':regnumber', $regnumber, PDO::PARAM_STR);
        $query->bindParam(':vehicletype', $vehicletype, PDO::PARAM_STR);
        $query->bindParam(':vehiclesubtype', $vehiclesubtype, PDO::PARAM_STR);
        $query->bindParam(':varient', $varient, PDO::PARAM_STR);
        $query->bindParam(':transmission', $transmission, PDO::PARAM_STR);
        $query->bindParam(':chasisnum', $chasisnum, PDO::PARAM_STR);
        $query->bindParam(':enginenumber', $enginenumber, PDO::PARAM_STR);
        $query->bindParam(':description', $description, PDO::PARAM_STR);
        $query->bindParam(':vehid', $vehid, PDO::PARAM_STR);
        $lastInsertId = $query->execute();

        if($lastInsertId) {
            echo "<script>alert('Les détails du véhicule ont été mis à jour avec succès');</script>";
            echo "<script>window.location.href ='manage-vehicle.php'</script>";
        } else {
            echo "<script>alert('Une erreur est survenue.');</script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta name="description" content="Système d'enregistrement des véhicules">
    <title>Système d'enregistrement des véhicules || Modifier le véhicule</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS principal -->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icons -->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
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
                    <h2 align="center">Modifier le véhicule</h2>
                    <hr />

                    <div class="tile-body">
                        <?php
                        $sql = "SELECT tblvehicle.*, tblbrand.id, tblbrand.BrandName 
                                FROM tblvehicle 
                                JOIN tblbrand ON tblbrand.id=tblvehicle.BrandID  
                                WHERE tblvehicle.ID=:vehid";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':vehid', $vehid, PDO::PARAM_STR);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);

                        if($query->rowCount() > 0) {
                            foreach($results as $result) {
                        ?>
                        <form method="post">
                            <div class="form-group col-md-12">
                                <label class="control-label">Nom de la marque</label>
                                <select class="form-control" name="brandid" required>
                                    <option value="<?php echo $result->id; ?>"><?php echo $result->BrandName; ?></option>
                                    <?php
                                    $sql2 = "SELECT * FROM tblbrand";
                                    $query2 = $dbh->prepare($sql2);
                                    $query2->execute();
                                    $brands = $query2->fetchAll(PDO::FETCH_OBJ);
                                    if($query2->rowCount() > 0) {
                                        foreach($brands as $brand) {
                                    ?>
                                    <option value="<?php echo $brand->id; ?>"><?php echo $brand->BrandName; ?></option>
                                    <?php } } ?>
                                </select>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Nom du véhicule</label>
                                <input class="form-control" name="vehiclename" type="text" value="<?php echo $result->VehicleName; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Numéro de modèle</label>
                                <input class="form-control" name="modelnumber" type="text" value="<?php echo $result->ModelNum; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Numéro d'immatriculation</label>
                                <input class="form-control" name="regnumber" type="text" value="<?php echo $result->RegNum; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Type de véhicule</label>
                                <select class="form-control" name="vehicletype" required>
                                    <option value="<?php echo $result->VehicleType; ?>"><?php echo $result->VehicleType; ?></option>
                                    <option value="Two Wheeler">Deux-roues</option>
                                    <option value="Three Wheeler">Trois-roues</option>
                                    <option value="Four Wheeler">Quatre-roues</option>
                                    <option value="Six Wheeler">Six-roues</option>
                                    <option value="Eight Wheeler">Huit-roues</option>
                                    <option value="Ten Wheeler">Dix-roues</option>
                                    <option value="Others">Autres</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Sous-type de véhicule</label>
                                <input class="form-control" name="vehiclesubtype" type="text" value="<?php echo $result->VehcleSubtype; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Variante</label>
                                <select class="form-control" name="varient" required>
                                    <option value="<?php echo $result->Varient; ?>"><?php echo $result->Varient; ?></option>
                                    <option value="CNG">GNC</option>
                                    <option value="Petrol">Essence</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="Electric">Électrique</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Transmission</label>
                                <select class="form-control" name="transmission" required>
                                    <option value="<?php echo $result->Transmission; ?>"><?php echo $result->Transmission; ?></option>
                                    <option value="Automatic">Automatique</option>
                                    <option value="Manual">Manuelle</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Numéro de châssis</label>
                                <input class="form-control" name="chasisnum" type="text" value="<?php echo $result->ChasisNumber; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Numéro de moteur</label>
                                <input class="form-control" name="enginenumber" type="text" value="<?php echo $result->EngineNumber; ?>" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="control-label">Description</label>
                                <textarea class="form-control" name="description" placeholder="Entrez la description" required><?php echo $result->Description; ?></textarea>
                            </div>

                            <div class="form-group col-md-4 align-self-end">
                                <input type="submit" name="submit" class="btn btn-primary" value="Mettre à jour">
                            </div>
                        </form>
                        <?php } } ?>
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
</body>
</html>

<?php } ?>
