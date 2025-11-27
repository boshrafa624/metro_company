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
        $currentTheme.'/contact-form',
        $currentTheme.'/jquery.ajaxchimp.min',
        ),array('block' => 'scriptBottom'));
        
$this->Html->scriptStart(array('block' => 'scriptBottom'));   ?>
 $(document).ready(function () {
    $("#showHide").click(function () {
        if ($("#password").attr("type")=="password") {
            $("#password").attr("type", "text");
        }else {
            $("#password").attr("type", "password");
        }
    });
 });
<?php
       $this->Html->scriptEnd();        
        //App::uses('String', 'Utility'); 
        //App::uses('Sanitize', 'Utility');
?>
<!-- Head Section -->
<section class="small-section bg-gray-lighter">
    <div class="relative container align-right">
        
        <div class="row">
            
            <div class="col-md-8">
                <h1 class="hs-line-11 font-alt mb-20 mb-xs-0"><?php echo __('login') ?></h1>
                <div class="hs-line-4 font-alt black">
                    
                </div>
            </div>
            
            <div class="col-md-4 mt-30">
                <div class="mod-breadcrumbs font-alt align-left">
                    <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a>&nbsp;/&nbsp;
                    <a href="#"><?php echo __('login') ?></a>
                </div>
                
            </div>
        </div>
        
    </div>
</section>
<!-- End Head Section -->

<!-- Section -->
<section class="page-section" id="login">
    <div class="container relative">
        
        <!-- Row -->
         <?php 
        $massage = CakeSession::read('Message.flash.message');
        if(isset($massage) && !empty($massage)){ ?>
        <div class="row">      
            <!-- Col -->
            <div class="col-md-8 col-md-offset-2">
				<!-- Error Notice -->
				<div class="alert error">
					<i class="fa fa-lg  fa-times-circle"></i> <?php echo CakeSession::read('Message.flash.message'); ?>
				</div> 
            </div>
            <!-- End Col -->                       
        </div>
        <?php } ?>
        <!-- End Row -->
        
        <!-- Nav Tabs -->
        <div class="align-center mb-40 mb-xxs-30">
            <ul class="nav nav-tabs tpl-minimal-tabs">
                
                <li class="active">
                    <a href="#mini-one" data-toggle="tab"><?php echo __('login') ?></a>
                </li>
                
            </ul>
        </div>
        <!-- End Nav Tabs -->
        
        <!-- Tab panes -->
        <div class="tab-content tpl-minimal-tabs-cont section-text">
            
            <div class="tab-pane fade in active" id="mini-one">
                
                <!-- Login Form -->                            
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <?php echo $this->Form->create('User',array('url' => array('controller' => 'Users','action' => 'logincustomer'),
                        'id' => 'contact_form','class' => 'form contact-form',
                        'inputDefaults' => array('class' => 'input-md round form-control','div' => array('class' => 'form-group')))); ?>
                            <div class="clearfix">
                                
                                <!-- Username -->
                                <div class="form-group">
                                <?php echo $this->Form->input('username',array('placeholder' => __('username'),'pattern' => '.{3,100}','id' => 'username')) ?>
                                   
                                </div>
                                
                                <!-- Password -->
                                <div class="form-group">
                                <?php echo $this->Form->input('password',array('placeholder' => __('password'),'id' => 'password','pattern' => '.{5,100}')) ?>
                                </div>
                                    
                            </div>
                            
                            <div class="clearfix">
                                
                                <div class="cf-right-col">
                                    
                                    <!-- Inform Tip -->                                        
                                    <div class="form-tip pt-20">
                                        <input type="checkbox" id="showHide"/> <?php echo __('Show/Hide Password?') ?>
                                    </div>
                                    
                                </div>
                                
                                <div class="cf-left-col">
                                    
                                    <!-- Send Button -->
                                    <div class="align-left pt-10">
                                        <button class="submit_btn btn btn-mod btn-medium btn-round" id="login-btn"><?php echo __('login') ?></button>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            
                        </form>
                        
                    </div>
                </div>
                <!-- End Login Form -->
                
            </div>
            
        </div>
        
    </div>
</section>
<!-- End Section -->