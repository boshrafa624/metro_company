<?php
    echo $this->Html->css(array(
        $currentTheme.'/bootstrap_'.__('diriction'),
        $currentTheme.'/style_'.__('diriction'),
       // $currentTheme.'/motive_'.__('diriction'),
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/modernizr.custom',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery.min',
        $currentTheme.'/dependencies',
        $currentTheme.'/bootstrap.min',
        $currentTheme.'/form/js/contact-form',
        $currentTheme.'/plugins/slick/slick.min',
        $currentTheme.'/plugins/slick/init',
        $currentTheme.'/ct-mediaSection/jquery.stellar.min',
        $currentTheme.'/ct-mediaSection/init',     
        $currentTheme.'/portfolio/jquery.isotope.min',
        $currentTheme.'/portfolio/imagesloaded',
        $currentTheme.'/portfolio/init',
        $currentTheme.'/main',
        ),array('block' => 'scriptBottom'));
        //App::uses('String', 'Utility'); 
        //App::uses('Sanitize', 'Utility');
        //print_r($listCategories);
        //print_r($products);
?>
<div class="container">
    <div class="ct-breadcrumbs-container">
        <div class="ct-breadcrumbs ct-js-breadcrumbs" data-bg-image="<?php echo $this->Html->url('/img/FarmFresh/content/breadcrumbs3.png') ?>" data-bg-scratchImage="<?php echo $this->Html->url('/img/FarmFresh/scratch.png') ?>" data-height="260">
            <div class="ct-breadcrumbs-title">
                <?php echo $title_for_layout ?>
            </div>
        </div>

        <ol class="breadcrumb  ">
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li class="active"><?php echo $title_for_layout ?></li>
        </ol>
    </div>
</div>


<div class="container">
    <div class="ct-gallery-filters">
        <div class="ct-gallery-filters-decoration"></div>
        <ul class="ct-gallery-filters-list list-unstyled list-inline">
            <li>
                <a href="#" class="btn btn-motive btn-sm ct-btn-rounded ct-btn-transparent ct-hover--outlineOut" data-filter="*"><span><?php echo __('Show All'); ?></span></a>
            </li>
            <?php $ids_cats=array(); foreach($products as $attachment): 
            if(in_array($attachment['Product']['category_id'],$ids_cats)) {
                continue;
            } else {
                $ids_cats[] = $attachment['Product']['category_id'];
            }
            ?>
            <li>
                <a href="#" class="btn btn-motive btn-sm ct-btn-rounded ct-btn-transparent ct-hover--outlineOut" data-filter=".<?php echo 'class_'.$attachment['Product']['category_id'];?>">
                <span><?php echo $listCategories[$attachment['Product']['category_id']]; ?></span></a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>


<section>
<div class="container">
<div class="ct-gallery ct-portfolio-container ct-portfolio-masonry ct-portfolio-masonry--col3">
    <?php foreach($products as $product):  ?>
    <article class="ct-gallery-item ct-portfolio-item <?php echo 'class_'.$product['Product']['category_id'];?>">
        <div class="ct-portfolio-item-outer">
            <div class="ct-portfolio-item-media">
                <figure>
                    <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>"><?php
                        if (!empty($product['Attachment'][0]['path'])) {
                            $product['Attachment'][0]['path'] = unserialize($product['Attachment'][0]['path']); 
                            echo $this->Html->image('/img/attachments/'.$product['Attachment'][0]['path'][0].'/larg_'.$product['Attachment'][0]['path'][1],array('style' => 'max-width:300px;max-height:198px;text-align:center'));
                        }
                    ?></a>
                </figure>
            </div>

            <div class="ct-portfolio-item-wrapper">
                <div class="ct-portfolio-item-inner">
                    <section>
                        <div class="ct-portfolio-item-title">
                            <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>">
                                <h6><span><?php echo $product['Product']['name'] ?></span></h6>
                            </a>
                        </div>

                        <div class="text-center">
                            <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$product['Product']['id'],'lang' => $currentLanguage)) ?>" class="btn ct-btn-image btn-warning"><span><i class="fa fa-book"></i><?php echo __('Read more') ?></span></a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</div>
</div>
</section>

<div class="container ct-u-marginTop10 ct-u-marginBottom10">
    <div class="ct-divider ct-divider--big"></div>
</div>

<div class="ct-pagination text-center ct-u-marginBottom80">
    <ul class="list-unstyled list-inline">
        <?php
    		//echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('class' => 'prev-pag','style' => 'display:none'));
    		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));
    	//	echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('class' => 'next-pag','style' => 'display:none'));
    	?>
    </ul>
</div>