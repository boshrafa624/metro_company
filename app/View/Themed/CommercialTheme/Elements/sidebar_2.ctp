<!-- Widgets Section -->
<section class="page-section">
    <div class="container relative">
        <div class="row multi-columns-row">
            <?php 
$cart = array();
if($this->Session->check('person_cart')){
    $cart = $this->Session->read('person_cart');
    $removeLink = 'removecart';
    $ses = 'person_cart';
}    
if(!empty($cart)){  
?>
<!-- Widget -->
<div class="col-sm-6 col-md-3 col-lg-3">
<div class="widget">
    <h5 class="widget-title font-alt"><?php echo __('Cart'); ?></h5>
    <div class="widget-body">
        <ul class="clearlist widget-posts">
            <?php foreach($cart as $product): ?>
            <!-- Preview item -->
            <li class="clearfix">
                <?php 
                    if (!empty($product['image'])) {
                        $path = $product['image']['Attachment']['path'];
                        echo $this->Html->image('/img/attachments/'.$path[0].'/small_'.$path[1],array('class' => 'widget-posts-img','alt' => $product['Product']['name']));
                    }
                ?>
                <div class="widget-posts-descr">
                    <a href="#" title=""><?php echo $product['Product']['name']; ?></a>
                    <div>
                        <?php echo __('Count').': '.$product['Product']['count'].__(' price').':'.$product['Product']['s_price'].'$'; ?>
                    </div>
                    <div>
                        <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => $removeLink,$product['Product']['id'])); ?>"><i class="fa fa-times"></i> <?php echo __('delete') ?></a>
                    </div>
                </div>
            </li>
            <!-- End Preview item -->
            <?php endforeach; ?>
        </ul>
        <div class="clearfix mt-20">
            <div class="right mt-20">
                <?php echo __('Total Price') ?>: <strong><?php echo $this->Session->read('person_total_price').' $'; ?></strong>
            </div>
        </div>
        
        <div class="clearfix mt-20"> 
            <div class="right">
                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'totalcart')); ?>" class="btn btn-mod btn-border btn-small btn-round">متابعة التسجيل</a>    
            </div>
        </div>
    </div> 
</div></div>
<!-- End Widget -->
<?php } ?>
            <?php 
                $isNewParent = true;
                foreach($allParentsAtenaCategories as $key => $value):
                    if($value[0] == '_' && $value[1] == '_'){
                        continue;
                    }
                    if($value[0] != '_'){ 
                        if(!$isNewParent){
                            echo '</ul></div></div></div>'; $closMenu = true; $beginMenu = false;
                        }
                    ?>
                    <div class="col-sm-6 col-md-3 col-lg-3"><div class="widget">
                    <h5 class="widget-title font-alt">
                    <?php
                    foreach($allParentsCategories as $category):
                        if($category['Category']['id'] == $key){
                            if(!empty($category['Category']['icone'])){
                                echo $this->Html->image('/img/categories/'.$category['Category']['icone'][0].'/'.$category['Category']['icone'][1],array('width' => 25,'height' => 25)).' ';
                            }
                            break;
                        }
                    endforeach;
                    ?>
                    <a href="<?php echo $this->Html->url(array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)); ?>" class="mn-has-sub"><?php echo $value ?></a></h5>
                    <div class="widget-body">
                        <ul class="clearlist widget-menu">    
                    <?php
                    $beginMenu = true;$closMenu = false;  $isNewParent = false;
                    }
                    if($value[0] == '_'){
                        echo '<li class="niceshowcat">';
                        foreach($allParentsCategories as $category):
                            if($category['Category']['id'] == $key){
                                if(!empty($category['Category']['icone'])){
                                    echo $this->Html->image('/img/categories/'.$category['Category']['icone'][0].'/'.$category['Category']['icone'][1],array('width' => 25,'height' => 25)).' ';
                                }
                                break;
                            }
                        endforeach;
                        $value = trim($value,'_');
                        echo $this->Html->link($value,array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';
                    }
                     
                ?>
                <?php endforeach;
                    if($beginMenu && !$closMenu){
                        echo '</ul></div></div></div>';
                    }
                ?>           
        </div>
    </div>
</section>
<!-- End Widgets Section -->