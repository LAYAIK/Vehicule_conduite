<?php
session_start();
error_reporting(0);
require_once('admin/include/config.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
   <!-- basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- site metas -->
   <title>Système d’Enregistrement des Véhicules || Page d’accueil</title>

   <!-- bootstrap css -->
   <link rel="stylesheet" type="text/css" href="css1/bootstrap.min.css">
   <link rel="stylesheet" type="text/css" href="css1/style.css">
   <link rel="stylesheet" href="css1/responsive.css">
   <link rel="icon" href="images/fevicon.png" type="image/gif" />

   <!-- font css -->
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="css1/jquery.mCustomScrollbar.min.css">
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
</head>

<body>

<!-- header section start -->
<div class="header_section">
   <div class="container">
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
         <strong style="color:white;font-size:20px;">
            Système d’Enregistrement des Véhicules
         </strong>

         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
         </button>

         <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
               <li class="nav-item">
                  <a class="nav-link" href="index.php">Accueil</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="admin/index.php">Administration</a>
               </li>
            </ul>
         </div>
      </nav>
   </div>
</div>
<!-- header section end -->

<!-- banner section start -->
<div class="banner_section layout_padding">
   <div class="container">
      <div class="row">
         <div class="col-md-6">
            <div id="banner_slider" class="carousel slide" data-ride="carousel">
               <div class="carousel-inner">

                  <div class="carousel-item active">
                     <div class="banner_taital_main">
                        <h1 class="banner_taital">
                           Enregistrement des véhicules <br>
                           <span style="color:#fe5b29;">Pour vous</span>
                        </h1>
                        <p class="banner_text">
                           Il existe de nombreuses variantes de textes, mais la majorité a été modifiée.
                        </p>
                     </div>
                  </div>

                  <div class="carousel-item">
                     <div class="banner_taital_main">
                        <h1 class="banner_taital">
                           Enregistrement des véhicules <br>
                           <span style="color:#fe5b29;">Pour vous</span>
                        </h1>
                        <p class="banner_text">
                           Il existe de nombreuses variantes de textes, mais la majorité a été modifiée.
                        </p>
                     </div>
                  </div>

               </div>
            </div>
         </div>

         <div class="col-md-6">
            <div class="banner_img">
               <img src="images/banner-img.png">
            </div>
         </div>
      </div>
   </div>
</div>
<!-- banner section end -->

<!-- about section start -->
<div class="about_section layout_padding">
   <div class="container">
      <div class="about_section_2">
         <div class="row">

            <div class="col-md-6">
               <div class="image_iman">
                  <img src="images/about-img.png" class="about_img">
               </div>
            </div>

            <div class="col-md-6">
               <div class="about_taital_box">
                  <h1 class="about_taital">
                     À propos <span style="color:#fe5b29;">de nous</span>
                  </h1>
                  <p class="about_text">
                     <?php
                     $pagetype="aboutus";
                     $sql="SELECT * FROM tblpage WHERE PageType=:pagetype";
                     $query=$dbh->prepare($sql);
                     $query->bindParam(':pagetype',$pagetype,PDO::PARAM_STR);
                     $query->execute();
                     $results=$query->fetchAll(PDO::FETCH_OBJ);
                     foreach($results as $row){
                        echo $row->PageDescription;
                     }
                     ?>
                  </p>
               </div>
            </div>

         </div>
      </div>
   </div>
</div>
<!-- about section end -->

<!-- search section start -->
<div class="search_section">
   <div class="container">
      <h1 class="search_taital">
         Rechercher par nom du véhicule, numéro d’immatriculation ou modèle
      </h1>

      <form method="post">
         <div class="row">
            <div class="col-md-8">
               <input type="text" name="searchinputdata" class="form-control"
               placeholder="Rechercher par nom, immatriculation ou modèle" required>
            </div>
            <div class="col-md-4">
               <input type="submit" name="Submit" class="btn btn-primary" value="Rechercher">
            </div>
         </div>
      </form>
   </div>
</div>
<!-- search section end -->

<!-- result section start -->
<div class="gallery_section layout_padding">
   <div class="container">

<?php if(isset($_POST['Submit'])) {
$searchinput=$_POST['searchinputdata'];
?>

<h1 class="gallery_taital">
   Résultats de recherche pour : <?php echo htmlentities($searchinput); ?>
</h1>

<?php
$sql="SELECT tblvehicle.*, tblbrand.BrandName 
FROM tblvehicle 
JOIN tblbrand ON tblbrand.id=tblvehicle.BrandID
WHERE tblvehicle.VehicleName LIKE '$searchinput'
OR tblvehicle.ModelNum LIKE '$searchinput'
OR tblvehicle.RegNum LIKE '$searchinput'";
$query=$dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount()>0){
foreach($results as $result){
?>

<div class="gallery_box">
   <h3><?php echo $result->VehicleName; ?></h3>
   <p><b>Marque :</b> <?php echo $result->BrandName; ?></p>
   <p><b>Numéro de modèle :</b> <?php echo $result->ModelNum; ?></p>
   <p><b>Immatriculation :</b> <?php echo $result->RegNum; ?></p>
   <p><b>Type de véhicule :</b> <?php echo $result->VehicleType; ?></p>
   <p><b>Sous-type :</b> <?php echo $result->VehcleSubtype; ?></p>
   <p><b>Variante :</b> <?php echo $result->Varient; ?></p>
   <p><b>Transmission :</b> <?php echo $result->Transmission; ?></p>
   <p><b>Numéro de châssis :</b> <?php echo $result->ChasisNumber; ?></p>
   <p><b>Numéro moteur :</b> <?php echo $result->EngineNumber; ?></p>
   <p><?php echo $result->Description; ?></p>
</div>

<?php }} else { ?>
<p style="color:red;">Aucun enregistrement trouvé</p>
<?php }} ?>

</div>
</div>
<!-- result section end -->

<!-- footer -->
<div class="copyright_section">
   <p class="copyright_text">
      Système d’Enregistrement des Véhicules
   </p>
</div>

</body>
</html>
