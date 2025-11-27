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
                    <table class="table table-striped shopping-cart-table">
                            <tr>
                                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
                        		<th><?php echo $this->Paginator->sort('created'); ?></th>
                        		<th><?php echo $this->Paginator->sort('state'); ?></th>
                                <th>التحرير</th>
                            </tr>
                            <?php 
                            
                            foreach ($orders as $order):
                            ?>    
                            <tr>
                                <td><?php echo h($order['Order']['id']); ?>&nbsp;</td>
                        		<td><?php echo h($order['User']['created']); ?>&nbsp;</td>
                        		<td><?php if($order['Order']['state'] == 1){echo '<font color=red><b>'.__('منفذة').'</b></font>';}else{echo '<font color=green><b>'.__('جديدة').'</b></font>';}?>&nbsp;</td>
                        		<td>
                                    <?php echo $this->Html->link(__d('admin','Show Details'), array('controller' => 'Products','action' => 'listdetail', $order['Order']['id'])); ?> | 
                        			<?php //echo $this->Form->postLink('حذف', array('controller' => 'Products','action' => 'deleteorder', $order['Order']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $order['Order']['id'])); ?>
                        		</td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                        </div>
                    <hr />  
                    <!-- Pagination -->
                    <div class="pagination">
                    <?php
                		echo $this->Paginator->prev(__('previous'), array('tag' => ''), null, array('style' => 'display:none'));
                		echo $this->Paginator->numbers(array('separator' => '','tag' => '','currentClass' => 'active','currentTag' => 'a'));
                		echo $this->Paginator->next(__('next'), array('tag' => ''), null, array('style' => 'display:none'));
                	?>
                    </div>

                    
                </div>
                
            </div>
            <!-- End Content -->    
        </div>  
    </div>
</section>
<!-- End Section -->