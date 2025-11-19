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
<div class="site-header-container-content">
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
                                                            <a href="index.php?#portfolio-widget">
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
							<li class="active">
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
        
        
   <!-- ============================================= start contact ======================================= -->
   <section id="contact" class="contact container">
       <br> <br>   
       <h2>   <bold>اتصل بنا : </bold></h2>
        
           
              
                <form class="contact-form" method="post" action="">
                    <div class="row">
                        <div class="col-sm-12">
                           <fieldset class="registration-form">
                                      
                             <div class="col-sm-5">
                            <div class="form-group">
                                <input type="text" class="form-control"  name="name"required="required" placeholder=" الاسم ">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" required="required" placeholder="البريد الاكتروني  ">
                            </div>
                               <div class="form-group">
                                   <input type="text" class="form-control"   name="subject" required="required" placeholder="الموضوع">
                            </div>
                              
                            <div class="form-group">
                                <button type="submit"  name = "submit" class="btn btn-danger btn-md">ارسال</button>
                            </div>
                             </div>
                               <div class="col-sm-7">
                                   <textarea name="message" id="message" required="required" class="form-control" rows="8" placeholder="اترك رسالة"></textarea>
                               </div> 
                           </fieldset>
                        </div>
                    </div>
                </form>
         <br><br><br>
         <div id="map" class="row">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3438.800499392989!2d31.186077735456433!3d30.470088331729418!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f7df5a605e1e43%3A0x8dc0edd7c79c4343!2z2KfZhNin2LTYsdin2YHYjCDZgtiz2YUg2KjZhtmH2KfYjCDYqNmG2YfYp9iMINin2YTZgtmE2YrZiNio2YrYqQ!5e0!3m2!1sar!2seg!4v1450982292414" width="950" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
         </div>
    </section>
   <!-- ============================================= end contact ======================================= -->
   
   <br><br><br>
     <?php
	
if(isset($_POST['submit'])){
//header('Content-type: application/json');
	$status = array(
		'type'=>'success',
		'message'=>'تم الأرسال بنجاح!'
	);

    $name = @trim(stripslashes($_POST['name'])); 
    $email = @trim(stripslashes($_POST['email'])); 
    $subject = @trim(stripslashes($_POST['subject'])); 
    $message = @trim(stripslashes($_POST['message'])); 

    $email_from = $email;
//$email_to = 'm.elbana952014@gmail.com';
   $email_to = 'kh@grt-banha.com';

    $body = 'Name: ' . $name . "\n\n" . 'Email: ' . $email . "\n\n" . 'Subject: ' . $subject . "\n\n" . 'Message: ' . $message;

    $success = @mail($email_to, $subject, $body, 'From: <'.$email_from.'>');

   echo json_encode($status);
echo'<script>

    alert("تم ارسال الرساله بنجاح :)");

</script>';
 // die;
die("<meta http-equiv='refresh' content='0; url=http://www.grt-banha.com/contact.php'> ");
}
?>
	<?php
                include './includes/footer.php';
            ?> 