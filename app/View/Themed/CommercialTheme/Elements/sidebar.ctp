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
</div>
<!-- End Widget -->
<?php } ?>
<!-- Search Widget -->
<div class="widget">
<?php echo $this->Form->create('Product',array('url'=>array('controller' => 'Products','action' => 'search','all','admin' => false,'lang' => $currentLanguage),'class' => 'form-inline form','role' => 'form')); ?>
        <div class="search-wrap">
            <button class="search-button animate" type="submit" title="<?php echo __('Search') ?>">
                <i class="fa fa-search"></i>
            </button>
            <input type="text" name="data[Product][search_name]" class="form-control search-field" placeholder="<?php echo __('Search') ?>...">
        </div>
    </form>
</div>
<!-- End Search Widget -->
<!-- Widget -->
<div class="widget">
    <h5 class="widget-title font-alt"><?php echo __('All Sections') ?></h5>
    <div class="widget-body">
        <ul class="clearlist widget-menu">
        <?php foreach($allParentsAtenaCategories as $key => $value):
                    if($value[0] == '_' && $value[1] == '_'){
                        continue;
                    } 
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
            endforeach;
        ?>
        </ul>
    </div>
</div>
<!-- End Widget -->