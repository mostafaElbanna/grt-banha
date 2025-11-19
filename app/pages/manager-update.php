<?php 
    if (isset($_POST['update'])) {
        $selectedUserId = $_POST['id'];
        $data = getDataFromUserWhere($selectedUserId);
        if (mysqli_num_rows($data) > 0) {
            $data = mysqli_fetch_array($data , MYSQLI_ASSOC);
            #print_r($data);
        }
    }
    
    function getDataFromUserWhere($id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectUser = new Select("users");
        
        $selectedUser = $selectUser->getDataById($id);

        return $selectedUser;
    }
?>
<div class="page-content">
    <p>صفحة المدريرين</p>
</div>
<div class="add-user">
    <div class="update-user-form">
        <form action="controllers/UpdateUserController.php" role="form" class="update-user-validation" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="username" placeholder="اسم اليوزر" value="<?php echo $data['username']; ?>">
            </div>
            <div class="form-group">
                <input type="" class="form-control" name="password" placeholder="الباسوورد بتاع اليوزر" value="<?php echo $data['password']; ?>">
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="activities" <?php if($data['activities'] == 1){
                    echo 'checked';
                } ?>>صلاحيه التعديل على بيانات أنشطه الجمعيه</label>
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="news" <?php if($data['news'] == 1){
                    echo 'checked';
                } ?>>صلاحيه التعديل على بيانات أخبار الجمعيه</label>
            </div>
           
            
            <div class="checkbox">
                <label><input type="checkbox" name="rootAccess"  <?php if($data['root'] == 1){
                    echo 'checked';
                } ?>>صلاحيات التعديل على كل البيانات (ROOT)</label>
            </div>
            <div class="form-group">
                <input type="hidden" class="form-control" name="id" value="<?php echo $data['id']; ?>">
                <input type="submit" class="btn btn-success" name="submitUser" value="تعديل">
            </div>
            <div class="form-group">
                <a href="home.php?page=managers" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
            </div>
        </form>
    </div>
</div>
          