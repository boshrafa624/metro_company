<?php
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
        $currentTheme.'/blog_'.__('diriction'),
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/common_scripts_min',
        $currentTheme.'/functions',
        $currentTheme.'/validate',
        ),array('block' => 'scriptBottom'));
    //App::uses('String', 'Utility'); 
    App::uses('Sanitize', 'Utility');
?>
<?php   
if (!empty($page['Page']['cover'])) { ?>
    <div class="sub_header " style="background-image: url(<?php echo $this->Html->url('/img/pages/'.$page['Page']['cover'][0].'/'.$page['Page']['cover'][1]) ?>);">
<?php
} else { ?>
    <div class="sub_header bg_1">
<?php 
}
?>
    <div id="intro_txt">
	<h1><?php echo $news['News']['name'];?></h1>
    <p></p>
    </div>
</div> <!--End sub_header -->

<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><?php echo __('News') ?></a></li>
            <li><?php echo $news['News']['name'];?></li>
        </ul>
    </div>
</div><!-- Position -->

 	<div class="container_gray_bg">
    	<div class="container margin_60">
    <div class="row">
         
     <div class="col-md-9">	
        <div class="post">
            <?php if (!empty($news['News']['image'])) { 
                echo $this->Html->image('/img/news/'.$news['News']['image'][0].'/'.$news['News']['image'][1],array('alt' => $news['News']['name'],'class' => 'img-responsive'));
            }
            ?>
        	<div class="post_info clearfix">
        		<div class="post-left">
        			<ul>
                        <li></li>
        			</ul>
        		</div>
        	</div>
        	<h2><?php echo $news['News']['name'];?></h2>
        	<?php echo $news['News']['description'];?>
        </div><!-- end post -->                                            
     </div><!-- End col-md-8-->   
     
      <aside class="col-md-3" id="sidebar">
				<div class="widget">
                <?php 
                    $isNewParent = true;
                    foreach($allParentsAtenaCategories as $key => $value):
                        if($value[0] != '_'){ 
                            if(!$isNewParent){
                                echo '</ul>'; $closMenu = true; $beginMenu = false;
                            }
                        ?>
                        <h4><?php echo $value ?></h4>
                        <ul id="cat_nav">    
                        <?php
                        $beginMenu = true;$closMenu = false;  $isNewParent = false;
                        }
                        if($value[0] == '_'){
                            $value = trim($value,'_');
                            echo '<li>'.$this->Html->link($value,array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';
                        }  
                    ?>
                    <?php endforeach;
                        if($beginMenu && !$closMenu){
                            echo '</ul>';
                        }
                    ?>
				</div><!-- End widget -->
                <hr class="styled">
				<div class="banner">
                    <i class="icon-heart-6" style="color: #023420;"></i>
                    <h3><?php echo __('Donate') ?></h3>
                    <p></p>
                    <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','donate','lang' => $currentLanguage)) ?>" class="banner_bt"><?php echo __('Donate') ?></a>
                </div>   
     </aside><!-- End aside -->
	
  </div><!-- End row-->         
</div><!-- End container -->
    </div><!--End container_gray_bg -->