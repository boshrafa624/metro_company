<div class="container margin_60">
<div class="main_title">
<h2><?php echo __('Wisdom House core feautures') ?></h2>
<p><?php echo __('Always strive for excellence') ?></p>
</div>
<?php 
  $i = 0;  
  foreach($allPages_feautures as $page): 
    if($i % 2 == 0){
        echo '<div class="row">';
    }
?>
    	<div class="col-md-6 col-sm-6">
        	<div class="box_feat_home">
            	<i class="<?php echo $page['Page']['icon'] ?>"></i>
            	<h3><?php echo $page['Page']['name'] ?></h3>
                <p><?php echo $page['Page']['description'] ?></p>
            </div>
        </div>
    
<?php 
    $i++;
    if($i % 2 == 0){
        echo '</div>';
    }
    endforeach; 
    if(!empty($allPages_feautures) && sizeof($allPages_feautures) % 2 != 0){
        echo '</div>';
    }
    ?>
    
    <hr class="more_margin"/>
    
    <div class="row add_bottom_60">
        <div class="main_title">
        <h2><?php echo __('focus on these') ?> ....</h2>
            <p></p>
        </div>
    	<div class="col-md-6 col-md-offset-3">
        <div id="graph">
        <img src="<?php echo $this->Html->url('/img/Atena/graphic.jpg') ?>" class="wow zoomIn" data-wow-delay="0.1s" alt="">
        	<div class="features step_1 wow flipInX" data-wow-delay="1s">
        	<h4><strong>01.</strong><?php echo $allPages_focus[0]['Page']['name'] ?></h4><p><?php echo $allPages_focus[0]['Page']['description'] ?>.</p>
            </div>
            <div class="features step_2 wow flipInX" data-wow-delay="1.5s">
            <h4><strong>02.</strong><?php echo $allPages_focus[1]['Page']['name'] ?></h4><p><?php echo $allPages_focus[1]['Page']['description'] ?>.</p>
            </div>
            <div class="features step_3 wow flipInX" data-wow-delay="2s">
            <h4><strong>03.</strong><?php echo $allPages_focus[2]['Page']['name'] ?></h4><p><?php echo $allPages_focus[2]['Page']['description'] ?>.</p>
            </div>
            <div class="features step_4 wow flipInX" data-wow-delay="2.5s">
            <h4><strong>04.</strong><?php echo $allPages_focus[3]['Page']['name'] ?></h4><p><?php echo $allPages_focus[3]['Page']['description'] ?>.</p>
            </div>
            </div>
            </div>
        </div><!-- End row -->
       	<div class="text-center"><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'tour','lang' => $currentLanguage)) ?>" class=" button_outline large"><?php echo __('Take a tour') ?></a></div>
</div><!-- End container -->