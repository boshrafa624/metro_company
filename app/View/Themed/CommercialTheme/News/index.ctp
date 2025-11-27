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
<div class="sub_header bg_1">
	<div id="intro_txt">
	<h1><?php echo $title_for_layout ?></h1>
    <p><?php echo __('RAJAB PASHA leadership in Breeding goats') ?></p>
    </div>
</div> <!--End sub_header -->
        
        <div id="position">
            <div class="container">
                <ul>
                    <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
                    <li><?php echo $title_for_layout ?></li>
                </ul>
            </div>
        </div><!-- Position -->
 
 	<div class="container_gray_bg">
    	<div class="container margin_60">
    <div class="row">
         
     <div class="col-md-9">
     <?php foreach($news as $n): ?>
     		<div class="post">
					<a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>" >
                    <?php 
                        if (!empty($n['News']['image'])) {
                            echo $this->Html->image('/img/news/'.$n['News']['image'][0].'/larg_'.$n['News']['image'][1],array('alt' => $n['News']['name'],'class' => 'img-responsive'));
                        }
                    ?></a>
					<div class="post_info clearfix">
						<div class="post-left">
							<ul>
								<li><i class="icon-calendar-empty"></i><?php echo $n['News']['created']; ?></li>
							</ul>
						</div>
					</div>
					<h2><?php echo $n['News']['name']; ?></h2>
					<p>
						<?php 
                            $n['News']['description'] = Sanitize::stripAll($n['News']['description']);
                            $n['News']['description'] = Sanitize::stripTags($n['News']['description'],'p','span','br','table','tr','td');
                            echo CakeText::truncate($n['News']['description'],500,array('ellipsis' => '...','exact' => false));
                        ?>
					</p>
                   
					<a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>" class="button" ><?php echo __('Read more') ?></a>
				</div><!-- end post -->
    <?php endforeach; ?>
       
                
              <div class="text-center">
                    <ul class="pagination">
                        <?php
                    		echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('style' => 'display:none'));
                    		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));
                    		echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('style' => 'display:none'));
                    	?>
                    </ul><!-- end pagination-->
                </div>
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
                <hr>
                <div class="widget">
					<h4><?php echo __('Our - Latest News') ?></h4>
					<ul class="recent_post">
                    <?php foreach($lastNews as $news): ?>
						<li>
						<i class="icon-calendar-empty"></i><?php $datetime = new DateTime($news['News']['created']); echo $datetime->format('d M Y'); ?>
						<div><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$news['News']['id'],'lang' => $currentLanguage)) ?>"><?php echo $news['News']['name'] ?></a></div>
						</li>
                    <?php endforeach; ?>
					</ul>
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
<div class="container_gray_line" id="newsletter_container">
<div class="container margin_60">
    <div class="row">
        <div class="col-md-8 col-md-offset-2 text-center">
            <h3><?php echo __('Subscribe to our Newsletter for latest news.') ?></h3>
            <div id="message-newsletter"></div>
            <form method="post" action="<?php echo $this->Html->url('/files/Atena/newsletter.php') ?>" name="newsletter" id="newsletter" class="form-inline">
                <input name="email_newsletter" id="email_newsletter" type="email" value="" placeholder="<?php echo __('Your Email') ?>" class="form-control">
                <button id="submit-newsletter" class="button"><?php echo __('Subscribe') ?></button>
            </form>
        </div>
    </div>
</div>
</div><!-- End newsletter_container -->