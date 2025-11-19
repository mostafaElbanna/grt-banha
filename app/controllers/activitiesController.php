<?php

  // session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
      //  session_start();
   

    if( !isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] != 1 )
    {
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }
    #show all activities banks ..
    $selectedactivitiess = selectAllactivities();
    
    
    # add an activities banks ..
    if (isset($_POST['submitactivities'])) {
        $data['activities_id'] = "";
        $data['activities_name'] = rtrim(ltrim(htmlentities($_POST['activitiesName'])));
        $data['name'] = rtrim(ltrim(htmlentities($_POST['name'])));
        $data['start_date'] = rtrim(ltrim(htmlentities($_POST['start_date'])));
        $data['end_date'] = rtrim(ltrim(htmlentities($_POST['end_date'])));
       
       $data['wasf'] = rtrim(ltrim(htmlentities($_POST['desc'])));
        
        
        $addedactivities = insertIntoactivities($data);
		
        if ($addedactivities == 1 ) {
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }else{
            $_SESSION['activitiesError'] = "Add error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }
    }
    
    # delete an activities bank ..
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $activities_id = $_GET['id'];
      
           $deletedactivities = deleteDataOfOneactivities($activities_id);
        if ($deletedactivities == 1) {
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }else{
            $_SESSION['IncubError'] = "error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }
    }
    
    #update an activities banks data ..
    if (isset($_POST['updateactivities'])) {
        $activities_id = $_POST['activities_id'];
        
        $deletedactivities = deleteDataOfOneactivities($activities_id);
      
        $data['activities_id'] = $_POST['activities_id'];
        $data['activities_name'] = rtrim(ltrim(htmlentities($_POST['activitiesName'])));
        $data['name'] = rtrim(ltrim(htmlentities($_POST['name'])));
        $data['start_date'] = rtrim(ltrim(htmlentities($_POST['start_date'])));
        $data['end_date'] = rtrim(ltrim(htmlentities($_POST['end_date'])));
        $data['wasf'] = rtrim(ltrim(htmlentities($_POST['desc'])));
       
        $addedactivities = insertIntoactivities($data);
		
		
        if ($addedactivities == 1  ) {
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }else{
            $_SESSION['activitiesError'] = "Add error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=activities'> ");
        }
    }
    
    
    function selectAllactivities(){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectactivitiess = new Select("activities");
        $selectedactivitiess = $selectactivitiess->getAllData();
        
        return $selectedactivitiess;
    }
     
    
    function insertIntoactivities($data){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Insert.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $insertactivities = new Insert($data , "activities");
        $insertedactivities = $insertactivities->addData();
        return $insertedactivities;
    }
	
    
    function deleteDataOfOneactivities($activities_id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Delete.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;

        $deleteactivities = new Delete("activities", "WHERE `activities_id` = $activities_id");
        $deletedactivities = $deleteactivities->deleteData();
        return $deletedactivities;
    }

function getactivitiesNameById($activities_id)
        {	
		$dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
       
        
        require_once $fullGeneralPath;		
        
            $query = "SELECT `activities_name` FROM `activities_banks` WHERE activities_id = $activities_id ";
            # if the select query succeded will return selected data else will throw exception7
			
            $sql = mysqli_query($this->cxn->handle,$query);
            if (!$sql){ 
               echo '';
            }
            else{
                return $sql;
            }		
        }
        