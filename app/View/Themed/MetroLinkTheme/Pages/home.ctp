<?php
if(__('diriction') == 'rtl'){
    echo $this->Html->css(array(
        $currentTheme.'/slider_rtl',           
        ),array('inline' => false,'media' => 'all'));
        
} else {
    echo $this->Html->css(array(
        $currentTheme.'/slider_ltr',           
        ),array('inline' => false,'media' => 'all'));
}   
            
    echo $this->Html->script(array(
        $currentTheme.'/slider',
        ),array('block' => 'scriptBottom'));
    $this->Html->scriptBlock('
        jQuery(function() {
            jQuery(".slideshow").cycle({
                fx: "scrollHorz", 
                easing: "easeInOutCubic", 
                timeout: 10000, 
                speedOut: 800, 
                speedIn: 800, 
                sync: 1, 
                pause: 1, 
                fit: 0,
                pager: "#home-slides-pager",
                prev: "#home-slides-prev",
                next: "#home-slides-next"
            });
        });
    ', array('inline' => false, 'block' => 'scriptBottom'));
    App::uses('Sanitize', 'Utility');
?>  
<?php 
echo $this->element('advertise');
echo $this->element('slider1'); ?>
<!-- Best Seller Slider -->
<section class="main-col">
  <div class="container">
    <div class="best-seller-pro">
      <div class="slider-items-products">
        <div class="new_title center">
          <h2><?php echo __('Poupular Products') ?></h2>
        </div>
        <div id="best-seller-slider" class="product-flexslider hidden-buttons">
          <div class="slider-items slider-width-col6"> 
            <?php foreach($lastProducts as $product): ?>
            <!-- Item -->
            <div class="col-xs-12 col-sm-6 col-md-3">
              <div class="item">
                <div class="col-item">
                  <div class="item-inner">
                    <div class="product-block">
                      <div class="product-image"> 
                        <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>">
                          <figure class="product-display">
                            <?php
                            if($product['Product']['visibility']){
                              echo '<div class="sale-label sale-top-left">'.__('مباع').'</div>';
                            }
                            if (!empty($product['Attachment'][0]['path'])) {
                              $product['Attachment'][0]['path'] = unserialize($product['Attachment'][0]['path']); 
                              echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name'],'class' => 'product-mainpic','style' => 'display: block;'));
                              echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name'],'class' => 'product-secondpic'));
                            }
                            ?>
                          </figure>
                        </a> 
                      </div>
                      <?php if (Configure::read('GlobalSettings.core_is_cart_active')): ?>
                        <div class="product-meta">
                          <div class="product-action"> 
                            <a class="addcart" href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'addcart',$product['Product']['id'],'lang' => $currentLanguage)) ?>"> 
                              <i class="icon-shopping-cart">&nbsp;</i><?php echo __('Add To Cart') ?>
                            </a> 
                            <a class="quickview" href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>"> 
                              <i class="icon-zoom">&nbsp;</i> 
                            </a> 
                          </div>
                        </div>
                      <?php endif; ?>
                    </div>
                    <div class="item-info">
                      <div class="info-inner">
                        <div class="item-title"> 
                          <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>" title="<?= $product['Product']['name'] ?>">
                            <?php echo $product['Product']['name'] ?>
                          </a> 
                        </div>
                        <div class="item-content">
                          <div class="item-price">
                            <div class="price-box"> 
                              <span class="regular-price"> 
                                <?= __('price') ?> : 
                                <span class="price">
                                  <?php 
                                  if($this->Session->check('person_session')) {
                                    echo $product['Product']['s_price'];
                                  } else {
                                    echo $product['Product']['g_price'];
                                  } 
                                  ?> $
                                </span> 
                              </span> 
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- End Item --> 
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Best Seller Slider -->

<section class="blog_fix latest-news">
  <div class="container">
    <div class="row">
      <div class="new_title center">
        <h2><span><?= __('Last News') ?></span></h2>
      </div>
      <?php foreach($lastNews as $n): ?>
      <div class="col-xs-12 col-sm-3">
        <div class="blog_inner">
          <div class="blog-img">
            <?php 
                if (!empty($n['News']['image'])) {
                    echo $this->Html->image('/img/news/'.$n['News']['image'][0].'/larg_'.$n['News']['image'][1],array('alt' => $n['News']['name']));
                }
            ?>
            <div class="mask"> <a class="info" href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>"><?php echo __('Read more'); ?></a> </div>
          </div>
          <h2><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>"><?php echo $n['News']['name']; ?></a> </h2>
          <div class="post-date"><i class="icon-calendar"></i><?php echo $n['News']['created']; ?></div>
          <p><?php 
                $n['News']['description'] = Sanitize::stripAll($n['News']['description']);
                $n['News']['description'] = Sanitize::stripTags($n['News']['description'],'p','span','br','table','tr','td');
                echo CakeText::truncate($n['News']['description'],500,array('ellipsis' => '...','exact' => false));
            ?></p>
        </div>
      </div>
      <?php endforeach; ?>  
    </div>
  </div>
</section>