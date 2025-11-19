<!DOCTYPE html>
<html lang="ar">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">

	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="description" content="Neon Admin Panel" />
	<meta name="author" content="" />

	<title> جمعية رعاية طلاب الجامعات والمعاهد العليا بالقليوبية </title>

	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/font-icons/entypo/css/entypo.css">
	<link rel="stylesheet" href="css/neon-front.css">
	<link rel="stylesheet" href="css/neon-rtl.css">
	<link rel="stylesheet" href="css/custom-front.css">
     <link rel="icon" href="../app/images/logo.ico" type="image/x-icon">

	<script src="js/jquery-1.11.0.min.js"></script>
	<script>$.noConflict();</script>

</head>
<body>

<div class="wrap">
	
	<!-- Logo and Navigation -->
<div class="site-header-container">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<header class="site-header">
					<section class="site-logo">
                                            <a href="index.php">
							  جمعية رعاية طلاب الجامعات والمعاهد العليا بالقليوبية 
						</a>		
					</section>
					<nav class="site-nav">
						<ul class="main-menu hidden-xs" id="main-menu">
							<li>
                                                            <a href="index.php">
									<span>الرئيسية</span>
								</a>
							</li>
							<li>
								<a data-scroll href="index.php#portfolio-widget">
									<span> خدماتنا</span>
								</a>
							</li>
							<li>
                                                            <a href="lastwork.php">
									<span>الانشطة السابقة</span>
								</a>
							</li>
							<li>
                                                            <a href="about.php">
									<span>عن الجمعية </span>
								</a>
							</li>
							<li>
                                                            <a href="contact.php">
									<span>اتصل بنا </span>
								</a>
							</li>
						</ul>
						<div class="visible-xs">
							<a href="#" class="menu-trigger">
								<i class="entypo-menu"></i>
							</a>
						</div>
					</nav>
				</header>
			</div>
		</div>
	</div>
</div>
        
       <!-- Portfolio -->
<section id="portfolio-widget" class="portfolio-widget">
	<div class="container">
		<div class="row">
                    
                     <?php
					// echo $_GET['kind'];
                                    $dir =  dirname(dirname(__FILE__));
           $fullGeneralPath = $dir."/grt-banha/models/General.php";
        $fullSelectPath = $dir."/grt-banha/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectactivitiess = new Select("activities");
         $images = new Select("images");
        $selectedactivitiess = $selectactivitiess->getDataByName($_GET['kind']);
        foreach ($selectedactivitiess as $data){
            
             $imagesall =  $images->getDataById($data['activities_id']);
             foreach ( $imagesall as $img){
                $arrayimages=$img['image'];
                 
             }
 if (!strtotime($data['end_date'])){
			   echo '<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="prtofolio.php?id='; echo$data['activities_id'] ;echo'" class="image">
                                        
						<img src="app/'; echo $arrayimages; echo'" class="img-rounded"  />
					</a>
					<h4>
						<a href="prtofolio.php?id='; echo$data['activities_id'] ;echo'" class="name"> '; echo $data['name']; echo'</a>
					</h4>
				</div>
			</div>';
			   
			   }
			   
		   else{
           //  echo $arrayimages ;
		   $date1=date_create(date("Y-m-d"));
$date2=date_create($data['end_date']);
$diff=date_diff($date1,$date2);
$test= $diff->format("%R%a");
if($test>0){
            echo '<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="prtofolio.php?id='; echo$data['activities_id'] ;echo'" class="image">
                                        
						<img src="app/'; echo $arrayimages; echo'" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
						<a href="prtofolio.php?id='; echo$data['activities_id'] ;echo'" class="name"> '; echo $data['name']; echo'</a>
					</h4>
				</div>
			</div>';
}
            
        }
}
        ?>
			
	</div>
	</div>
</section>
<br><br><br><br><br><br><br><br>

	<!-- Footer Widgets -->
<?php
                include './includes/footer.php';
            ?> 