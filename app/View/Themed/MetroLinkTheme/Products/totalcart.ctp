<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>          
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>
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
<section class="main-container">
    <article class="main-container-inner container">
        <div class="cart row">
            <div class="page-title">
                <h2><?php echo $title_for_layout ?></h2>
            </div>
            
            <!-- Alert Message -->
            <?php echo $this->Session->flash(); ?>
            
            <div class="alert alert-info">
                <i class="fa fa-lg fa-comments-o"></i> <?php echo __('Please Confirm Your Cart Then continue...') ?>
            </div>
            
            <div class="table-responsive">
                <table class="data-table cart-table" id="shopping-cart-table">
                    <colgroup>
                        <col width="1">
                        <col>
                        <col width="1">
                        <col width="1">
                        <col width="1">
                        <col width="1">
                    </colgroup>
                    <thead>
                        <tr class="first last">
                            <th class="hidden-phone">&nbsp;</th>
                            <th><?php echo __('Product') ?></th>
                            <th class="a-left"><?php echo __('Unit Price') ?></th>
                            <th class="a-left"><?php echo __('Qty') ?></th>
                            <th class="a-left"><?php echo __('Subtotal') ?></th>
                            <th class="a-left">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        echo $this->Form->create('Order',array(
                            'url' => array('controller' => 'Products','action' => 'confirmcart'),
                            'class' => 'form contact-form'
                        ));
                        $i = 0;
                        foreach($cart as $product): 
                            echo $this->Form->hidden('Detail.'.$i.'.product_id',array('value' => $product['Product']['id']));
                        ?>    
                        <tr>
                            <td class="hidden-phone">
                                <?php if (!empty($product['image'])): ?>
                                    <?php 
                                        $path = $product['image']['Attachment']['path'];
                                        echo $this->Html->image(
                                            '/img/attachments/'.$path[0].'/small_'.$path[1],
                                            array(
                                                'class' => 'product-image',
                                                'alt' => $product['Product']['name'],
                                                'width' => '75'
                                            )
                                    ); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <h2 class="product-name">
                                    <a href="#"><?php echo $product['Product']['name']; ?></a>
                                </h2>
                            </td>
                            <td class="a-left">
                                <span class="cart-price">
                                    <span class="price"><?php echo $product['Product']['s_price']; ?>$</span>
                                </span>
                            </td>
                            <td class="a-left">
                                <?php 
                                echo $this->Form->input('Detail.'.$i.'.quantity',array(
                                    'label' => false,
                                    'value' => $product['Product']['count'],
                                    'type' => 'number',
                                    'data_price' => $product['Product']['s_price'],
                                    'onchange' => 'myFunction('.$i.')',
                                    'min' => 0,
                                    'class' => 'input-text qty',
                                    'size' => '4'
                                ));
                                ?>
                            </td>
                            <td class="a-left">
                                <span class="cart-price">
                                    <span class="price" id="d_total_<?php echo $i ?>">
                                        <?php echo $product['Product']['s_price'] * $product['Product']['count']; ?>
                                    </span>$
                                </span>
                            </td>
                            <td class="a-left last">
                                <a class="remove-item" href="<?php echo $this->Html->url(array(
                                    'controller' => 'Products',
                                    'action' => 'removecart',
                                    $product['Product']['id']
                                )); ?>" title="<?php echo __('Delete From Cart') ?>">
                                    <span><?php echo __('Remove item') ?></span>
                                </a>
                            </td>
                        </tr>
                        <?php $i++; endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="first last">
                            <td class="a-right last" colspan="6">
                                <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>" class="button btn-continue">
                                    <span><?php echo __('Continue Shopping') ?></span>
                                </a>
                                <button class="button btn-update" type="button">
                                    <span><?php echo __('Update Cart') ?></span>
                                </button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="cart-collaterals">
                <div class="totals col-2">
                    <h3><?php echo __('Shopping Cart Total') ?></h3>
                    <div class="inner">
                        <table id="shopping-cart-totals-table">
                            <tfoot>
                                <tr>
                                    <td class="a-left" colspan="1">
                                        <strong><?php echo __('Grand Total') ?></strong>
                                    </td>
                                    <td class="a-right">
                                        <strong>
                                            <span class="price" id="total_price"><?php echo $this->Session->read('person_total_price'); ?></span>$
                                        </strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                        <ul class="checkout">
                            <li>
                                <?php echo $this->Form->end(array(
                                    'label' => __('Proceed to Checkout'),
                                    'div' => false, 
                                    'class' => 'button btn-proceed-checkout'
                                )); ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </article>
</section>