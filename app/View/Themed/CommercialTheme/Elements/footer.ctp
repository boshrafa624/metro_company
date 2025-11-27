<!-- Foter -->
<footer class="page-section bg-dark-lighter footer pb-60">
    <div class="container">
        <!-- Footer Logo -->
        <div class="local-scroll mb-30 wow fadeInUp" data-wow-duration="1.5s">
            <a href="#top"><img src="<?php echo $this->Html->url('/img/'.$currentTheme.'/logo-white.png') ?>" alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" style="max-width: 150px;" /></a>
        </div>
        <!-- End Footer Logo -->
        <!-- Social Links -->
        <div class="footer-social-links mb-30 mb-xs-60">
           <?php $face_url = Configure::read('GlobalSettings.social_url_facebook');
           if(!empty($face_url)){ ?> <a href="<?php echo $face_url; ?>" title="facebook" target="_blank"><i class="fa fa-facebook"></i></a><?php } ?>
           <?php $social_twitter = Configure::read('GlobalSettings.social_url_twitter');
           if(!empty($social_twitter)){ ?> 
           <a href="<?php echo $social_twitter; ?>" title="twitter" target="_blank"><i class="fa fa-twitter"></i></a>
           <?php } ?>
           <?php $social_linkedin = Configure::read('GlobalSettings.social_url_linkedin');
           if(!empty($social_linkedin)){ ?> 
           <a href="<?php echo $social_linkedin; ?>" title="linkedin" target="_blank"><i class="fa fa-linkedin"></i></a> 
           <?php } ?>
           <?php $social_instegram = Configure::read('GlobalSettings.social_url_pinterest');
           if(!empty($social_instegram)){ ?> 
           <a href="<?php echo $social_instegram; ?>" title="pinterest" target="_blank"><i class="fa fa-pinterest"></i></a> 
           <?php } ?>
           <?php $social_google_plus = Configure::read('GlobalSettings.social_url_google_plus');
           if(!empty($social_google_plus)){ ?> 
           <a href="<?php echo $social_google_plus; ?>" title="google_plus" target="_blank"><i class="fa fa-google-plus"></i></a> 
           <?php } ?>
        </div>
        <!-- End Social Links -->  
        <!-- Footer Text -->
        <div class="footer-text">
            <!-- Copyleft -->
            <div class="footer-copy font-alt">
                <a href="<?php echo $this->Html->url('/') ?>" target="_blank"><?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?> <?php echo date('Y'); ?> - <?php echo __('All rights reserved.'); ?></a>.
            </div><hr>
            <!-- End Copyleft -->
            <div class="footer-made">
<div class="column one">
					<a id="back_to_top" class="button button_left button_js " href=""><span class="button_icon"><i class="icon-up-open-big"></i></span></a>
					<!-- Copyrights -->
					<div class="copyright" style="
    text-align: center;
    margin-bottom: 15px;
    margin-top: 20px;
">
				</div>
          </div>
        </div>
        <!-- End Footer Text --> 
     </div>
     <!-- Top Link -->
     <div class="local-scroll">
         <a href="#top" class="link-to-top"><i class="fa fa-caret-up"></i></a>
     </div>
     <!-- End Top Link -->
</footer>