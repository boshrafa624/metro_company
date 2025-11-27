<?php 
echo $this->Html->css(array(
        $currentTheme.'/flexslider',           
        ),array('inline' => false));
        
echo $this->Html->script(array(
        $currentTheme.'/jquery.flexslider',
        $currentTheme.'/cloud-zoom',
        ),array('block' => 'scriptBottom'));
?>

<!-- Breadcrumbs -->
<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <?php if(isset($path)){
            foreach($path as $cat){ ?>
                <li class=""><?php 
                    echo $this->Html->link($cat['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$cat['Category']['id'],'lang' => $currentLanguage));
                    ?><span>&mdash;&rsaquo;</span></li>
        <?php    }
          }?>         
          <li class=""><?php 
                    echo $this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage));
                    ?><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>
<!-- Breadcrumbs End -->

<section class="main-container">
  <div class="container">
    <div class="row">
      <div class="main-container-inner wow bounceInRight animated">
        <article class="col-main">          
          <div class="product-view" itemid="#product_base" itemtype="#" itemscope="" >
            <div class="product-essential">
              <div class="product-img-box col-lg-6 col-sm-6 col-xs-12">                 
                  <div class="product-image">
                    <div class="large-image">
                    <?php foreach($photo_attachments as $attachment): 
                    if($attachment['Attachment']['is_main']){
                     ?>
                     <a href="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" class="cloud-zoom" id="zoom1" rel="useWrapper: false, adjustY:0, adjustX:20">
                      <img src="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>"> </a> 
                    <?php break; }  endforeach; ?>
                    </div>
                    <div class="flexslider flexslider-thumb">
                      <ul class="previews-list slides">
                      <?php if(sizeof($photo_attachments) > 0){ 
                        $i = 0;
                      foreach($photo_attachments as $attachment):                             
                        ?>
                        <li><a href='<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>' class='cloud-zoom-gallery' rel="useZoom: 'zoom1', smallImage: '<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>' "><img src="<?php echo $this->Html->url('/img/attachments/'.$attachment['Attachment']['path'][0].'/'.$attachment['Attachment']['path'][1]); ?>" alt = "Thumbnail <?= $i++?>"/></a></li>
                        <?php
                    endforeach;
                     } ?>
                      </ul>
                    </div>
                  </div>
                  
                  <!-- end: more-images -->
                  
                  <div class="clear"></div>
                </div>
              <div class="product-shop col-lg-6 col-sm-6 col-xs-12">
                <div class="product-name">
                  <h1><?php echo $product['Product']['name'];?></h1>                  
                  <p class="availability in-stock"><?php if($product['Product']['visibility']){ echo '<span>'.__('مباع').'</span>'; } ?></p>
                </div> 
                <div class="ratings">
                  <p class="rating-links"><?php echo __('Category').' : '.$this->Html->link($category['Category']['name'],array('controller' => 'Categories','action' => 'index',$currentLanguage,$category['Category']['id'],'lang' => $currentLanguage)); ?></p>
                </div>             
                <div class="price-block">
                  <div class="price-box">                    
                    <p class="special-price"> <span class="price-label"><?= __('price') ?> : </span> <span id="product-price-48" class="price"><?php 
                                if($this->Session->check('person_session')) {
                                    echo ' '.$product['Product']['s_price'];
                                } else {
                                    echo ' '.$product['Product']['g_price'];
                                } ?> $ </span> </p>
                  </div>
                </div>
                <div class="short-description">                  
                  <?php echo $product['Product']['description'];?>
                </div>
                <div class="add-to-box">
                <?php if($this->Session->check('person_session') && !$product['Product']['visibility'] && Configure::read('GlobalSettings.core_is_cart_active')) { ?>
              <div class="add-to-cart">
                <div class="pull-left">
                  <a type="button" title="<?php echo __('Add To Cart') ?>" class="button btn-cart" href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'addcart',$product['Product']['id'],'lang' => $currentLanguage)) ?>"><span><i class="icon-basket"></i> <?php echo __('Add To Cart') ?></span></a>
                </div>
              </div>
              <?php } ?>
              
            </div>
              </div>
            </div>
          </div>                   
        </article>
      </div>
    </div>
  </div>
</section>