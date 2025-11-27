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
        $currentTheme.'/magnific-popup/jquery.magnific-popup.min',
        $currentTheme.'/main',
        ),array('block' => 'scriptBottom'));
        //App::uses('String', 'Utility'); 
        //App::uses('Sanitize', 'Utility');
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
            <?php $ids_cats=array(); foreach($images as $image): 
            if(in_array($image['Part']['id'],$ids_cats)) {
                continue;
            } else {
                $ids_cats[] = $image['Part']['id'];
            }
            ?>
            <li>
                <a href="#" class="btn btn-motive btn-sm ct-btn-rounded ct-btn-transparent ct-hover--outlineOut" data-filter=".<?php echo 'class_'.$image['Part']['id'];?>"><span><?php echo $listParts[$image['Part']['id']]; ?></span></a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>


<section>
<div class="container">
<div class="ct-gallery ct-portfolio-container ct-portfolio-masonry ct-portfolio-masonry--col3">
<?php foreach($images as $image): ?>
<article class="ct-gallery-item ct-portfolio-item <?php echo 'class_'.$image['Part']['id'];?>">
    <div class="ct-portfolio-item-outer">
        <div class="ct-portfolio-item-media">
            <figure>
                <a class="ct-js-magnificPopupGroup" href="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/'.$image['Image']['path'][1]); ?>" title="image1">
                    <?php echo $this->Html->image('/img/images/'.$image['Image']['path'][0].'/medium_'.$image['Image']['path'][1],array('alt' => $image['Image']['name'])); ?>
                </a>
            </figure>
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