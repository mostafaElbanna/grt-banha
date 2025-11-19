<?php 

  // session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
        session_start();
  
    if(isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] === 1 ){
        die("<meta http-equiv='refresh' content='0; url=home.php'> ");
    }/*
    if (isset($_SESSION['Errors'])) {
        $error = $_SESSION['Errors'];
    }*/
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>App</title>
         <link rel="stylesheet" href="css/font-awesome.min.css">
        <link type="text/css" rel="stylesheet" href="css/bootstrap.css">
        <link type="text/css" rel="stylesheet" href="css/appStyle.css">
        <link rel="icon" href="images/logo.ico" type="image/x-icon">
        <!--[if lt IE 9]>
            <script src="../site/js/html5shiv.min.js"></script>
            <script src="../site/js/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <div class="container-fluid">
            <?php 
                include './includes/header.php';
            ?>
            <div class="row">
                <section class="col-xs-12">
                    <div class="col-xs-4 col-xs-offset-4">
                        <div class="login-form">
                            <form action="controllers/LoginController.php" method="post" class="login-validation">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="username" name="username" placeholder="اسم المستخدم">
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="الباسورد">
                                </div>
                                <div class="form-group">
                                    <input type="submit" class="btn bg-primary" id="submit" name="LogInMember" value="دخول">
                                </div>
                                <div class="form-group">
                                    <p><?php if (isset($_SESSION["Errors"])) {
                                            echo $_SESSION["Errors"];
                                            session_destroy();
                                        }?>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
            <?php
                include './includes/footer.php';
            ?>
        </div>
    	<script type="text/javascript" src="js/jquery-1.11.3.min.js"></script>
        <script type="text/javascript" src="js/bootstrap.min.js"></script>
        <script type="text/javascript" src="js/jquery.validate.min.js"></script>
        <script type="text/javascript" src="js/login-validation.js"></script>
    </body>
</html>