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
?>
<?php   
if (isset($relatedPage) && !empty($relatedPage['Page']['cover'])) { ?>
    <div class="sub_header " style="background-image: url(<?php echo $this->Html->url('/img/pages/'.$relatedPage['Page']['cover'][0].'/'.$relatedPage['Page']['cover'][1]) ?>);">
<?php
} else { ?>
    <div class="sub_header bg_1">
<?php 
}
?>
    <div id="intro_txt">
	<h1><?php echo $product['Product']['name'];?></h1>
    <p></p>
    </div>
</div> <!--End sub_header -->

<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <?php if(!empty($path)){
                foreach($path as $nod){
                    echo '<li>'.$this->Html->link($nod['Category']['name'],array('controller' => 'Categories','action' => 'index',$nod['Category']['id'],'lang' => $currentLanguage)).'</li>';
                }
            }
            echo '<li>'.$this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage)).'</li>';
            ?>
            <li><?php echo $product['Product']['name'];?></li>
        </ul>
    </div>
</div><!-- Position -->

 	<div class="container_gray_bg">
    	<div class="container margin_60">
    <div class="row">
         
     <div class="col-md-9">	
        <div class="post">
            <?php
            if (!empty($photo_attachments)) {
                foreach($photo_attachments as $photo){
                    if($photo['Attachment']['is_main']){
                        echo $this->Html->image('/img/attachments/'.$photo['Attachment']['path'][0].'/'.$photo['Attachment']['path'][1],array('alt' => $photo['Attachment']['name'],'class' => 'img-responsive'));
                        break;
                    }
                }  
            }
            ?>
        	<div class="post_info clearfix">
        		<div class="post-left">
        			<ul>
                        <li><i class="icon-inbox-alt"></i><?php echo $this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage)); ?></li>
        			</ul>
        		</div>
        	</div>
        	<h2><?php echo $product['Product']['name'];?></h2>
        	<?php echo $product['Product']['description'];?>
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

<?php if (isset($photo_attachments) && sizeof($photo_attachments) > 1): ?>
<div class="container">
<section class="grid">
    <div class="main_title">
        <h2><?php echo __('some pictures ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0;$opened = false;
        foreach($photo_attachments as $attachment):
        if($i % 4 == 0){
            echo '<div class="row"><ul class="magnific-gallery">';
            $opened = true;
        }
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" alt="">
					<figcaption>
					<div class="caption-content">
					<a href="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" title="<?php echo $product['Product']['name'] ?>" data-effect="mfp-move-horizontal">
							<i class="pe-7s-albums"></i>
							<p><?php echo $attachment['Attachment']['name'] ?></p>
					</a>
					</div>
					</figcaption>
				</figure>
			</li>
		<?php 
        $i++;
        if($i % 4 == 0){
            echo '</ul></div>';
            $opened = false;
        }
        endforeach;
        if(!empty($photo_attachments) && $opened){
            echo '</ul></div>';
        }
        ?>	
</section>
</div>
 <?php endif; ?>