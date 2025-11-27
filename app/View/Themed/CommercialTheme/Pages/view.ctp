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
?>
<!-- Head Section -->
<section class="small-section bg-gray-lighter">
    <div class="relative container align-right">
        
        <div class="row">
            
            <div class="col-md-8">
                <h1 class="hs-line-11 font-alt mb-20 mb-xs-0"><?php echo $page['Page']['name'] ?></h1>
                <div class="hs-line-4 font-alt black">
                    
                </div>
            </div>
            
            <div class="col-md-4 mt-30">
                <div class="mod-breadcrumbs font-alt align-left">
                    <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a>&nbsp;/&nbsp;
                    <a href="#"><?php echo $page['Page']['name'] ?></a>
                </div>
                
            </div>
        </div>
        
    </div>
</section>
<!-- End Head Section -->

<!-- Section -->
<section class="page-section">
    <div class="container relative">
        
        <div class="row">
            
            <!-- Content -->
            <div class="col-sm-10 col-sm-offset-1">
                
                <!-- Post -->
                <div class="blog-item mb-80 mb-xs-40">
                    
                    <!-- Text -->
					<div class="blog-item-body">
					    
                        <h1 class="mt-0 font-alt"><?php echo $page['Page']['name'] ?></h1>
                        <!-- End Text -->   
                        
                        <?php if (!empty($page['Page']['image'])) {?>
                        <!-- Media Gallery -->
                        <div class="blog-media mt-40 mb-40 mb-xs-30">
                            <ul class="clearlist">
                                <li>
                                <?php
                                        echo $this->Html->image('/img/pages/'.$page['Page']['image'][0].'/'.$page['Page']['image'][1],array('alt' => $page['Page']['name']));
                                ?>
                                </li>
                            </ul>
                        </div>
						<?php  } ?>
                        <?php echo $page['Page']['description'] ?> 
					</div>
                    <!-- End Text -->
					
				</div>
				<!-- End Post -->
                
            </div>
            <!-- End Content -->
            
        </div>
<?php if (isset($albums_page) && sizeof($albums_page) > 0): ?>
<ul class="works-grid work-grid-gut clearfix font-alt hover-white hide-titles" id="work-grid">
        <?php foreach($albums_page as $image):  ?>
        <li class="work-item mix photography">
            <a href="<?php echo $this->Html->url('/img/pimages/'.$image['Pimage']['path'][0].'/'.$image['Pimage']['path'][1]); ?>" class="work-lightbox-link mfp-image">
                <div class="work-img">
                    <img src="<?php echo $this->Html->url('/img/pimages/'.$image['Pimage']['path'][0].'/'.$image['Pimage']['path'][1]); ?>" alt="Work" />
                </div>
                <div class="work-intro">
                    <h3 class="work-title"><?php echo $image['Pimage']['name'] ?></h3>
                    <div class="work-descr">
                        <?php echo $image['Pimage']['name'] ?>
                    </div>
                </div>
            </a>
        </li>
        <?php endforeach; ?>
</ul>
<?php endif; ?>
    </div>
</section>
<!-- End Section -->
