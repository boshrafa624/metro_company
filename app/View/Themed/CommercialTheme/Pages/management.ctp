<?php
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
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

    <div class="sub_header " style="background-image: url(<?php echo $this->Html->url('/img/Atena/bg_managment.jpg') ?>);">
    <div id="intro_txt">
	<h1><?php echo __('Management') ?></h1>
    <p></p>
    </div>
</div> <!--End sub_header -->


<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li><?php echo __('Management') ?></li>
        </ul>
    </div>
</div><!-- Position -->


<div class="container_gray_bg">
        <div class="container margin_60">
          <div class="main_title">
            <h2><?php echo __('Management') ?> ...</h2>
            <p></p>
          </div>
<?php 
  $i = 0;  
  foreach($allPages_management as $page): 
    if($i % 3 == 0){
        echo '<div class="row staff">';
    }
?>   
    <div class="col-md-4">
    <div class="box_style_1">
    	<p>
        <?php
            if (!empty($page['Page']['image'])) {
                echo $this->Html->image('/img/pages/'.$page['Page']['image'][0].'/small_'.$page['Page']['image'][1],array('alt' => $page['Page']['name'],'class' => 'img-circle styled'));
            }
            ?></p>
                    <h4><?php echo $page['Page']['name'] ?></h4>
    				<p><?php 
                        $page['Page']['description'] = Sanitize::stripAll($page['Page']['description']);
                        $page['Page']['description'] = Sanitize::stripTags($page['Page']['description'],'br','p','blockquote','span','div','table','tr','td','strong','b');
                        echo CakeText::truncate($page['Page']['description'],300,array('ellipsis' => '...','exact' => false));
                    ?></p>    
                <hr>
                 <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>" class="button_outline"><?php echo __('Profile') ?></a>           
    </div>
    </div>
<?php 
    $i++;
    if($i % 3 == 0){
        echo '</div>';
    }
    endforeach; 
    if(!empty($allPages_management) && sizeof($allPages_management) % 3 != 0){
        echo '</div>';
    }
?>
        </div><!--End container -->
        </div><!--End bg_gray_container -->

<?php if (isset($page) && sizeof($page['Pimage']) > 0): ?>
<div class="container">
<section class="grid">
    <div class="main_title">
        <h2><?php echo __('some pictures ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0;$opened = false;
        foreach($page['Pimage'] as $image): 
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
        if(!empty($page['Pimage']) && $opened){
            echo '</ul></div>';
        }
        ?>	
</section>

<section class="grid">
	<div class="container margin_60">
    <div class="main_title">
        <h2><?php echo __('some videos ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0; $opened = false;
        foreach($page['Pimage'] as $image): 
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
        if(!empty($page['Pimage']) && $opened){
            echo '</ul></div>';
        }
        ?>	
	</div>
</section>
	</div>
 <?php endif; ?>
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