<?php 


$id=$_POST['id1'];
//echo $id;

 ?>
<div id="maindiv">
<div id="formdiv">
<h2>أضافه صور للنشاط</h2>
<!--<form  id ="form" enctype="multipart/form-data" action="home.php?page=upload" method="post">
   
<div id="filediv"  style="margin-bottom:15px;"><input name="file[]" type="file" id="file"/></div> <p>(850*400) px</p>
<br><br>
<input type="button" id="add_more" class="upload" value="أضافه العديد من الصور"/>
<input type="hidden" name="id" value="<?php  //echo $_POST['id1']; ?>"> 
<input type="submit" value=" تمام" name="submit" id="upload" class="upload"/>
</form>
<!------- Including PHP Script here ------>
<form method="post" name="multiple_upload_form" id="form" enctype="multipart/form-data" action="home.php?page=upload">
    <input type="hidden" name="image_form_submit" value="1"/>
   
    <input type="file" name="images[]" id="images" multiple >
    <div class="uploading none" id="images_preview" >
        <label>&nbsp;</label>
       
    </div>
    <br /><br />
    <input type="hidden" name="id" value="<?php  echo $_POST['id1']; ?>"> 
    <input type="submit" value=" حفظ" name="submit" id="upload" class="upload"/>
     <div class="add-form-bottom-left" align="left">
                    <div class="form-group">
                        <a href="home.php?page=activities" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
</form>

</div>
</div>
