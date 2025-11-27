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
        $cart = $this->Session->read('person_cart'); 
?>
<script>
function myFunction(y) {
    var e = document.getElementById("Detail"+y+"Quantity");
    var q = e.value;
    var p = e.getAttribute("data_price");
    var t = p * q;
    var total = 0;
    document.getElementById("d_total_"+y).innerHTML = t.toString();
    for (i = 0; i < <?php echo sizeof($cart) ?>; i++) {
        total += parseFloat(document.getElementById("d_total_"+i).innerHTML);
    } 
    document.getElementById("total_price").innerHTML = total;
}
</script>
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
                        <div class="alert info">
							<i class="fa fa-lg fa-comments-o"></i> <?php echo __('Please Confirm Your Cart Then continue...') ?>
						</div>
                   </div>
                   <div class="row">  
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
                                    
                                </th>
                            </tr>
                            <?php 
                            echo $this->Form->create('Order',array('url' => array('controller' => 'Products','action' => 'confirmcart'),'class' => 'form contact-form'));
                            $i = 0;
                            foreach($cart as $product): 
                            echo $this->Form->hidden('Detail.'.$i.'.product_id',array('value' => $product['Product']['id']));
                            ?>    
                            <tr>
                                <td class="hidden-xs">
                                <?php if (!empty($product['image'])) {
                                    $path = $product['image']['Attachment']['path'];
                                    echo $this->Html->image('/img/attachments/'.$path[0].'/small_'.$path[1],array('class' => 'widget-posts-img','alt' => $product['Product']['name']));
                                } ?>
                                </td>
                                <td>
                                    <a href="#" title=""><?php echo $product['Product']['name']; ?></a>
                                </td>
                                <td>
                                    <?php 
                                    echo $this->Form->input('Detail.'.$i.'.quantity',array('label' => false,'value' => $product['Product']['count'],'type' => 'number','data_price' => $product['Product']['s_price'],'onchange' => 'myFunction('.$i.')','min' => 0,'style' => 'width:50px'));
                                    ?>
                                </td>
                                <td>
                                    <div class="d_single_<?php echo $i ?>"><?php echo $product['Product']['s_price'] ?></div> $
                                </td>
                                <td>
                                    <div id="d_total_<?php echo $i ?>"><?php echo $product['Product']['s_price'] * $product['Product']['count']; ?></div> $
                                </td>
                                <td>
                                    <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'removecart',$product['Product']['id'])); ?>"><i class="fa fa-times"></i> <span class="hidden-xs"><?php echo __('Delete From Cart') ?></span></a>
                                </td>
                            </tr>
                            <?php $i++; endforeach; ?>
                            <tr>
                                <td class="hidden-xs">
                                </td>
                                <td>                               
                                </td>
                                <td>                               
                                </td>
                                <td>
                                <b><?php echo __('Total Price') ?></b>
                                </td>
                                <td>
                                    <b id="total_price"><?php echo $this->Session->read('person_total_price'); ?></b>$
                                </td>
                                <td>
                                    
                                </td>
                            </tr>
                        </table>
                        </div>
                    <hr />  
                    
                    <div class="row">
                        <div class="col-sm-8">
                            <div>
                                <?php echo $this->Form->end(array('label' => __('Continue And Send Order'),'div' => false, 'class' => 'btn btn-mod btn-border btn-small btn-round')); ?>
                            </div>
                        </div>
                        <div class="col-sm-4 text align-left">
                            <div>
                                <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>" class="btn btn-mod btn-gray btn-round btn-small"><?php echo __('Update Cart') ?></a>
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
                
            </div>
            <!-- End Content -->    
        </div>  
    </div>
</section>
<!-- End Section -->