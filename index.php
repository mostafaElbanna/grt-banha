 <?php 
                include './includes/header.php';
            ?>
<!-- Main Slider -->
<section class="slider-container" style="background-image: url(../images/slide-img-1-bg.png);">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="slides">
                                    
                                    <?php
                                    $dir =  dirname(dirname(__FILE__));
        $fullGeneralPath = $dir."/grt-banha/models/General.php";
        $fullSelectPath = $dir."/grt-banha/models/Select.php";
        
        require_once $fullGeneralPath;		
        require_once $fullSelectPath;
        
        $selectnewss = new Select("news");
        $selectednewss = $selectnewss->getAllData();
        foreach ($selectednewss as $data){
            
            if ($data['id']%2==0) {
                
                echo '<!-- Slide 1 -->
					<div class="slide">
						<div class="slide-content">
							<h3>
                                                            <small>'; echo $data['title'] ; echo'</small><br>
                                                               
							</h3>
							<p>';
							echo $data['content'] ;	
							echo'</p>
						</div>
						<div class="slide-image" >
							
								<img src="app/css/';echo $data['image']; echo'" class="img-responsive" width="850" height="400" />
						
						</div>
					</div>';
                
            }
 else {
                echo '<!-- Slide 2 -->
					<div class="slide" data-bg="images/slide-img-1-bg.png">
						<div class="slide-image"  ">
							
								<img src="app/css/';echo $data['image']; echo'" class="img-responsive" width="850" height="400" />
						
						</div>
					
						<div class="slide-content text-right">
							<h3>
                                                             <small>'; echo $data['title'] ; echo'</small><br>
                                                              
							</h3>
							<p>';
							echo $data['content'] ;	
							echo'</p>
						</div>
					</div>';
}
        }
                                  ?>
					
					
					<!-- Slider navigation -->
					<div class="slides-nextprev-nav">
						<a href="#" class="prev">
							<i class="entypo-right-open-mini"></i>
						</a>
						<a href="#" class="next">
							<i class="entypo-left-open-mini"></i>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Features Blocks -->
<section class="features-blocks">
	<div class="container">
		<div class="row vspace"><!-- "vspace" class is added to distinct this row -->
			<div class="col-sm-6">
				<div class="feature-block">
					<h3>
						<i class="entypo-cog"></i>
						  اللجنه الأجتماعيه
					</h3>
					<p>
                                            وتشمل على المساعدات فى مصاريف الجامعات للطلبه ذات الأحتياج <br>
                                           المادى وفي حالة الكوارس والمرض وهناك أنشطه ترفيهيه للطلبه
					</p>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="feature-block">
					<h3>
						<i class="entypo-gauge"></i>
						 اللجنه الخدمات الثقافيه والعلميه والدينيه					</h3>
					<p>
                                            وتشمل على مكتبه لطلبة الجامعات<br>
                                            سواء للإطلاع أو الاستعاره لجميع أنواع الكتب
					</p>
				</div>
			</div>
			
		</div>
		<!-- Separator -->
		<div class="row">
			<div class="col-md-12">
				<hr />
			</div>
		</div>
	</div>
</section>
<section id="portfolio-widget" class="portfolio-widget">
	<div class="container">
		<div class="row">
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
                                    <a href="activities.php?kind=مساعدات اجتماعيه" class="image">
						<img src="images/1.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
                                            <a href="activities.php?kind=مساعدات اجتماعيه" class="name"> المساعدات والخدمات الاجتماعية لأبناء المحافظة بالقليوبية</a>
					</h4>
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
                                    <a href="activities.php?kind=خدمات ثقافيه" class="image">
						<img src="images/2.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
                                            <a href="activities.php?kind=خدمات ثقافيه" class="name">  الخدمات الثقافية والعلمية والدينية واالنشطة التعليمية والصحية</a>
					</h4>
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
                                     <a href="activities.php?kind=بناء منشأت" class="image">
						<img src="images/3.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
                                            <a href="activities.php?kind=بناء منشأت" class="name">بناء المنشأت التعليمية والطبية والعمارات السكنية</a>
					</h4>
				</div>
			</div>
		</div>
            <br><br>
            <div class="row">
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
                                    <a href="activities.php?kind=فرع الادوات" class="image">
						<img src="images/4.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
                                            <a href="activities.php?kind=فرع الادوات" class="name">انشاء فرع الادوات للكتابة والمكتبة</a>
					</h4>
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
                                    <a href="activities.php?kind=مركز الحاسب" class="image">
						<img src="images/5.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
                                            <a href="activities.php?kind=مركز الحاسب" class="name">  انشاء مركز تدريب الحاسب الالي والانترنت</a>
					</h4>
					
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="activities.php?kind=حج وعمره" class="image">
						<img src="images/6.png" class="img-rounded " width="850" height="400" />
					</a>
					<h4>
						<a href="activities.php?kind=حج وعمره"class="name">تيسيير الحج والعمرة وزيارة الاراضي المقدسة لأعضاء الجمعية العاملين بها وأسرهم</a>
					</h4>
				</div>
			</div>
		</div>
            <br><br>
            <div class="row">
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="activities.php?kind=مشروعات مختلفه" class="image">
						<img src="images/7.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
						<a href="activities.php?kind=مشروعات مختلفه" class="name">المشروعات والخدمات المختلفة لخدم طلاب الجامعات والمعاهد العليا وغيرهم </a>
					</h4>
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="activities.php?kind=ندوات ومحاضرات" class="image">
						<img src="images/8.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
						<a href="activities.php?kind=ندوات ومحاضرات" class="name"> الندوات والمحاضرات الدينية والعلمية والثقافية في المناسبات </a>
					</h4>
				</div>
			</div>
			<div class="col-sm-4">
				<!-- Portfolio Item in Widget -->
				<div class="portfolio-item">
					<a href="activities.php?kind=معسكرات ورحلات" class="image">
						<img src="images/9.png" class="img-rounded" width="850" height="400" />
					</a>
					<h4>
						<a href="activities.php?kind=معسكرات ورحلات" class="name">المعسكرات والرحلات والزيارات الترفيهية والعلمية للاعضاء العاملين واسرهم</a>
					</h4>
				</div>
			</div>
		</div>
            
	</div>
</section>


	

<?php
                include './includes/footer.php';
            ?> 