<footer>
<div class="container">
    <div class="row ">
        <div class="col-md-3 col-sm-3">
            <p id="logo_footer">
                <img src="<?php echo $this->Html->url('/img/Atena/logo-light.png') ?>" alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" data-retina="true">
            </p>
            <p>
                <a class="facebook" href="<?php echo Configure::read('GlobalSettings.social_url_facebook') ?>"><i class="icon-facebook"></i></i></a>
				<a class="twitter" href="<?php echo Configure::read('GlobalSettings.social_url_twitter') ?>"><i class="icon-twitter"></i></a>
				<a class="google" href="<?php echo Configure::read('GlobalSettings.social_url_google_plus') ?>"><i class="icon-googleplus"></i></a>
				<a class="linkedin" href="<?php echo Configure::read('GlobalSettings.social_url_linkedin') ?>"><i class="icon-linkedin"></i></a>
				<a class="pinterest" href="<?php echo Configure::read('GlobalSettings.social_url_pinterest') ?>"><i class="icon-pinterest"></i></a>
            </p>	
        </div>
        <div class="col-md-3 col-sm-3">
            <h4><?php echo __('About Us'); ?></h4>
            <ul>
            <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a></li>
            <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-3 col-sm-3">
            <?php 
                $isNewParent = true;
                foreach($allParentsAtenaCategories as $key => $value):
                    if($value[0] != '_'){ 
                        if(!$isNewParent){
                            echo '</ul>'; $closMenu = true; $beginMenu = false;
                        }
                    ?>
                    <h4><?php echo $value ?></h4>
                    <ul>    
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
        </div>
        <div class="col-md-3 col-sm-3">
            <h4><?php echo __('Contact Us'); ?></h4>
            <ul>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','contact_us','lang' => $currentLanguage)) ?>"><?php echo __('Contact Us'); ?></a></li>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','donate','lang' => $currentLanguage)) ?>"><?php echo __('Donate'); ?></a></li>
            </ul>
            <ul id="contacts_footer">
                <li><?php echo __('Tel'); ?>: <a href="tel://<?php echo Configure::read('GlobalSettings.core_phone_number') ?>"><?php echo Configure::read('GlobalSettings.core_phone_number') ?></a></li>
                <li><?php echo __('Email'); ?>: <a href="mailto:<?php echo Configure::read('GlobalSettings.core_webmaster_email') ?>"><?php echo Configure::read('GlobalSettings.core_webmaster_email') ?></a></li>
            </ul>
        </div>
    </div><!-- End row -->
</div><!-- End container -->
</footer><!-- End footer -->
<div id="copy">
    <div class="container">
         © <?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?> <?php echo date('Y'); ?> - <?php echo __('All rights reserved.'); ?>
    </div>
</div><!-- End copy -->