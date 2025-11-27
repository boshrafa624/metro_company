<?php 
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
        $currentTheme.'/tour_'.__('diriction'),
        //$currentTheme.'/tour-green',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/modernizr_tour',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/functions',
        $currentTheme.'/tour.min',
        ),array('block' => 'scriptBottom'));
?>
<style type="text/css">
<!--
<?php 
  $i = 1;  
  foreach($allPages_tour as $page): $i++;
?>
	.tour-section:nth-of-type(<?php echo $i; ?>) .half-container:first-of-type {
        background-image: url("<?php echo $this->Html->url('/img/pages/'.$page['Page']['image'][0].'/'.$page['Page']['image'][1]); ?>");
        background-size: cover;
    }
 <?php  endforeach; ?>
-->
</style>
<section class="tour-section">
	<div class="full-container">
		<h1 id="intro_txt"><?php echo __('Welcome to Rajab Pasha') ?><span><?php echo __('Entrepreneurship in goats and sheep breeding') ?></span></h1>
	</div>
</section> <!-- End  tour-section-->
<?php 
  $i = 0;  
  foreach($allPages_tour as $page): $i++;
?>
<section class="tour-section">
	<div class="full-container">
		<div class="half-container"></div>

		<div class="half-container">
			<div class="txt_container">
            	<h3><?php echo $page['Page']['name'] ?></h3>
				<p><?php echo $page['Page']['description'] ?></p>
			</div>
		</div>
	</div>
</section> <!-- End  tour-section-->
 <?php endforeach; ?>

<nav>
	<ul class="vertical-nav">
		<li><a href="#0" class="prev inactive">Next</a></li>
		<li><a href="#0" class="next">Prev</a></li>
	</ul>
</nav> <!-- End vertical-nav-->

<nav>
	<ul class="top-nav">
		<li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>" class="back"><i class="arrow_back"></i></a></li>
	</ul>
</nav> <!-- End top-nav-->