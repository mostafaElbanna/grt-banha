<?php

    // session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
     //   session_start();
  

    if( !isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] != 1 )
    {
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }
    #show all activities banks ..
   
    
    
   
    # delete an activities bank ..
    if (isset($_GET['path'])) {
        $activities_id = $_GET['path'];
            unlink("../".$activities_id)or die("Failed to <strong class='highlight'>delete</strong> file");
           $deletedactivities = deleteDataOfOneactivities($activities_id);
        if ($deletedactivities == 1) {
          die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }else{
            $_SESSION['IncubError'] = "error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }
    }
    
   
    
    function selectAllactivities($id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectactivitiess = new Select("images");
        $selectedactivitiess = $selectactivitiess->getimageDataById($id);
        
        return $selectedactivitiess;
    }
     
    
   
	
    
    function deleteDataOfOneactivities($path){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Delete.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;

        $deleteactivities = new Delete("images", "WHERE `image` = \"$path\"");
        $deletedactivities = $deleteactivities->deleteData();
		
        return $deletedactivities;
    }

function getactivitiesById($activities_id)
        {	
		$dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
       
        
        require_once $fullGeneralPath;		
        
            $query = "SELECT `image` FROM `images` WHERE id_activities = $activities_id ";
            # if the select query succeded will return selected data else will throw exception7
			
            $sql = mysqli_query($this->cxn->handle,$query);
            if (!$sql){ 
               echo '';
            }
            else{
                return $sql;
            }		
        }
        