<?php
if(strtolower($page['Page']['slug']) != strtolower('contact_us')){
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/common_scripts_min',
        $currentTheme.'/functions',
        $currentTheme.'/validate',
        ),array('block' => 'scriptBottom'));
    if(strtolower($page['Page']['slug']) == strtolower('contact_us')){
        echo $this->Html->script(array(
            $currentTheme.'/mapmarker.jquery',
            'http://maps.googleapis.com/maps/api/js?sensor=false',
            $currentTheme.'/mapmarker_func.jquery',
            ),array('block' => 'scriptBottom'));
    }
    App::uses('String', 'Utility'); 
    App::uses('Sanitize', 'Utility');
?>
<?php if(strtolower($page['Page']['slug']) == strtolower('contact_us')){ 
    echo '<div id="map"></div>';
} else {  
if (!empty($page['Page']['cover'])) { ?>
    <div class="sub_header " style="background-image: url(<?php echo $this->Html->url('/img/pages/'.$page['Page']['cover'][0].'/'.$page['Page']['cover'][1]) ?>);">
<?php
} else { ?>
    <div class="sub_header bg_4">
<?php 
}
?>
    <div id="intro_txt">
	<h1><?php //echo $page['Page']['name'];?></h1>
    <p></p>
    </div>
</div> <!--End sub_header -->
<?php } ?>

<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li><?php echo $page['Page']['name'];?></li>
        </ul>
    </div>
</div><!-- Position -->

<div class="container margin_60">
<div class="row">
<div class="col-md-12">
    <div class="box_style_1">
   	<div class="indent_title_in">
    <i class="pe-7s-news-paper"></i>
    <h3><?php echo $page['Page']['name'];?></h3>
    <p></p>
    </div>
    <div class="wrapper_indent">
        <p><?php echo $page['Page']['description'] ?></p>
    </div>
</div>
</div>
</div>
</div>
<?php if (isset($albums_page) && sizeof($albums_page) > 0): ?>
<div class="container">
<section class="grid">
    <div class="main_title">
        <h2><?php echo __('some pictures ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0;$opened = false;$v = 0;
        foreach($albums_page as $image): 
        if(!empty($image['Pimage']['vedio_url'])) { 
           $v++; continue;
        }
        if($i % 4 == 0){
            echo '<div class="row"><ul class="magnific-gallery">';
            $opened = true;
        }
        //$image['Pimage']['path'] = unserialize($image['Pimage']['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/pimages/'.$image['Pimage']['path'][0].'/larg_'.$image['Pimage']['path'][1]); ?>" alt="">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $this->Html->url('/img/pimages/'.$image['Pimage']['path'][0].'/'.$image['Pimage']['path'][1]); ?>" title="Photo title" data-effect="mfp-move-horizontal">
							<i class="pe-7s-albums"></i>
							<p><?php echo $image['Pimage']['name'] ?></p>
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
        if(!empty($albums_page) && $opened){
            echo '</ul></div>';
        }
        ?>	
</section>
<?php if($v > 0){ ?>
<section class="grid">
	<div class="container margin_60">
    <div class="main_title">
        <h2><?php echo __('some videos ...') ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0; $opened = false;
        foreach($albums_page as $image): 
        if(empty($image['Pimage']['vedio_url'])) { 
            continue;
        }
        if($i % 3 == 0){
            echo '<div class="row"><ul class="magnific-gallery">';
            $opened = true;
        }
        //$image['Pimage']['path'] = unserialize($image['Pimage']['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/pimages/'.$image['Pimage']['path'][0].'/'.$image['Pimage']['path'][1]); ?>" alt="">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $image['Pimage']['vedio_url']; ?>" class="video_pop" title="<?php echo $image['Pimage']['name'] ?>">
							<i class="pe-7s-film"></i>
							<p><?php echo $image['Pimage']['name'] ?></p>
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
        if(!empty($albums_page) && $opened){
            echo '</ul></div>';
        }
        ?>	
	</div>
</section>
<?php } ?>
	</div>
 <?php endif; ?>
 <?php } else{ 
    echo $this->element('contact_us');
 } ?> 