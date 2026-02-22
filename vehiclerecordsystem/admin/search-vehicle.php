<?php 
error_reporting(0);
include 'include/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta name="description" content="Système d'enregistrement des véhicules">
    <title>Système d'enregistrement des véhicules || Recherche de véhicule</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS principal -->
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <!-- Font-icon css -->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  </head>
  <body class="app sidebar-mini">
    <!-- Navbar-->
    <?php include 'include/header.php'; ?>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <?php include 'include/sidebar.php'; ?>
    <main class="app-content">
      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <h3 class="tile-title">Rechercher un véhicule</h3>
            <div class="tile-body">
              <form class="row" method="post">
                <div class="form-group col-md-6">
                  <label class="control-label">Rechercher par Nom du véhicule, Numéro de modèle ou Numéro d'immatriculation</label>
                  <input type="text" name="searchinputdata" class="form-control" required>
                </div>

                <div class="form-group col-md-4 align-self-end">
                  <input type="submit" name="Submit" id="Submit" class="btn btn-primary" value="Rechercher">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php 
      if(isset($_POST['Submit'])) {
          $searchinput = $_POST['searchinputdata'];
      ?>
      <div class="row">
        <div class="col-md-12">
          <div class="tile">
            <div class="tile-body">
                <h2 align="center">Résultats de recherche pour : <?php echo htmlentities($searchinput); ?></h2>
              <hr />
              <table class="table table-hover table-bordered" id="sampleTable">
                <thead>
                  <tr>
                    <th>N°</th>
                    <th>Nom du véhicule</th>
                    <th>Numéro de modèle</th>
                    <th>Numéro d'immatriculation</th>
                    <th>Type de véhicule</th>
                    <th>Sous-type de véhicule</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT tblvehicle.*, tblbrand.id, tblbrand.BrandName 
                          FROM tblvehicle 
                          JOIN tblbrand ON tblbrand.id = tblvehicle.BrandID
                          WHERE tblvehicle.VehicleName LIKE :search 
                          OR tblvehicle.ModelNum LIKE :search 
                          OR tblvehicle.RegNum LIKE :search";
                  $query = $dbh->prepare($sql);
                  $searchParam = "%$searchinput%";
                  $query->bindParam(':search', $searchParam, PDO::PARAM_STR);
                  $query->execute();
                  $results = $query->fetchAll(PDO::FETCH_OBJ);
                  $cnt = 1;

                  if($query->rowCount() > 0) {
                      foreach($results as $result) {
                  ?>
                  <tr>
                    <td><?php echo $cnt; ?></td>
                    <td><?php echo htmlentities($result->VehicleName); ?></td>
                    <td><?php echo htmlentities($result->ModelNum); ?></td>
                    <td><?php echo htmlentities($result->RegNum); ?></td>
                    <td><?php echo htmlentities($result->VehicleType); ?></td>
                    <td><?php echo htmlentities($result->VehcleSubtype); ?></td>
                    <td>
                      <a href="edit-vehicle.php?vehid=<?php echo htmlentities($result->ID); ?>">
                        <span class="btn btn-success">Modifier</span>
                      </a> | 
                      <a href="manage-vehicle.php?del=<?php echo htmlentities($result->ID); ?>">
                        <span class="btn btn-danger">Supprimer</span>
                      </a>
                    </td>
                  </tr>
                  <?php 
                      $cnt++;
                      } 
                  } else { 
                  ?>
                  <tr>
                    <th colspan="7" style="color:red">Aucun enregistrement trouvé</th>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </main>

    <!-- Scripts essentiels -->
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/plugins/pace.min.js"></script>
    <script type="text/javascript" src="../js/plugins/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="../js/plugins/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">
      $('#sampleTable').DataTable();
    </script>
  </body>
</html>
