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
        App::uses('String', 'Utility'); 
        App::uses('Sanitize', 'Utility');
?>

<?php
if (!empty($current_category['Category']['image'])) { ?>
    <div class="sub_header " style="background-image: url(<?php echo $this->Html->url('/img/categories/'.$current_category['Category']['image'][0].'/'.$current_category['Category']['image'][1]) ?>);">
<?php
} else { ?>
    <div class="sub_header bg_2">
<?php 
}
?>
    <div id="intro_txt">
	<h1><?php echo $current_category['Category']['name']; ?></h1>
    <p></p>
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
            <div class="box_style_1">
               	<div class="indent_title_in">
                <i class="pe-7s-news-paper"></i>
                <h3><?php echo $current_category['Category']['name']; ?></h3>
                <p></p>
                </div>
                <div class="wrapper_indent">
                    <p><?php if (isset($relatedPage) && !empty($relatedPage['Page']['description'])) {
                        $temp = Sanitize::stripWhitespace(trim($relatedPage['Page']['description']));
                        $temp = Sanitize::clean($temp,array('remove_html' => true));
                        echo ($temp == '_UnTranslation')? '': $relatedPage['Page']['description'];
                        } ?></p>
                </div>
            </div>
        <?php foreach($products as $product):  ?>
            <div class="strip_all_courses_list wow fadeIn" data-wow-delay="0.1s">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4">
                        <div class="img_list">
                            <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>"><?php
                        if (!empty($product['Attachment'][0]['path'])) {
                            $product['Attachment'][0]['path'] = unserialize($product['Attachment'][0]['path']); 
                            echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/larg_'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name']));
                        }
                    ?><div class="short_info">
                        <h3><?php echo $product['Product']['name'] ?></h3>
                      </div>
                      </a>
                        </div>
                    </div>
                    <div class="clearfix visible-xs-block">
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="course_list_desc">
                            <h3><strong><?php echo $product['Product']['name'] ?></strong></h3>
                            <p><?php
                            $product['Product']['description'] = Sanitize::stripAll($product['Product']['description']);
                            $product['Product']['description'] = Sanitize::stripTags($product['Product']['description'],'br','p','blockquote','span','div','table','tr','td','strong','b');
                            echo String::truncate($product['Product']['description'],500,array('ellipsis' => '...','exact' => false));
                            ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2">
                        <div class="details_list_col">
                            <div>
                                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>" class="button_outline"><?php echo __('Details') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!--End strip -->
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
        </div><!--End col-md-9 -->
        <aside class="col-md-3" id="sidebar">
        	<div class="banner">
                <i class="icon-heart-6" style="color: #023420;"></i>
                <h3><?php echo __('Donate') ?></h3>
                <p></p>
                <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','donate','lang' => $currentLanguage)) ?>" class="banner_bt"><?php echo __('Donate') ?></a>
            </div>  
            <hr class="styled"> 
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
                <?php if(isset($lastNews) && !empty($lastNews)): ?>
               <hr class="styled"> 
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
			    <?php endif; ?>    
     </aside><!-- End aside -->
        
    </div><!--End row -->
</div><!--End container -->

<?php if (isset($relatedPage) && sizeof($relatedPage['Pimage']) > 0): ?>
<div class="container">
<section class="grid">
    <div class="main_title">
        <h2><?php echo __('some pictures ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0;$opened = false;
        foreach($relatedPage['Pimage'] as $image): 
        if(!empty($image['vedio_url'])) { 
            continue;
        }
        if($i % 4 == 0){
            echo '<div class="row"><ul class="magnific-gallery">';
            $opened = true;
        }
        $image['path'] = unserialize($image['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/pimages/'.$image['path'][0].'/larg_'.$image['path'][1]); ?>" alt="">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $this->Html->url('/img/pimages/'.$image['path'][0].'/'.$image['path'][1]); ?>" title="Photo title" data-effect="mfp-move-horizontal">
							<i class="pe-7s-albums"></i>
							<p><?php echo $image['name'] ?></p>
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
        if(!empty($relatedPage['Pimage']) && $opened){
            echo '</ul></div>';
        }
        ?>	
</section>
<?php if($i < sizeof($relatedPage['Pimage'])){ ?>
<section class="grid">
	<div class="container margin_60">
    <div class="main_title">
        <h2><?php echo __('some videos ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0; $opened = false;
        foreach($relatedPage['Pimage'] as $image): 
        if(empty($image['vedio_url'])) { 
            continue;
        }
        if($i % 3 == 0){
            echo '<div class="row"><ul class="magnific-gallery">';
            $opened = true;
        }
        $image['path'] = unserialize($image['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/pimages/'.$image['path'][0].'/'.$image['path'][1]); ?>" alt="">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $image['vedio_url']; ?>" class="video_pop" title="<?php echo $image['name'] ?>">
							<i class="pe-7s-film"></i>
							<p><?php echo $image['name'] ?></p>
					</a>
					</div>
					</figcaption>
				</figure>
			</li>
        <?php 
        $i++;
        if($i % 3 == 0){
            echo '</ul></div>';
            $opened = false;
        }
        endforeach;
        if(!empty($relatedPage['Pimage']) && $opened){
            echo '</ul></div>';
        }
        ?>	
	</div>
</section>
<?php } ?>
</div>
 <?php endif; ?>
</div>