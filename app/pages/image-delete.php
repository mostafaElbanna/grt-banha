<div class="page-content">
    <p>صور النشاط</p>
</div>
<div class="managers-content">
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>مسح</th>
                
                <th>الصوره</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $dir = dirname(dirname(__FILE__));
                $fullPath = $dir."/controllers/imagesController.php";
                require_once $fullPath;
               $selectedactivitiess= selectAllactivities($_POST['id']);
                foreach ($selectedactivitiess as $images) {
                   // $id = $images['images_id'];
            ?>
                    <tr>
                        <td><a href="controllers/imagesController.php?path=<?php echo $images['image']; ?>">حذف</a></td>
                        
                        
                        <td>
                            <?php 
                            if (!empty($images['image'])) {
                                echo '<img src="';echo $images['image']; echo'" width="50" height="50">';
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                       
                    </tr>
                <?php
                } 
                ?>
        </tbody>
    </table>
    <?php 
                if (isset($_SESSION["imagesError"])) {
                    echo $_SESSION["imagesError"];
                }
    ?>
    <div class="add-form-bottom-left" style="clear: both; text-align:center">
                    <div class="form-group">
                        <a href="home.php?page=activities" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
</div>

