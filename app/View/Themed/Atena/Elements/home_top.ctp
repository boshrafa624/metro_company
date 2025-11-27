<div class="container_gray_bg" id="home_feat_1">
<div class="container">
	<div class="row">
    <?php  $i = 0; foreach($allPages_home_top as $page):  ?>
    	<div class="col-md-4 col-sm-4">
        	 <div class="home_feat_1_box">
                <a href="<?php if(empty($page['Page']['url'])){
                        echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage));
                    } else {
                        $page['Page']['url'] = str_replace('/ara/','/'.$currentLanguage.'/',$page['Page']['url']);
                        $page['Page']['url'] = str_replace('/eng/','/'.$currentLanguage.'/',$page['Page']['url']);
                        $page['Page']['url'] = str_replace('/tur/','/'.$currentLanguage.'/',$page['Page']['url']);
                        echo $page['Page']['url'];
                    }
                     ?>">
                <?php 
                    if (!empty($page['Page']['image'])) {
                        echo $this->Html->image('/img/pages/'.$page['Page']['image'][0].'/'.$page['Page']['image'][1],array('alt' => $page['Page']['name'],'class' => 'img-responsive'));
                    }
                ?>
                <div class="short_info"><h3><?php echo $page['Page']['name'] ?></h3><i class="arrow_carrot-right_alt2"></i></div>
                </a>
            </div>
        </div>
     <?php
     $i++;
     if($i == 3) {break;}
     endforeach; ?>
    </div><!-- End row -->
</div><!-- End container -->
</div><!-- End container_gray_bg -->