<?php

 // session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
       // session_start();
    

    if( !isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] != 1 )
    {
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }
    # to show all users in site to root ..
    $selectedUsers = selectAllUsers();
      
    
    function selectAllUsers(){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectUsers = new Select("users");
        $selectedUsers = $selectUsers->getAllData();
        
        return $selectedUsers;
    }
  