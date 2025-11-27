<?php
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
        $currentTheme.'/layerslider',
        $currentTheme.'/tabs',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/common_scripts_min',
        $currentTheme.'/functions',
        $currentTheme.'/validate',
        $currentTheme.'/greensock',
        $currentTheme.'/layerslider.transitions',
        $currentTheme.'/layerslider.kreaturamedia.jquery',
        ),array('block' => 'scriptBottom'));
    $this->Html->scriptStart(array('block' => 'scriptBottom'));   ?>
       $(document).ready(function(){
		'use strict';
        $('#layerslider').layerSlider({
            autoStart: true,
			responsive: true,
			responsiveUnder: 1280,
			layersContainer: 1170,
            skinsPath: '<?php echo $this->Html->url('/css/Atena/layerslider/skins/') ?>'
        });
    });
<?php
       $this->Html->scriptEnd(); 
       echo $this->Html->script(array(
            $currentTheme.'/tabs',
        ),array('block' => 'scriptBottom'));
        $this->Html->scriptStart(array('block' => 'scriptBottom')); ?>
        new CBPFWTabs( document.getElementById( 'tabs' ) );
<?php
        $this->Html->scriptEnd(); 
        App::uses('String', 'Utility'); 
        App::uses('Sanitize', 'Utility');
?>
    <?php echo $this->element('slider1'); ?>    
    <?php //echo $this->element('home_top'); ?>
    <?php //echo $this->element('featured'); ?>
    <?php //echo $this->element('testimonials'); ?>
     <div class="bg_content magnific">
            <div>
                <h3><?php echo __('Discover Zumurd') ?></h3>
                <p></p>
                <a href="<?php echo Configure::read('GlobalSettings.core_code_vedio_in_vimeo'); ?>" class="video_pop"><i class="arrow_triangle-right_alt2"></i></a>
            </div>
        </div><!-- End bg_content -->