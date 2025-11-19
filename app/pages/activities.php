<div class="page-content">
    <p>صفحة النشاط</p>
</div>
<div class="managers-content">
    <button class="btn btn-success" onclick="addSection();"><i class="fa fa-plus"></i> اضافة نشاط</button>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>مسح</th>
                <th>تعديل</th>
                 <th>مسح صوره</th>
                <th>أضافه صور النشاط</th>
                <th>الوصف</th>
               
                <th>تاريخ الأنتهاء من النشاط</th>
                 <th>تاريخ بدأ النشاط</th>
                   <th>نوع النشاط</th>
                <th>اسم النشاط</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $dir = dirname(dirname(__FILE__));
                $fullPath = $dir."/controllers/activitiesController.php";
                require_once $fullPath;
                
                foreach ($selectedactivitiess as $activities) {
                    $id = $activities['activities_id'];
            ?>
                    <tr>
                        <td><a href="controllers/activitiesController.php?id=<?php echo $id; ?>">حذف</a></td>
                        <form action="home.php?page=activities-update" method="post" role="form">
                        <input type="hidden" name="id" value="<?php echo $id; ?>"> 
                        <td><button name="updateactivities" class="btn btn-info" type="submit" >تعديل</button></td>
                        </form>
                        <form action="home.php?page=image-delete" method="post" role="form">
                        <input type="hidden" name="id" value="<?php echo $id; ?>"> 
                        <td><button name="delete" class="btn btn-info" type="submit" >مسح صوره</button></td>
                        </form>
                        
                        <form action="home.php?page=multiupload" method="post" role="form">
                        <input type="hidden" name="id1" value="<?php echo $id; ?>"> 
                        <td><button name="add" class="btn btn-info" type="submit" >أضافه صور</button></td>
                        </form>
                        
                        <td>
                            <?php 
                            if (!empty($activities['wasf'])) {
                                echo '......';
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>
                      
                          <td>
                            <?php 
                            if (!empty($activities['end_date'])) {
                                echo $activities['end_date'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>  
                       
                        <td>
                            <?php 
                            if (!empty($activities['start_date'])) {
                                echo $activities['start_date'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>
                        
                        
                        <td>
                            <?php 
                            if (!empty($activities['activities_name'])) {
                                echo $activities['activities_name'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>
                         <td>
                            <?php 
                            if (!empty($activities['name'])) {
                                echo $activities['name'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                } 
                ?>
        </tbody>
    </table>
    <?php 
                if (isset($_SESSION["activitiesError"])) {
                    echo $_SESSION["activitiesError"];
                }
    ?>
</div>
<!-- add section -->
<div class="controller" style="display: none;">
    <div class="add-form">
        <form role="form" method="post" action="controllers/activitiesController.php" class="activities-add-validation">
            <div class="add-form-left">
                <div class="form-group">
                 <label>تاريخ أنتهاء النشاط</label>
                    <input type="date" class="form-control" name="end_date"  style="direction:rtl">
                </div>
               
            
                <div class="form-group">
                <label>تفاصيل النشاط</label>
                    <textarea class="form-control"  name="desc" placeholder="تفاصيل النشاط"></textarea>
                </div>
            </div>
            <div class="add-form-right">
                <div class="form-group">
                <label>أسم النشاط</label>
                    <input type="text" class="form-control" name="name" placeholder="أسم النشاط">
                </div>
                <div class="form-group">
                <label>نوع النشاط</label>
        <select  class="select2" name="activitiesName" style="direction:rtl">
  <p align="center"> <option>نوع النشاط</option>
   <option>مساعدات اجتماعيه</option>
   <option>خدمات ثقافيه</option>
   <option>حج وعمره</option>
   <option>بناء منشأت</option>
   <option>مشروعات مختلفه</option>
  <option>مركز الحاسب</option>
   <option>فرع الادوات</option>
   <option>ندوات ومحاضرات</option>
   <option>معسكرات ورحلات</option>
   

</p>
 
  
  
</select></div>
                
                <div class="form-group">
                <label>تاريخ بدأ النشاط</label>
                    <input type="date" class="form-control" name="start_date" style="direction:rtl">
                </div>
            </div>
            <div class="add-form-bottom">
                <div class="add-form-bottom-left" style="clear: both;">
                    <div class="form-group">
                        <a href="home.php?page=activities" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
                <div class="add-form-bottom-right">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" name="submitactivities" ><i class="fa fa-database"></i> حفظ</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
