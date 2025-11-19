<div class="row">
    <header class="col-xs-12">
       
        <div class="col-xs-5 col-xs-offset-1">
            <div class="welcom">
                <p>
                    <?php 
                        if( isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] === 1 ){
                          //  echo "منور يا " . $_SESSION['Username'];
                        }else{
                           // echo 'منور يا أسطى';
                        }
                    ?>
                </p>
                <div class="logout">
                    <?php
                        if( isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] === 1 ){
                            echo "<a href='logout.php'>تسجيل الخروج</a>";
                        }else{
                           // echo 'منور يا أسطى';
                        }
                    ?>
                </div>
            </div>
        </div>
         <div class="col-xs-3 col-xs-offset-2">
            <div class="logo">
                <img src="images/logo.png" width="300" height="100" >
            </div>
        </div>
    </header>
</div>
