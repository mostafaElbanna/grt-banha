<div class="page-content">
    <p>صفحة المدريرين</p>
</div>
<div class="managers-content">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>مسح</th>
                <th>تعديل</th>
                <th>اضافة</th>
                
                <th>أنشطه الجمعيه</th>
                <th>أخبار الجمعيه</th>
                 <th>أسم المستخدم</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $dir = dirname(dirname(__FILE__));
                $fullPath = $dir."/controllers/ManagerController.php";
                require_once $fullPath;
                foreach ($selectedUsers as $user) {
                    $id = $user['id'];
            ?>
                    <tr>
                        <td><a href="controllers/DeleteUserController.php?id=<?php echo $id; ?>">حذف</a></td>
                        <form action="home.php?page=manager-update" method="post" role="form">
                        <input type="hidden" name="id" value="<?php echo $id; ?>"> 
                        <td><button name="update" class="btn btn-info" type="submit" >تعديل</button></td>
                        </form>
                        <?php 
                        if ($id == 1) {
                            ?>
                        <td><button class="btn btn-info" type="button" onclick="addUser(); ">اضافة</button></td>
                            <?php
                        }  else {
                            ?>
                            <td></td>
                            <?php
                        }
                        ?>
                      
                      
                       
                        <td><?php 
                            if ($user['activities'] == 1) {
                                echo '<i style="color: #5CB85C;" class="fa fa-check fa-2x"></i>';
                            }else{
                                echo '<i style="color: #D9534F;" class="fa fa-times fa-2x"></i>';
                            }?>
                        </td>
                         <td><?php 
                            if ($user['news'] == 1) {
                                echo '<i style="color: #5CB85C;" class="fa fa-check fa-2x"></i>';
                            }else{
                                echo '<i style="color: #D9534F;" class="fa fa-times fa-2x"></i>';
                            }?>
                        </td>
                        
                        <td><?php echo $user['username']; ?></td>
                    </tr>
                <?php
                } 
                ?>
        </tbody>
    </table>
    <?php 
                if (isset($_SESSION["ManagerError"])) {
                    echo $_SESSION["ManagerError"];
                }
    ?>
</div>
<div class="add-user" style="display: none;">
    <div class="add-user-form">
        <form action="controllers/AddUserController.php" role="form" class="add-user-validation" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="username" placeholder="اسم اليوزر">
            </div>
            <div class="form-group">
                <input type="" class="form-control" name="password" placeholder="الباسوورد بتاع اليوزر">
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="activities">صلاحيه التعديل على أنشطه الجمعيه</label>
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="news">صلاحيه التعديل على أخبار الجمعيه</label>
            </div>
          
           
            <div class="checkbox">
                <label><input type="checkbox" name="rootAccess">صلاحيات التعديل على كل البيانات (ROOT)</label>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-success" name="submitUser" value="حفظ">
            </div>
             <div class="form-group">
                        <a href="home.php?page=managers" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                   
            </div>
        </form>
    </div>
</div>
     