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
    App::uses('String', 'Utility'); 
    App::uses('Sanitize', 'Utility');
?>
<div class="sub_header bg_4">
    <div id="intro_txt">
	<h1><?php echo $current_part['Part']['name'];?></h1>
    <p></p>
    </div>
</div> <!--End sub_header -->

<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li><?php echo $current_part['Part']['name'];?></li>
        </ul>
    </div>
</div><!-- Position -->

<?php if (isset($images) && sizeof($images) > 0): ?>
<div class="container">
<section class="grid">
    <div class="main_title">
        <h2><?php echo $current_part['Part']['name'] ?></h2>
        <p></p>
        </div>
        <?php 
        $i = 0;$opened = false;$v = 0;
        echo '<div class="row"><ul class="magnific-gallery">';
        foreach($images as $image): 
        if(!empty($image['Image']['vedio_url'])) { 
           $v++; continue;
        }
        //if($i % 4 == 0){
        //    echo '<div class="row"><ul class="magnific-gallery">';
        //    $opened = true;
        //}
        //$image['Image']['path'] = unserialize($image['Image']['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/medium_'.$image['Image']['path'][1]); ?>" alt="<?php echo $image['Image']['name'] ?>">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/'.$image['Image']['path'][1]); ?>" title="<?php echo $image['Image']['name'] ?>" data-effect="mfp-move-horizontal">
							<i class="pe-7s-albums"></i>
							<p><?php echo $image['Image']['name'] ?></p>
					</a>
					</div>
					</figcaption>
				</figure>
			</li>
		<?php 
        $i++;
        //if($i % 4 == 0){
         //   echo '</ul></div>';
       //     $opened = false;
        //}
        endforeach;
        //if(!empty($images) && $opened){
            echo '</ul></div>';
        //}
        ?>	
</section>
<?php if($v > 0){ ?>
<section class="grid">
	<div class="container margin_10">
    
        <?php 
        $i = 0; $opened = false;echo '<div class="row"><ul class="magnific-gallery">';
        foreach($images as $image): 
        if(empty($image['Image']['vedio_url'])) { 
            continue;
        }
        //if($i % 3 == 0){
            
        //    $opened = true;
       // }
        //$image['Image']['path'] = unserialize($image['Image']['path']);
        ?>
			<li>
				<figure>
					<img src="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/'.$image['Image']['path'][1]); ?>" alt="<?php echo $image['Image']['name'] ?>">
					<figcaption>
					<div class="caption-content">
						<a href="<?php echo $image['Image']['vedio_url']; ?>" class="video_pop" title="<?php echo $image['Image']['name'] ?>">
							<i class="pe-7s-film"></i>
							<p><?php echo $image['Image']['name'] ?></p>
					</a>
					</div>
					</figcaption>
				</figure>
			</li>
        <?php 
        $i++;
        //if($i % 3 == 0){
        //    echo '</ul></div>';
       //     $opened = false;
       // }
        endforeach;
        //if(!empty($images) && $opened){
            echo '</ul></div>';
        //}
        ?>	
	</div>
</section>
<?php } ?>
<div class="text-center">
    <ul class="pagination">
        <?php
    		echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('style' => 'display:none'));
    		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));
    		echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('style' => 'display:none'));
    	?>
    </ul><!-- end pagination-->
</div> 
	</div>
 <?php endif; ?>