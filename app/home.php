<?php

  // session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
        session_start();
 

    if( !isset($_SESSION['LoggedIn']) ){
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }else{
        ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo $_SESSION['Username']; ?></title>
        <link rel="stylesheet" href="css/font-awesome.min.css">
        <link type="text/css" rel="stylesheet" href="css/bootstrap.css">
        <link type="text/css" rel="stylesheet" href="css/appStyle.css">
        <link type="text/css" rel="stylesheet" href="css/home-page-style.css">
        <link type="text/css" rel="stylesheet" href="css/style-upload.css">
         <link rel="icon" href="images/logo.ico" type="image/x-icon">
        <!--[if lt IE 9]>
            <script src="js/html5shiv.min.js"></script>
            <script src="js/respond.min.js"></script>
        <![endif]-->
    </head>
    <body>
        <div class="container-fluid">
            <?php 
                include './includes/header.php';
            ?>
            <div class="row">
                <section class="col-xs-12">
                    <div class="content">
                        <div class="col-xs-10">
                            <div class="left">
                                <div class="left-content">
                                    <?php 
                                        if (@$_GET['page']) {
                                            $url = "pages/".$_GET['page'].".php";
                                            if (is_file($url)) {
                                                include $url;
                                            }else{
                                                echo 'requested file not found !';
                                            }
                                        }else{
                                            include './pages/main.php';
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-2">
                            <div class="right ">
                                <div class="nav border">
                                    <ul>
                                        <?php 
                                            if (isset($_SESSION['activities'])) {
                                                if ($_SESSION['activities'] == 1){
                                                ?>
                                                <li><a href="?page=activities">الانشطه </a></li>
                                                <?php
                                                }
                                            }
                                        ?>
                                       
                                        <?php 
                                            if (isset($_SESSION['news'])) {
                                                if ($_SESSION['news'] == 1){
                                                ?>
                                                <li><a href="?page=news">أخبار </a></li>
                                                <?php
                                                }
                                            }
                                        ?>
                                      
                                        
                                        <?php 
                                            if (isset($_SESSION['Root'])) {
                                                if ($_SESSION['Root'] == 1){
                                                ?>
                                                <li><a href="?page=managers">المديرين</a></li>
                                                <?php
                                                }
                                            }
                                        ?>
                                    </ul>
                                </div>
                            </div>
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
        <script type="text/javascript" src="js/main.js"></script>
         <script type="text/javascript" src="js/script.js"></script>
        <script type="text/javascript" src="js/jquery.validate.min.js"></script>
        <script type="text/javascript" src="js/doctor-validation.js"></script>
        <script type="text/javascript" src="js/pharma-validation.js"></script>
        <script type="text/javascript" src="js/incub-validation.js"></script>
        <script type="text/javascript" src="js/blood-validation.js"></script>
        <script type="text/javascript" src="js/care-validation.js"></script>
        <script type="text/javascript" src="js/labs-validation.js"></script>
        <script type="text/javascript" src="js/center-validation.js"></script>
        <script type="text/javascript" src="js/hospitals-validation.js"></script>
        <script type="text/javascript" src="js/add-user-validation.js"></script>
        <script type="text/javascript" src="js/update-user-validation.js"></script>
        <script type="text/javascript" src="js/hosDocs-validation.js"></script>
    </body>
</html>
<?php 
    }

    