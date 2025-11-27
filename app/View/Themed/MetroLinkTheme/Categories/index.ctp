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
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>

<section class="main-container">
  <div class=" container">
    <div class="row">
      <div class="col-main col-sm-9 col-sm-push-3">
          <div class="page-title">
            <h2><?php echo empty($current_category['Category']['name'])? __('all categories') : $current_category['Category']['name']; ?></h2>
          </div>
        <?php if (!empty($sub_categories)): ?>
        <div class="row sub-categories">
            <?php foreach ($sub_categories as $sub): ?>
                <div class="col-xs-6 col-sm-4 col-md-4">
                    <div class="panel panel-default category-panel text-center">
                        <a href="<?php echo $this->Html->url([
                            'controller' => 'categories',
                            'action' => 'index',
                            $currentLanguage,
                            $sub['Category']['id'],
                            'lang' => $currentLanguage
                        ]); ?>" class="category-link">
                        
                            <div class="panel-body">
                                <?php if (!empty($sub['Category']['image'])): ?>
                                    <?php echo $this->Html->image(
                                        '/img/categories/' . $sub['Category']['image'][0] . '/' . $sub['Category']['image'][1],
                                        [
                                            'alt' => $sub['Category']['name'],
                                            'class' => 'img-responsive center-block',
                                            'style' => 'max-width:150px; max-height:150px; margin-bottom:10px;'
                                        ]
                                    ); ?>
                                <?php else: ?>
                                    <div style="width:150px; height:150px; margin:0 auto 10px; background:#f0f0f0; border-radius:50%;"></div>
                                <?php endif; ?>
        
                                <h5 class="category-title"><?php echo $sub['Category']['name']; ?></h5>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <article class="col-main">   
        <?php if(!empty($products)): ?>       
          <div class="toolbar">
            <div class="pager">
                <div class="pages">
                    <label></label>
                    <ol>
                        <?php
                        // زر السابق (Previous)
                        echo $this->Paginator->prev(
                            '<span class="button prev i-prev" title="'.__('Prev').'"></span>',
                            array(
                                'tag' => 'li',
                                'escape' => false,
                                'class' => 'prev'
                            ),
                            null,
                            array(
                                'tag' => 'li',
                                'class' => 'disabled',
                                'escape' => false,
                                'disabledTag' => 'span',
                                'disabledClass' => 'button prev i-prev'
                            )
                        );
        
                        // أرقام الصفحات
                        echo $this->Paginator->numbers(array(
                            'tag' => 'li',
                            'separator' => '',
                            'currentTag' => 'span',
                            'currentClass' => 'current',
                            'modulus' => 4, // عدد الأرقام الظاهرة حول الصفحة الحالية
                            'first' => 1,
                            'last' => 1,
                            'before' => '',
                            'after' => '',
                            'escape' => false,
                            'class' => 'button',
                            'currentClass' => 'button button-dark'
                        ));
        
                        // زر التالي (Next)
                        echo $this->Paginator->next(
                            '<span class="button next i-next" title="'.__('Next').'"></span>',
                            array(
                                'tag' => 'li',
                                'escape' => false,
                                'class' => 'next'
                            ),
                            null,
                            array(
                                'tag' => 'li',
                                'class' => 'disabled',
                                'escape' => false,
                                'disabledTag' => 'span',
                                'disabledClass' => 'button next i-next'
                            )
                        );
                        ?>
                    </ol>
                </div>
            </div>
        </div> 
        <?php endif; ?> 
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
                          <div class="price-box"> <span class="regular-price"><?= __('price') ?> :  <span class="price"><?php 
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