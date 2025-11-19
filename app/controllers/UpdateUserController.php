<?php

 //  session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
      //  session_start();
   

    if( !isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] != 1 )
    {
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }

    if(isset($_POST['submitUser'])){
        $deletedUserId = $_POST['id'];
        
        $deletedUser = deleteDataOfOneUser($deletedUserId);
        if ($deletedUser == 1) {
            $data['id'] = "";
            $data['username'] = rtrim(ltrim(htmlentities($_POST['username'])));
            $data['password'] = md5(rtrim(ltrim(htmlentities($_POST['password']))));
            if (isset($_POST['activities'])) {
                $data['activities'] = 1 ;
            }else{
                $data['activities'] = 0;
            }
             if (isset($_POST['news'])) {
                $data['news'] = 1 ;
            }else{
                $data['news'] = 0;
            }
            
            if (isset($_POST['rootAccess'])) {
                $data['root'] = 1; #$_POST['rootAccess'];
            }else{
                $data['root'] = 0;
            }
            
            $addedUser = insertIntoUsers($data);
            if ($addedUser == 1) {
                die("<meta http-equiv='refresh' content='0; url=../home.php?page=managers'> ");
            }else{
                $_SESSION['ManagerAddError'] = "Add error";
                die("<meta http-equiv='refresh' content='0; url=../home.php?page=managers'> ");
            }
        }
    }
    
    
    function deleteDataOfOneUser($deletedUserId){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Delete.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $deleteUser = new Delete("users", "WHERE `id` = $deletedUserId");
        $deletedUser = $deleteUser->deleteData();
        return $deletedUser;
    }

    function insertIntoUsers($data){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Insert.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $insertUser = new Insert($data , "users");
        $insertedUser = $insertUser->addData();
        return $insertedUser;
    }
