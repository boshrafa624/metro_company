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
<section class="small-section bg-gray pt-30 pb-30">
    <div class="relative container align-right">
        <div class="row"> 
            <div class="col-md-8">
                <h1 class="hs-line-11 font-alt mb-0"><?php echo $title_for_layout ?></h1>
            </div>
            
            <div class="col-md-4 mt-30">
                <div class="mod-breadcrumbs font-alt align-left">
                    <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a>&nbsp;/&nbsp;
                    <?php 
                    echo $this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage));
                    ?>
                </div>
                
            </div>
        </div>
        
    </div>
</section>
<!-- End Head Section -->
<!-- Section -->
<section class="page-section">
    <div class="container relative">
        
        <!-- Product Content -->
        <div class="row mb-60 mb-xs-30">
            
            <!-- Product Images -->
            <div class="col-md-4 mb-md-30">
                
                <div class="post-prev-img">
                <?php foreach($photo_attachments as $attachment):  ?>
                    <a href="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" class="lightbox-gallery-3 mfp-image">
                    <img src="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/larg_'.$attachment['Attachment']['path'][1]); ?>" alt="<?php echo $product['Product']['name'];?>" /></a>
                    <div class="intro-label">
                        <span class="label label-danger bg-red"></span>
                    </div>
                <?php break; endforeach; ?>
                </div>
                
                <div class="row">
                    <?php if(sizeof($photo_attachments) > 1){ 
                     $i = 1; foreach($photo_attachments as $attachment): 
                     if($i == 1){$i++; continue;}    
                    ?>
                    <div class="col-xs-3 post-prev-img">
                        <a href="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" class="lightbox-gallery-3 mfp-image"><img src="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/small_'.$attachment['Attachment']['path'][1]); ?>" alt="<?php echo $product['Product']['name'];?>" /></a>
                    </div>
                    <?php
                    endforeach;
                     } ?>
                    
                </div>
                
            </div>
            <!-- End Product Images -->
            
            <!-- Product Description -->
            <div class="col-sm-8 col-md-5 mb-xs-40">
                
                <h3 class="mt-0"><?php echo $product['Product']['name'];?></h3>
                
                <hr class="mt-0 mb-30"/>
                
                <div class="row">
                    <div class="col-xs-6 lead mt-0 mb-20">
                        <strong><?php 
                                if($this->Session->check('person_session')) {
                                    echo $product['Product']['s_price'];
                                } else {
                                    echo $product['Product']['g_price'];
                                } ?>$</strong>
                    </div>
                </div>
                
                <hr class="mt-0 mb-30"/> 
                
                <div class="section-text mb-30">
                    <?php echo $product['Product']['description'];?>
                </div>
                <?php if($this->Session->check('person_session') && !$product['Product']['visibility']) { ?>
                    <hr class="mt-0 mb-30"/> 
                    <div class="mb-30">
                        <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'addcart',$product['Product']['id'],'lang' => $currentLanguage)) ?>" class="btn btn-mod btn-large btn-round"><?php echo __('Add To Cart') ?></a> 
                    </div>
                <?php } ?>
                
                <hr class="mt-0 mb-30"/> 
                
                <div class="section-text small">
                    <div><?php echo __('Category').':'.$this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage)); ?> </div>
                </div>
                
            </div>
            <!-- End Product Description -->
            
            <!-- Features -->
            <div class="col-sm-4 col-md-3 sidebar">
                <?php              
                    echo $this->element('sidebar');
                 ?>   
            </div>
        </div>
        <!-- End Product Content -->
    </div>
</section>
<!-- End Section -->