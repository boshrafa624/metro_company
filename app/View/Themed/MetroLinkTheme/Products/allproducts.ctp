<!-- Breadcrumbs -->
<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo __('All Products') ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>
<!-- Breadcrumbs End -->

<section class="main-container">
  <div class=" container">
    <div class="row">
      <div class="col-main col-sm-9 col-sm-push-3">
        <article class="col-main">
          <div class="page-title">
            <h2><?php echo __('All Products') ?></h2>
          </div>
          <div class="category-products">
            <ul class="products-grid">
            <?php foreach($products as $product): ?>
              <li class="item col-lg-4 col-md-3 col-sm-4 col-xs-12">
                <div class="item-inner">
                  <div class="product-block">
                    <div class="product-image"> <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>">
                      <figure class="product-display">
                      <?php
                             if($product['Product']['visibility']){
                                echo '<div class="sale-label sale-top-left">'.__('مباع').'</div>';
                            }
                            if (!empty($product['Attachment'][0]['path'])) {
                                $product['Attachment'][0]['path'] = unserialize($product['Attachment'][0]['path']); 
                                echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name'],'class' => 'lazyOwl product-mainpic','style' => 'display: block;'));
                                echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/'.$product['Attachment'][0]['path'][1],array('alt' => $product['Product']['name'],'class' => 'product-secondpic'));
                            }
                           
                        ?>                        
                      </a> </div>
                    <?php if (Configure::read('GlobalSettings.core_is_cart_active')){ ?>
                    <div class="product-meta">
                      <div class="product-action"> <a class="addcart" href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'addcart',$product['Product']['id'],'lang' => $currentLanguage)) ?>"> <i class="icon-shopping-cart">&nbsp;</i><?php echo __('Add To Cart') ?></a> <a class="quickview" href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>"> <i class="icon-zoom">&nbsp;</i> </a> </div>
                    </div>
                    <?php } ?>
                  </div>
                  <div class="item-info">
                    <div class="info-inner">
                      <div class="item-title"> <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>" title="Sample Product"><?php echo $product['Product']['name'] ?></a> </div>
                      <div class="item-content">
                        <div class="item-price">
                          <div class="price-box"> <span class="regular-price"> <?= __('price') ?> :  <span class="price"><?php 
                                if($this->Session->check('person_session')) {
                                    echo $product['Product']['s_price'];
                                } else {
                                    echo $product['Product']['g_price'];
                                } ?> $</span> </span> </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      </div>
      <!--	///*///======    End Col Main  ========= //*/// -->
      <?php echo $this->element('sidebar'); ?>
      <!--	///*///======    End Main Container  ========= //*/// --> 
    </div>
  </div>
</section>