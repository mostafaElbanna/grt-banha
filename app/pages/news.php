<div class="page-content">
    <p>صفحة الأخبار</p>
</div>
<div class="managers-content">
    <button class="btn btn-success" onclick="addSection();"><i class="fa fa-plus"></i> اضافة خبر</button>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>مسح</th>
                <th>تعديل</th>
                 
                
                 <th>تاريخ الخبر</th>
                   <th>محتوى الخبر</th>
                <th>عنوان الخبر</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $dir = dirname(dirname(__FILE__));
                $fullPath = $dir."/controllers/newsController.php";
                require_once $fullPath;
                
                foreach ($selectednewss as $news) {
                    $id = $news['id'];
            ?>
                    <tr>
                        <td><a href="controllers/newsController.php?id=<?php echo $id; ?>&path=<?php echo $news['image'];; ?>">حذف</a></td>
                        <form action="home.php?page=news-update" method="post" role="form">
                        <input type="hidden" name="id" value="<?php echo $id; ?>"> 
                        <td><button name="updatenews" class="btn btn-info" type="submit" >تعديل</button></td>
                        </form>
                        
                        
                      
                      
                          <td>
                            <?php 
                            if (!empty($news['date'])) {
                                echo $news['date'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>  
                       
                        <td>
                            <?php 
                            if (!empty($news['content'])) {
                                echo $news['content'];
                            }  else {
                                echo 'مفيش';
                            }
                            ?>
                        </td>
                        
                        
                        <td>
                            <?php 
                            if (!empty($news['title'])) {
                                echo $news['title'];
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
                if (isset($_SESSION["newsError"])) {
                    echo $_SESSION["newsError"];
                }
    ?>
</div>
<!-- add section -->
<div class="controller" style="display: none;">
    <div class="add-form">
        <form role="form" enctype="multipart/form-data" method="post" action="controllers/newsController.php" class="news-add-validation">
            <div class="add-form-left">
                <div class="form-group">
                 <label> صوره الخبر</label>
                    <input name="file[]" type="file" class="form-control" id="file" required="required"  /><br />  <p style="margin-left:2vh">(850*400) px</p>
                   
                </div>
               
            
                <div class="form-group">
                <label> محتوى الخبر</label>
                    <textarea class="form-control"  name="content" placeholder="محتوى الخبر"></textarea>
                </div>
            </div>
            <div class="add-form-right">
                <div class="form-group">
                 <label> عنوان الخبر</label>
                    <input type="text" class="form-control" name="title" placeholder="عنوان الخبر">
                </div>
                
                
                <div class="form-group">
                 <label> تاريخ الخبر</label>
                    <input type="text" class="form-control" name="date" placeholder="تاريخ الخبر" style="direction:rtl">
                </div>
            </div>
            <div class="add-form-bottom">
                <div class="add-form-bottom-left" style="clear: both;">
                    <div class="form-group">
                        <a href="home.php?page=news" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
                <div class="add-form-bottom-right">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" name="submitnews" ><i class="fa fa-database"></i> حفظ</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>