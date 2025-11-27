<footer>
  <div class="container">
    <div class="row">
      <div class="inner">
        <div class="col-lg-3 col-sm-4 col-md-3 col-xs-12 ">
          <div class="footer-logo"><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>" title="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>"><img src="<?php echo $this->Html->url('/img/'.$currentTheme.'/logo_light.png') ?>" alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>"></a></div>
          <address>
          <i class="add-icon">&nbsp;</i><?php echo Configure::read('GlobalSettings.core_address_company_'.Configure::read('Config.language')); ?><br />
          </address>
          <div class="phone-footer"><i class="phone-icon">&nbsp;</i><?php echo Configure::read('GlobalSettings.core_phone_number'); ?></div>
          <div class="email-footer"><i class="email-icon">&nbsp;</i> <a href="mailto:<?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?>"><?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?></a> </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-md-3 col-xs-12 footer_links">
          <h4><?php echo __('Important Links'); ?></h4>
          <ul class="links">
            <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                <li <?php if($i==0){echo 'class="first"';}?> ><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a></li>
            <?php $i++; endforeach; ?> 
            <li class="last"><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>" title="<?php echo __('Contact Us'); ?>"><?php echo __('Contact Us'); ?></a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-sm-6 col-md-3 col-xs-12 footer_links">
          <h4><?= __('all categories') ?></h4>
          <ul class="links">
            <?php  $i = 0; foreach($allParentsAtenaCategories as $key => $value):
                if($value[0] == '_'){continue;} 
              ?>
                <li <?php if($i==0){echo 'class="first"';} ?> ><a href="<?php echo $this->Html->url(array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)); ?>"><?php echo $value ?></a></li>
            <?php $i++; endforeach; ?> 
          </ul>
        </div>
        <div class="col-lg-3 col-sm-8 col-md-3 col-xs-12">
          <div class="social">
            <h4><?= __('Follow Us') ?></h4>
            <ul class="link">
             <?php $face_url = Configure::read('GlobalSettings.social_url_facebook');
               if(!empty($face_url)){ ?> <li class="fb"><a href="<?php echo $face_url; ?>" title="facebook" target="_blank"></a></li><?php } ?>
               <?php $social_twitter = Configure::read('GlobalSettings.social_url_twitter');
               if(!empty($social_twitter)){ ?> 
               <li class="tw"><a href="<?php echo $social_twitter; ?>" title="twitter" target="_blank"></a></li>
               <?php } ?>
               <?php $social_linkedin = Configure::read('GlobalSettings.social_url_linkedin');
               if(!empty($social_linkedin)){ ?> 
               <li class="linkedin"><a href="<?php echo $social_linkedin; ?>" title="linkedin" target="_blank"></a></li> 
               <?php } ?>
               <?php $social_youtube = Configure::read('GlobalSettings.social_url_youtube');
               if(!empty($social_youtube)){ ?> 
               <li class="youtube"><a href="<?php echo $social_youtube; ?>" title="youtube" target="_blank"></a></li>
               <?php } ?>
               <?php $social_google_plus = Configure::read('GlobalSettings.social_url_google_plus');
               if(!empty($social_google_plus)){ ?> 
               <li class="googleplus"><a href="<?php echo $social_google_plus; ?>" title="google_plus" target="_blank"></a></li>
               <?php } ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container inner">
      <div class="row">
        <div class="col-sm-5 col-xs-12 coppyright"> &copy; <?php echo date('Y'); ?> - <?php echo __('All rights reserved.'); ?></div>
        <div class="col-sm-7 col-xs-12 bottom_links">
          <ul class="links">
            <li><a href="<?php echo $this->Html->url('/') ?>"><?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?></a></li>
            <li class="last"><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>" title="<?php echo __('Contact Us'); ?>"><?php echo __('Contact Us'); ?></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</footer> 
<button class="floating-btn" onclick="toggleMenu()">+</button>
<div class="floating-menu216" id="menu216">
  <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a>
  <a href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            'lang' => $currentLanguage
        )); ?>"><?php echo __('Our Products'); ?></a>
  <a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><?php echo __('News'); ?></a>
  <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
        <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a>
  <?php endforeach; ?> 
  <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>"><?php echo __('Contact Us'); ?></a> 
</div>