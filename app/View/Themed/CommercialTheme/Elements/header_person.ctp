<!-- Navigation panel -->
<nav class="main-nav dark transparent stick-fixed">
    <div class="full-wrapper relative clearfix">
        <!-- Logo ( * your text or image into link tag *) -->
        <div class="nav-logo-wrap local-scroll">
            <a href="#top" class="logo">
                <img src="<?php echo $this->Html->url('/img/'.$currentTheme.'/logo-white.png'); ?>" alt="" />
            </a>
        </div>
        <div class="mobile-nav">
            <i class="fa fa-bars"></i>
        </div>
        <!-- Main Menu -->
        <div class="inner-nav desktop-nav">
            <ul class="clearlist"> 
                <li>
                    <a class="mn-has-sub " href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?><i class="fa fa-angle-down"></i></a>
                    <ul class="mn-sub">
                        <li><a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'allproducts','lang' => $currentLanguage)) ?>"><?php echo __('All Products'); ?></a></li>
                    </ul>
                </li>
                <!-- Item With Sub -->
                <li>
                    <a href="#" class="mn-has-sub "><?php echo __('Who Us'); ?><i class="fa fa-angle-down"></i></a>
                    <!-- Sub -->
                    <ul class="mn-sub">
                    <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                        <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                    <!-- End Sub -->                  
                </li>
                <!-- End Item With Sub -->
                <?php 
                $isNewParent = true;
                foreach($allParentsAtenaCategories as $key => $value):
                    if($value[0] == '_' && $value[1] == '_'){
                        continue;
                    }
                    if($value[0] != '_'){ 
                        if(!$isNewParent){
                            echo '</ul></li>'; $closMenu = true; $beginMenu = false;
                        }
                    ?>
                    <li>
                    <a href="<?php echo $this->Html->url(array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)); ?>" class="mn-has-sub"><?php echo $value ?><i class="fa fa-angle-down"></i></a>
                    <ul class="mn-sub to-<?php echo __('text_align') ?>">    
                    <?php echo '<li>'.$this->Html->link(__('All Section in ').$value,array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';?>
                    <?php
                    $beginMenu = true;$closMenu = false;  $isNewParent = false;
                    }
                    if($value[0] == '_'){
                        $value = trim($value,'_');
                        echo '<li>'.$this->Html->link($value,array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';
                    }
                     
                ?>
                <?php endforeach;
                    if($beginMenu && !$closMenu){
                        echo '</ul></li>';
                    }
                ?>                
                <?php 
                $cart = array();
                if($this->Session->check('person_cart')){
                    $cart = $this->Session->read('person_cart');
                    $removeLink = 'removecart';
                    $ses = 'person_cart';
                }    
                if(!empty($cart)){  
                ?>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'totalcart','lang' => $currentLanguage)) ?>"><i class="fa fa-shopping-cart"></i> <?php //echo __('Cart') ?> : <?php echo sizeof($cart) ?></a></li>
                <?php } ?>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'orderlist','lang' => $currentLanguage)) ?>"><?php echo __d('admin','List Orders'); ?></a></li>
                <li><a href="<?php echo $this->Html->url(array('controller' => 'Users','action' => 'logoutcustomer')) ?>"><?php echo __('logout'); ?></a></li>
                <!-- Search -->
                <li>
                    <a href="#" class="mn-has-sub"><i class="fa fa-search"></i> <?php //echo __('Search') ?></a>
                    
                    <ul class="mn-sub">
                        
                        <li>
                            <div class="mn-wrap">
                            <?php echo $this->Form->create('Product',array('url'=>array('controller' => 'Products','action' => 'search','all','admin' => false,'lang' => $currentLanguage),'class' => 'form')); ?>
                                    <div class="search-wrap">
                                        <button class="search-button animate" type="submit" title="<?php echo __('Search') ?>">
                                            <i class="fa fa-search"></i>
                                        </button>
                                        <input type="text" name="data[Product][search_name]" class="form-control search-field" placeholder="<?php echo __('Search') ?>...">
                                    </div>
                                </form>
                            </div>
                        </li>
                        
                    </ul>
                    
                </li>
                <!-- End Search -->
                <li>
                <a href="#" class="mn-has-sub "><?php echo __('E/ع'); ?><i class="fa fa-angle-down"></i></a>
                <ul class="mn-sub">    
                <?php 
                    foreach($allLanguages as $lang):
                        echo '<li>'.$this->Html->link($lang['Language']['native'],"/".$lang['Language']['code']).'</li>';
                    endforeach;
                ?>
                </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- End Navigation panel -->