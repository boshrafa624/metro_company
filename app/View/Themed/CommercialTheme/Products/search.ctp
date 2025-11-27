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
        
        //App::uses('String', 'Utility'); 
        App::uses('Sanitize', 'Utility');
?>
<style type="text/css">
<!--
	div.niceshow:hover{
	   border: 2px solid red;
       padding-top: 0px ;
       padding-bottom: 0px;
	}
-->
</style>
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
                    <a href="#"><?php echo $title_for_layout ?></a>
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
            <div class="col-sm-8 col-md-offset-1">
                
                <!-- Content -->
                <div class="col-sm-12">
                    <h2><?php echo $title_for_layout ?></h2>
                    <div class="row multi-columns-row">
                        <?php foreach($products as $product): ?>
                        <!-- Shop Item -->
                        <div class="col-md-4 col-lg-4 mb-60 mb-xs-40 niceshow">
                            
                            <div class="post-prev-img">
                                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>">
                                    <?php
                                        if (!empty($product['Attachment'][0]['path'])) {
                                            $product['Attachment'][0]['path'] = unserialize($product['Attachment'][0]['path']); 
                                            echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/larg_'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name']));
                                        }
                                        if($product['Product']['visibility']){
                                            echo ' <div class="intro-label-round">'.__('مباع').'</div>';
                                        }
                                    ?>
                                </a>
                            </div>
                            
                            <div class="post-prev-title font-alt align-center">
                                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>"><?php echo $product['Product']['name'] ?></a>
                            </div>

                            <div class="post-prev-text align-center">
                                <strong><?php 
                                if($this->Session->check('person_session')) {
                                    echo $product['Product']['s_price'];
                                } else {
                                    echo $product['Product']['g_price'];
                                } ?> $</strong>
                            </div>
                            <?php if($this->Session->check('person_session') && !$product['Product']['visibility']) { ?>
                            <div class="post-prev-more align-center">
                                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'addcart',$product['Product']['id'],'lang' => $currentLanguage)) ?>" class="btn btn-mod btn-gray btn-round"><i class="fa fa-shopping-cart"></i> <?php echo __('Add To Cart') ?></a>
                            </div>
                            <?php } ?>
                        </div>
                        <!-- End Shop Item -->
                        <?php endforeach; ?>
                    </div>  
                    <!-- Pagination -->
                    <div class="pagination">
                    <?php
                		echo $this->Paginator->prev(__('previous'), array('tag' => ''), null, array('style' => 'display:none'));
                		echo $this->Paginator->numbers(array('separator' => '','tag' => '','currentClass' => 'active','currentTag' => 'a'));
                		echo $this->Paginator->next(__('next'), array('tag' => ''), null, array('style' => 'display:none'));
                	?>
                    </div>
                    <!-- End Pagination -->
                </div>
                <!-- End Content -->
            </div>
            <!-- End Content -->  
            
            <!-- Sidebar -->
            <div class="col-sm-4 col-md-3 sidebar">
                <?php              
                    echo $this->element('sidebar');
                 ?>   
            </div>
            <!-- End Sidebar -->   
        </div>  
    </div>
</section>
<!-- End Section -->