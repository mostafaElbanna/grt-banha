<?php 
    if (isset($_POST['updateactivities'])) {
        $activities_id = $_POST['id'];
        $data = getDataFromactivitiessWhere($activities_id);
        if (mysqli_num_rows($data) > 0) {
            $data = mysqli_fetch_array($data , MYSQLI_ASSOC);
           // print_r($data);
        }
    }
    
    function getDataFromactivitiessWhere($activities_id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectactivities = new Select("activities");
        
        $selectedactivities = $selectactivities->getactivitiesDataById($activities_id);

        return $selectedactivities;
    }
?>
<!-- update section -->
<div class="controller">
    <div class="add-form">
        <form role="form" method="post" action="controllers/activitiesController.php" class="activities-add-validation">
            <div class="add-form-left">
               
                  
                <div class="form-group">
                 <label>تاريخ أنتهاء النشاط</label>
                    <input type="text" class="form-control" name="end_date" value="<?php 
                    if (isset( $data['end_date'] )) {
                        echo $data['end_date'] ;
                    }
                    ?>" placeholder="تاريخ أنتهاء النشاط">
                </div>
                <div class="form-group">
                   <label>تفاصيل النشاط</label>
                    <textarea class="form-control" rows="2" name="desc" placeholder="">
                        <?php 
                        if (isset( $data['wasf'] )) {
                            echo $data['wasf'] ;
                        }
                        ?>
                    </textarea>
                </div>
                
            </div>
            <div class="add-form-right">
                <div class="form-group">
                <label>أسم النشاط</label>
                    <input type="text" class="form-control" name="name" value="<?php 
                    if (isset( $data['name'] )) {
                        echo $data['name'] ;
                    }
                    ?>" placeholder="أسم النشاط">
                </div>
                <div class="form-group">
                <label>نوع النشاط</label>
        <select  class="select2" name="activitiesName" style="direction:rtl" selected="<?php   echo  $data['activities_name'] ; ?>">
  <p align="center">
    <option <?php if($data['activities_name'] == 'مساعدات اجتماعيه') echo"selected"; ?>>مساعدات اجتماعيه</option>
   <option <?php if($data['activities_name'] == 'خدمات ثقافيه') echo"selected"; ?> >خدمات ثقافيه</option>
   <option <?php if($data['activities_name'] == 'حج وعمره') echo"selected"; ?> >حج وعمره</option>
   <option <?php if($data['activities_name'] == 'بناء منشأت') echo"selected"; ?> >بناء منشأت</option>
   <option  <?php if($data['activities_name'] == 'مشروعات مختلفه') echo"selected"; ?> >مشروعات مختلفه</option>
  <option  <?php if($data['activities_name'] == 'مركز الحاسب') echo"selected"; ?>>مركز الحاسب</option>
   <option <?php if($data['activities_name'] == 'فرع الادوات') echo"selected"; ?>>فرع الادوات</option>
   <option <?php if($data['activities_name'] == 'ندوات ومحاضرات') echo"selected"; ?>>ندوات ومحاضرات</option>
   <option <?php if($data['activities_name'] == 'معسكرات ورحلات') echo"selected"; ?>>معسكرات ورحلات</option>
   

</p>
 
  
  
</select></div>
                <div class="form-group">
                 <label>تاريخ بدأ النشاط</label>
                    <input type="text" class="form-control" name="start_date" value="<?php 
                    if (isset( $data['start_date'] )) {
                        echo $data['start_date'] ;
                    }
                    ?>" placeholder="تاريخ بدأ النشاط">
                </div>
                
            </div>
            <div class="add-form-bottom">
                <div class="add-form-bottom-left">
                    <div class="form-group">
                        <input type="hidden" name="activities_id" value="<?php echo $activities_id;?>">
                        <button type="submit" class="btn btn-primary" name="updateactivities" ><i class="fa fa-database"></i> حفظ</button>
                    </div>
                    <div class="form-group">
                        <a href="home.php?page=activities" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>