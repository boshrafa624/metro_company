<?php
    if(__('diriction') == 'rtl'){
        echo $this->Html->css(array(
            $currentTheme.'/bootstrap.min_rtl',
            $currentTheme.'/bootstrap-rtl.min',
            $currentTheme.'/style_rtl',
            $currentTheme.'/style-responsive_rtl',
            $currentTheme.'/animate.min',
            $currentTheme.'/vertical-rhythm.min',
            $currentTheme.'/owl.carousel',
            $currentTheme.'/magnific-popup'
            ),array('inline' => false));
    }else{
        echo $this->Html->css(array(
            $currentTheme.'/bootstrap.min_ltr',
            $currentTheme.'/style_ltr',
            $currentTheme.'/style-responsive_ltr',
            $currentTheme.'/animate.min',
            $currentTheme.'/vertical-rhythm.min',
            $currentTheme.'/owl.carousel',
            $currentTheme.'/magnific-popup'
            ),array('inline' => false));
    }
    
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/jquery.easing.1.3',
        $currentTheme.'/bootstrap.min',
        $currentTheme.'/SmoothScroll',
        $currentTheme.'/jquery.scrollTo.min',
        $currentTheme.'/jquery.localScroll.min',
        $currentTheme.'/jquery.viewport.mini',
        $currentTheme.'/jquery.countTo',
        $currentTheme.'/jquery.appear',
        $currentTheme.'/jquery.sticky',
        $currentTheme.'/jquery.parallax-1.1.3',
        $currentTheme.'/jquery.fitvids',
        $currentTheme.'/owl.carousel.min',
        $currentTheme.'/isotope.pkgd.min',
        $currentTheme.'/imagesloaded.pkgd.min',
        $currentTheme.'/jquery.magnific-popup.min',
        //'https://maps.googleapis.com/maps/api/js?key=AIzaSyAZsDkJFLS0b59q7cmW0EprwfcfUA8d9dg',
        //'gmap3.min',
        $currentTheme.'/wow.min',
        $currentTheme.'/masonry.pkgd.min',
        $currentTheme.'/jquery.simple-text-rotator.min',
        $currentTheme.'/all',
        //$currentTheme.'/contact-form',
        $currentTheme.'/jquery.ajaxchimp.min',
        ),array('block' => 'scriptBottom'));
?>
<!-- Head Section -->
<section class="small-section bg-gray-lighter">
    <div class="relative container align-right">
        
        <div class="row">
            
            <div class="col-md-8">
                <h1 class="hs-line-11 font-alt mb-20 mb-xs-0"><?php echo __('Contact Us') ?></h1>
                <div class="hs-line-4 font-alt black">
                    
                </div>
            </div>
            
            <div class="col-md-4 mt-30">
                <div class="mod-breadcrumbs font-alt align-left">
                    <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a>&nbsp;/&nbsp;
                    <a href="#"><?php echo __('Contact Us') ?></a>
                </div>
                
            </div>
        </div>
        
    </div>
</section>
<!-- End Head Section -->

<section class="page-section" id="contact">
    <div class="container relative">
        
        <h2 class="section-title font-alt mb-70 mb-sm-40">
            <?php echo __('Contact Us') ?>
        </h2>
        
        <div class="row mb-60 mb-xs-40">
            
            <div class="col-md-8 col-md-offset-2">
                <div class="row">
                    
                    <!-- Phone -->
                    <div class="col-sm-6 col-lg-4 pt-20 pb-20 pb-xs-0">
                        <div class="contact-item">
                            <div class="ci-icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="ci-title font-alt">
                                <?php echo __('Phone') ?>
                            </div>
                            <div class="ci-text">
                                <?php echo Configure::read('GlobalSettings.core_phone_number'); ?>
                            </div>
                        </div>
                    </div>
                    <!-- End Phone -->
                    
                    <!-- Address -->
                    <div class="col-sm-6 col-lg-4 pt-20 pb-20 pb-xs-0">
                        <div class="contact-item">
                            <div class="ci-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="ci-title font-alt">
                                <?php echo __('Address') ?>
                            </div>
                            <div class="ci-text">
                                <?php echo Configure::read('GlobalSettings.core_address_company'); ?>
                            </div>
                        </div>
                    </div>
                    <!-- End Address -->
                    
                    <!-- Email -->
                    <div class="col-sm-6 col-lg-4 pt-20 pb-20 pb-xs-0">
                        <div class="contact-item">
                            <div class="ci-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="ci-title font-alt">
                                <?php echo __('Email') ?>
                            </div>
                            <div class="ci-text">
                                <a href="mailto:<?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?>"><?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?></a>
                            </div>
                        </div>
                    </div>
                    <!-- End Email -->
                    
                </div>
            </div>
            
        </div>
        
        <!-- Contact Form -->                            
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                
                <form method="post" action="<?php echo $this->Html->url(array('controller' => 'Pages', 'action' => 'contact','lang' => $currentLanguage)) ?>" class="form contact-form" id="contact_form">
                    <div class="clearfix">
                        
                        <div class="cf-right-col">
                            
                            <!-- Name -->
                            <div class="form-group">
                                <input type="text" name="data[Page][username]" id="name" class="input-md round form-control" placeholder="<?php echo __('Your Name') ?>" pattern=".{3,100}" required>
                            </div>
                            
                            <!-- Email -->
                            <div class="form-group">
                                <input type="email" name="data[Page][email]" id="email" class="input-md round form-control" placeholder="<?php echo __('Your Email') ?>" pattern=".{5,100}" required>
                            </div>
                            
                        </div>
                        
                        <div class="cf-left-col">
                            
                            <!-- Message -->
                            <div class="form-group">                                            
                                <textarea name="data[Page][description]" id="message" class="input-md round form-control" style="height: 84px;" placeholder="<?php echo __('Description') ?>"></textarea>
                            </div>
                            
                        </div>
                        
                    </div>
                    
                    <div class="clearfix">
                        
                        <div class="cf-right-col">
                            
                            <!-- Inform Tip -->                                        
                            <div class="form-tip pt-20">
                                <i class="fa fa-info-circle"></i> <?php echo __('All the fields are required'); ?>
                            </div>
                            
                        </div>
                        
                        <div class="cf-left-col">
                            
                            <!-- Send Button -->
                            <div class="align-left pt-10">
                                <input type="submit" class="submit_btn btn btn-mod btn-medium btn-round" id="submit_btn" value="<?php echo __('Submit') ?>" />
                            </div>
                            
                        </div>
                        
                    </div>
                    
                    
                    
                    <div id="result"></div>
                </form>
                
            </div>
        </div>
        <!-- End Contact Form -->
        
    </div>
</section>
<!-- End Contact Section -->