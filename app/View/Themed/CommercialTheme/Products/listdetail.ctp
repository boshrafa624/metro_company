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
                    <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'orderlist','lang' => $currentLanguage)) ?>"><?php echo __d('admin','List Orders'); ?></a>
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
            <div class="col-sm-10 col-md-offset-1">
                <!-- Row -->
                <div class="row">      
                    <!-- Col -->
                    <div class="col-md-12">
        				<!-- Alert Message -->
       					<?php echo $this->Session->flash(); ?>
        				
                    </div>
                    <!-- End Col -->                       
                </div>
                <!-- End Row -->
                
                <div class="col-sm-12 mb-40">
                    <div class="row">  
                        <h2 class="blog-item-title font-alt"><?php echo $title_for_layout ?></h2>
                   </div>
                   <div class="row">  
                   <p style="font-size: 16px;">
                    <span><?php echo __('Id') ?> : <b><?php echo $order['Order']['id'] ?></b></span><br/>
                    <span><?php echo __('Username') ?> <b><?php echo $order['User']['username'] ?></b></span><br>
                    <span><?php echo __('State') ?> : <b><?php if($order['Order']['state'] == 1){echo '<font color=red>'.__('منفذة').'</font>';}else{echo '<font color=green>'.__('جديدة').'</font>';}?></b></span><br>
                    <span><?php echo __('Total Price') ?> : <b><?php echo $order['Order']['total_price'] ?></b></span>$<br/>
                    </p>
                    <table class="table table-striped shopping-cart-table">
                            <tr>
                                <th class="hidden-xs">
                                     <?php echo __('image') ?>
                                </th>
                                <th>
                                     <?php echo __('Product') ?>
                                </th>
                        		<th>
                                     <?php echo __('Count') ?>
                                </th>
                        		<th>
                                    <?php echo __(' price') ?>
                                </th>
                                <th>
                                    <?php echo __('Total Price') ?>                                </th>
                                 <th>
                            </tr>
                            <?php 
                            
                            foreach ($details as $detail):
                            ?>    
                            <tr>
                                <td class="hidden-xs"><?php
                                    if (isset($detail['Product']['Attachment'][0]) and !empty($detail['Product']['Attachment'][0]) and 0 == $detail['Product']['Attachment'][0]['type']) {
                                        $detail['Product']['Attachment'][0]['path'] = unserialize($detail['Product']['Attachment'][0]['path']);
                                        echo $this->Html->image('/img/attachments/'.$detail['Product']['Attachment'][0]['path'][0].'/small_'.$detail['Product']['Attachment'][0]['path'][1],array('alt' => __('Load image')));  
                                    } else {
                                        echo "لا يوجد";
                                    }
                                    ?>&nbsp;</td>
                        		<td><?php echo h($detail['Product']['nameTranslation'][0]['content']); ?>&nbsp;</td>
                                <td><?php echo h($detail['Detail']['quantity']); ?>&nbsp;</td>
                        		<td><?php echo h($detail['Detail']['single_price']); ?>&nbsp;</td>
                        		<td><?php echo h($detail['Detail']['total_price']); ?>&nbsp;</td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                        </div>
                </div>
                
            </div>
            <!-- End Content -->    
        </div>  
    </div>
</section>
<!-- End Section -->