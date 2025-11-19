<?php
if (isset($_POST['submit'])) {
	
$id=$_POST['id'];
 $images_arr = array();
    foreach($_FILES['images']['name'] as $key=>$val){
        //upload and stored images
        $target_dir = "images/";
        $target_file = $target_dir.$_FILES['images']['name'][$key];
		$data['id_activities']=$id;
$data['image']=$target_file;
insertIntoImages($data);
        if(move_uploaded_file($_FILES['images']['tmp_name'][$key],$target_file)){
            $images_arr[] = $target_file;
        }
    }


}
 function insertIntoImages($data){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Insert.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $insertUser = new Insert($data , "images");
        $insertedUser = $insertUser->addData();
        return $insertedUser;
    }
	
die("<meta http-equiv='refresh' content='0; url=home.php?page=activities'> ");
?>