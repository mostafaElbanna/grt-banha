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
								<a href="index.php#portfolio-widget">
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
<!-- Main Slider -->
<section class="slider-container" style="background-image: url(../images/slide-img-1-bg.png);">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="slides">
                                    
                                    <?php
                                    $dir =  dirname(dirname(__FILE__));
          $fullGeneralPath = $dir."/grt-banha/models/General.php";
        $fullSelectPath = $dir."/grt-banha/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        $id=$_GET['id'];
        $selectnewss = new Select("images");
        $selectednewss = $selectnewss->getDataById($id);
        foreach ($selectednewss as $data){
            
                
                echo '<!-- Slide 1 -->
                                        <div id="last" class="slide">
						<div class="slide-image">
							
								<img src="app/';echo $data['image']; echo'" class="img-responsive"  width="850" height="400" />
							
						</div>
					</div>
					
			';
        }
                                  ?>
						
					<!-- Slider navigation -->
					<div class="slides-nextprev-nav">
						<a href="#" class="prev">
							<i class="entypo-right-open-mini"></i>
						</a>
						<a href="#" class="next">
							<i class="entypo-left-open-mini"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>



 <!-- ============================================= start about ======================================= -->
   <section id="about" class="about container">
       <div class="row">
                <div class="col-lg-12">
                   
                    <div class="about-content-down border">
                     <?php
                                    $dir =  dirname(dirname(__FILE__));
           $fullGeneralPath = $dir."/grt-banha/models/General.php";
        $fullSelectPath = $dir."/grt-banha/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        $id=$_GET['id'];
        $selectnewss = new Select("activities");
        $selectednewss = $selectnewss->activaties($id);
        foreach ($selectednewss as $data){
            
          
                
                echo '
                        <h3 align="center">   ';echo $data['name'];
           echo'</h3>
                        <p>  </p>
                        <br>
                        
                        <br>
                        <h3> تاريخ بدايه النشاط:    ';echo $data['start_date'];
           echo' </h3>
                        <p>  </p>
                        <br>
						 <h3> تاريخ نهايه النشاط:   ';echo $data['end_date'];
           echo' </h3>
                        <p>  </p>
                        <br>
                     
                        <h3 > محتوى النشاط : </h3>
                        <h4 style="  line-height: 2; word-spacing: 4px; "> ';echo  str_replace("and",'<br><br>',$data['wasf']);
           echo' </h4>
                    </div>
                    
                </div>
       </div>
   </section>';
		}
   ?>
   <!-- ============================================= end about  ======================================= -->
  
  
	<!-- Footer Widgets -->
<br><br><br>
<?php
                include './includes/footer.php';
            ?> 