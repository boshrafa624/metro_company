  <div class="col-sm-3 col-xs-12 col-sm-pull-9">
    <aside class="col-left sidebar">
      <div class="LHS-nav">
      <?php echo $this->element('megaMenu'); ?>
      </div>
    <?php 
    if(Configure::read('GlobalSettings.core_is_cart_active')){  
    $cart = array();
    if($this->Session->check('person_cart')){
        $cart = $this->Session->read('person_cart');
        $removeLink = 'removecart';
        $ses = 'person_cart';
    }    
    if(!empty($cart)){  
    ?>
      <div class="block block-cart" style="margin-top: 15px;">
        <div class="block-title "><?php echo __('Cart'); ?></div>
        <div class="block-content">
          <div class="summary">
            <p class="amount">There are <a href="#"><?= sizeof($cart).' '.__('items')?> </a> in your cart.</p>
            <p class="subtotal"> <span class="label"><?php echo __('Total Price') ?>:</span> <span class="price"><?php echo $this->Session->read('person_total_price').' $'; ?></span> </p>
          </div>
          <div class="ajax-checkout">
            <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'totalcart')); ?>" class="button button-checkout" title="Submit"><span><?= __('Checkout') ?></span></a>
          </div>
          <p class="block-subtitle">Recently added item(s) </p>
          <ul>
          <?php foreach($cart as $product): ?>
            <li class="item"> <a href="javascript:void(0)" title="<?php echo $product['Product']['name']; ?>" class="product-image">
            <?php 
                if (!empty($product['image'])) {
                    $path = $product['image']['Attachment']['path'];
                    echo $this->Html->image('/img/attachments/'.$path[0].'/small_'.$path[1],array('width' => '60','alt' => $product['Product']['name']));
                } else { ?>
                   <img width="60" src="<?php echo $this->Html->url('/img/'.$currentTheme.'/product1.jpg')?>/" alt="<?php echo $product['Product']['name']; ?>"> 
            <?php } ?>                
            </a>
              <div class="product_details">
                <div class="access"> <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => $removeLink,$product['Product']['id'])); ?>" title="<?php echo __('delete') ?>" class="btn-remove1"> <span class="icon"></span> <?php echo __('delete') ?> </a> </div>
                <p class="product-name"> <a href="#"><?php echo $product['Product']['name']; ?></a> </p>
                <strong><?= $product['Product']['count'] ?></strong> x <span class="price"><?= $product['Product']['s_price'].'$'; ?></span> </div>
            </li>
          <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php }} ?>
    </aside>
  </div>