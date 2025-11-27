<?php
    echo $this->Html->css(array(
        $currentTheme.'/bootstrap.min_'.__('diriction'),
        //$currentTheme.'/jquery.bxslider',
        $currentTheme.'/font-awesome',
        $currentTheme.'/animate',
        //$currentTheme.'/settings_'.__('diriction'),
        $currentTheme.'/style_'.__('diriction'),
        ),array('inline' => false,'media' => 'screen'));
    echo $this->Html->script(array(
        $currentTheme.'/jquery.min_'.__('diriction'),
        $currentTheme.'/jquery.migrate',
        //$currentTheme.'/jquery.bxslider.min_'.__('diriction'),
        $currentTheme.'/bootstrap.min_'.__('diriction'),
        $currentTheme.'/jquery.imagesloaded.min',
        //$currentTheme.'/jquery.isotope.min',
        $currentTheme.'/retina-1.1.0.min',
        $currentTheme.'/plugins-scroll',
        'https://maps.googleapis.com/maps/api/js?v=3.exp&amp;sensor=false',
        $currentTheme.'gmap3.min',
        $currentTheme.'/jquery.themepunch.tools.min',
        $currentTheme.'/jquery.themepunch.revolution.min',
        $currentTheme.'/script',
        ),array('block' => 'scriptBottom'));
?>
<!-- page-banner-section 
	================================================== -->
<section class="page-banner-section">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h2><?php echo __('Contact details') ?></h2>
			</div>
			<div class="col-md-6">
				<ul class="page-depth">
					<li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><?php echo __('Support') ?></a></li>
					<li><a href="#"><?php echo __('Contact details') ?></a></li>
				</ul>
			</div>
		</div>
	</div>
</section>
<!-- End page-banner section -->

<!-- contact section 
	================================================== -->
<section class="contact-section">
	<div class="container">
		<div class="col-md-4">
			<div class="contact-info">
				<h2><?php echo __('Info'); ?></h2>
				<ul class="information-list">
					<li><i class="fa fa-map-marker"></i><span><?php echo Configure::read('GlobalSettings.core_address_company_'.$currentLanguage) ?></span></li>
					<li><i class="fa fa-phone"></i><span><?php echo Configure::read('GlobalSettings.core_phone_number') ?></span></li>
					<li><i class="fa fa-envelope-o"></i><span><?php echo Configure::read('GlobalSettings.core_webmaster_email') ?></span></li>
				</ul>						
			</div>
		</div>
		<div class="col-md-8">
            <?php 
                if(!empty($contact)){
                    echo '<div><p>'.$contact['Page']['description'].'</p></div>';
                } 
            ?>
            <form method="post" action="<?php echo $this->Html->url(array('controller' => 'Pages', 'action' => 'contact','lang' => $currentLanguage)) ?>" id="contact-form">
			<form id="contact-form">
				<h2><?php echo __('Send us a message') ?></h2>
				<div class="row">
					<div class="col-md-6">
						<input name="data[Page][username]" id="name" type="text" placeholder="<?php echo __('Your Name') ?>"/>
					</div>
					<div class="col-md-6">
						<input name="data[Page][email]" id="mail" type="text" placeholder="<?php echo __('Your Email') ?>"/>
					</div>
				</div>
				<textarea name="data[Page][description]" id="comment" placeholder="<?php echo __('Description') ?>"></textarea>
				<input type="submit" id="submit_contact" value="<?php echo __('Submit') ?>"/>
				<div id="msg" class="message"></div>
			</form>
		</div>
	</div>
</section>
<!-- End contact section -->