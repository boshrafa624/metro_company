<?php
$this->Html->style('
.status-pending { color: red; }
.status-complete { color: green; }
.price { font-weight: bold; }
.product-image { max-width: 80px; height: auto; }
.order-info { margin: 15px 0; }
', array('inline' => false));
?>

<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class=""><a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'orderlist','lang' => $currentLanguage)) ?>"><?php echo __d('admin','List Orders'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>

<section class="main-container col2-right-layout">
  <div class="main container">
    <div class="row">
      <div class="col-main col-sm-9">
        <div class="my-account">
          <div class="page-title">
            <h2><?php echo $title_for_layout ?></h2>
          </div>
          
          <!-- عرض رسائل التنبيه -->
          <?php echo $this->Session->flash(); ?>
          
          <div class="dashboard">
            <div class="welcome-msg">
              <strong><?php echo __('Order Details') ?></strong>
              <div class="order-info">
                <p>
                  <span><?php echo __('Order ID') ?>: <b><?php echo $order['Order']['id'] ?></b></span><br/>
                  <span><?php echo __('Customer') ?>: <b><?php echo $order['User']['username'] ?></b></span><br>
                  <span><?php echo __('Status') ?>: <b><?php if($order['Order']['state'] == 1){echo '<span class="status-pending">'.__('منفذة').'</span>';}else{echo '<span class="status-complete">'.__('جديدة').'</span>';}?></b></span><br>
                  <span><?php echo __('Total Price') ?>: <b class="price"><?php echo $order['Order']['total_price'] ?>$</b></span>
                </p>
              </div>
            </div>
            
            <div class="recent-orders">
              <div class="title-buttons"><strong><?php echo __('Order Items') ?></strong></div>
              <div class="table-responsive">
                <table class="data-table" id="my-orders-table">
                  <col>
                  <col>
                  <col width="1">
                  <col width="1">
                  <col width="1">
                  <thead>
                    <tr class="first last">
                      <th><?php echo __('Image') ?></th>
                      <th><?php echo __('Product') ?></th>
                      <th><?php echo __('Quantity') ?></th>
                      <th><?php echo __('Unit Price') ?></th>
                      <th><?php echo __('Total Price') ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($details as $detail): ?>
                    <tr>
                      <td>
                        <?php if (isset($detail['Product']['Attachment'][0]) && !empty($detail['Product']['Attachment'][0]) && 0 == $detail['Product']['Attachment'][0]['type']): ?>
                          <?php 
                            $detail['Product']['Attachment'][0]['path'] = unserialize($detail['Product']['Attachment'][0]['path']);
                            echo $this->Html->image(
                              '/img/attachments/'.$detail['Product']['Attachment'][0]['path'][0].'/small_'.$detail['Product']['Attachment'][0]['path'][1],
                              array('alt' => __('Product Image'), 'class' => 'product-image')
                            );  
                          ?>
                        <?php else: ?>
                          <?php echo __('No Image'); ?>
                        <?php endif; ?>
                      </td>
                      <td><?php echo h($detail['Product']['nameTranslation'][0]['content']); ?></td>
                      <td><?php echo h($detail['Detail']['quantity']); ?></td>
                      <td><span class="price"><?php echo h($detail['Detail']['single_price']); ?>$</span></td>
                      <td><span class="price"><?php echo h($detail['Detail']['total_price']); ?>$</span></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <aside class="col-right sidebar col-sm-3">
        <div class="block block-account">
          <div class="block-title"><?php echo __('My Account') ?></div>
          <div class="block-content">
            <ul>
              <li><a href="#"><?php echo __('Account Dashboard') ?></a></li>
              <li><a href="#"><?php echo __('My Orders') ?></a></li>
              <li><a href="#"><?php echo __('Address Book') ?></a></li>
              <li class="last"><a href="#"><?php echo __('Newsletter Subscriptions') ?></a></li>
            </ul>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>