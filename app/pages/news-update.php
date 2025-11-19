<?php 
    if (isset($_POST['updatenews'])) {
        $news_id = $_POST['id'];
        $data = getDataFromnewssWhere($news_id);
        if (mysqli_num_rows($data) > 0) {
            $data = mysqli_fetch_array($data , MYSQLI_ASSOC);
           // print_r($data);
        }
    }
    
    function getDataFromnewssWhere($news_id){
        $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/models/General.php";
        $fullSelectPath = $dir."/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectnews = new Select("news");
        
        $selectednews = $selectnews->getnewsDataById($news_id);

        return $selectednews;
    }
?>
<!-- update section -->
<div class="controller">
    <div class="add-form">
        <form role="form"  enctype="multipart/form-data" method="post" action="controllers/newsController.php" class="news-add-validation">
            <div class="add-form-left">
               <div class="form-group">
                 <label> صوره الخبر</label>
                    <input name="file[]" type="file" class="form-control" id="file" />
                   
                </div>
                  
                
                <div class="form-group">
                 <label> محتوى الخبر</label>
                    <textarea class="form-control" rows="2" name="content" placeholder="نبذه عن بنك الدم">
                        <?php 
                        if (isset( $data['content'] )) {
                            echo $data['content'] ;
                        }
                        ?>
                    </textarea>
                </div>
                
            </div>
            <div class="add-form-right">
                <div class="form-group">
                  <label> عنوان الخبر</label>
                    <input type="text" class="form-control" name="title" value="<?php 
                    if (isset( $data['title'] )) {
                        echo $data['title'] ;
                    }
                    ?>" placeholder="عنوان الخبر">
                </div>
               
                <div class="form-group">
                 <label> تاريخ الخبر</label>
                    <input type="text" class="form-control" name="date" value="<?php 
                    if (isset( $data['date'] )) {
                        echo $data['date'] ;
                    }
                    ?>" placeholder="تاريخ الخبر">
                </div>
                
            </div>
            <div class="add-form-bottom">
                <div class="add-form-bottom-left">
                    <div class="form-group">
                        <input type="hidden" name="id" value="<?php echo $news_id;?>">
 <input type="hidden" name="image" value="<?php echo $data['image'];?>">
                        <button type="submit" class="btn btn-primary" name="updatenews" ><i class="fa fa-database"></i> حفظ</button>
                    </div>
                    <div class="form-group">
                        <a href="home.php?page=news" class="btn btn-danger"><i class="fa fa-chevron-circle-left"></i> رجوع</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>