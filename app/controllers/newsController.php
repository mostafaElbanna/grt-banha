<?php

 //session_save_path("/home/users/web/b2830/ipg.rehltycom/cgi-bin/tmp");
     //   session_start();
    

    if( !isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] != 1 )
    {
        die("<meta http-equiv='refresh' content='0; url=index.php'> ");
    }
    #show all news banks ..
    $selectednewss = selectAllnews();
    
    
    # add an news banks ..
    if (isset($_POST['submitnews'])) {
		 // image*****************************************
$j = 0;     // Variable for indexing uploaded image.
$target_path = "../images/";     // Declaring Path for uploaded images.
for ($i = 0; $i < count($_FILES['file']['name']); $i++) {
// Loop to get individual element from the array
$validextensions = array("jpeg", "jpg", "png");      // Extensions which are allowed.
$ext = explode('.', basename($_FILES['file']['name'][$i]));   // Explode file name from dot(.)
$file_extension = end($ext); // Store extensions in the variable.
$target_path = $target_path . md5(uniqid()) . "." . $ext[count($ext) - 1];     // Set the target path with a new name of image.
$j = $j + 1;      // Increment the number of uploaded images according to the files in array.
if (($_FILES["file"]["size"][$i] < 1000000000000000000000)     // Approx. 100kb files can be uploaded.
&& in_array($file_extension, $validextensions)) {
if (move_uploaded_file($_FILES['file']['tmp_name'][$i], $target_path)) {
// If file moved to uploads folder.

$data['image']=$target_path;


//die("<meta http-equiv='refresh' content='0; url=home.php?page=activities'> ");
echo 'folaa';
} else {     //  If File Was Not Moved.
echo $j. ').<span id="error">please try again!.</span><br/><br/>';
}
} else {     //   If File Size And File Type Was Incorrect.
echo $j. ').<span id="error">***Invalid file Size or Type***</span><br/><br/>';
}
}
       
        $data['id'] = "";
        $data['title'] = rtrim(ltrim(htmlentities($_POST['title'])));
        $data['content'] = rtrim(ltrim(htmlentities($_POST['content'])));
        $data['date'] = rtrim(ltrim(htmlentities($_POST['date'])));
		//echo rtrim(ltrim(htmlentities($_POST['file'])));
		
      
      
        
        
        $addednews = insertIntonews($data);
		
        if ($addednews == 1 ) {
           die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }else{
            $_SESSION['newsError'] = "Add error";
           die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }
    }
    
    # delete an news bank ..
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $news_id = $_GET['id'];
		 $activities_id = $_GET['path'];
            unlink($activities_id)or die("Failed to <strong class='highlight'>delete</strong> file");
      
           $deletednews = deleteDataOfOnenews($news_id);
        if ($deletednews == 1) {
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }else{
            $_SESSION['IncubError'] = "error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }
    }
    
    #update an news banks data ..
    if (isset($_POST['updatenews'])) {
        $news_id = $_POST['id'];
        $target_path1="";
        $deletednews = deleteDataOfOnenews($news_id);
      
        // image*****************************************
$j = 0;     // Variable for indexing uploaded image.
$target_path = "../images/";     // Declaring Path for uploaded images.
for ($i = 0; $i < count($_FILES['file']['name']); $i++) {
// Loop to get individual element from the array
$validextensions = array("jpeg", "jpg", "png");      // Extensions which are allowed.
$ext = explode('.', basename($_FILES['file']['name'][$i]));   // Explode file name from dot(.)
$file_extension = end($ext); // Store extensions in the variable.
$target_path = $target_path . md5(uniqid()) . "." . $ext[count($ext) - 1];     // Set the target path with a new name of image.
$j = $j + 1;      // Increment the number of uploaded images according to the files in array.
if (($_FILES["file"]["size"][$i] < 1000000000000000000000)     // Approx. 100kb files can be uploaded.
&& in_array($file_extension, $validextensions)) {
if (move_uploaded_file($_FILES['file']['tmp_name'][$i], $target_path)) {
// If file moved to uploads folder.

$target_path1=$target_path;


//die("<meta http-equiv='refresh' content='0; url=home.php?page=activities'> ");
echo 'folaa';
} else {     //  If File Was Not Moved.
echo $j. ').<span id="error">please try again!.</span><br/><br/>';
}
} else {     //   If File Size And File Type Was Incorrect.
echo $j. ').<span id="error">***Invalid file Size or Type***</span><br/><br/>';
}
}
       
        $data['id'] = "";
        $data['title'] = rtrim(ltrim(htmlentities($_POST['title'])));
        $data['content'] = rtrim(ltrim(htmlentities($_POST['content'])));
        $data['date'] = rtrim(ltrim(htmlentities($_POST['date'])));
		//echo rtrim(ltrim(htmlentities($_POST['file'])));
		if($target_path1==NULL){
	$data['image']=$_POST['image'];
	}
	else{
$data['image']=$target_path1;
	}
       
        $addednews = insertIntonews($data);
		
		
        if ($addednews == 1  ) {
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }else{
            $_SESSION['newsError'] = "Add error";
            die("<meta http-equiv='refresh' content='0; url=../home.php?page=news'> ");
        }
    }
    
    
    function selectAllnews(){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectnewss = new Select("news");
        $selectednewss = $selectnewss->getAllData();
        
        return $selectednewss;
    }
     
    
    function insertIntonews($data){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Insert.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $insertnews = new Insert($data , "news");
        $insertednews = $insertnews->addData();
        return $insertednews;
    }
	
    
    function deleteDataOfOnenews($news_id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Delete.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;

        $deletenews = new Delete("news", "WHERE `id` = $news_id");
        $deletednews = $deletenews->deleteData();
        return $deletednews;
    }

function getnewsNameById($news_id)
        {	
		$dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
       
        
        require_once $fullGeneralPath;		
        
            $query = "SELECT `news_name` FROM `news_banks` WHERE news_id = $news_id ";
            # if the select query succeded will return selected data else will throw exception7
			
            $sql = mysqli_query($this->cxn->handle,$query);
            if (!$sql){ 
               echo '';
            }
            else{
                return $sql;
            }		
        }
        