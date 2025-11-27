<?php
    echo $this->Html->css(array(
        $currentTheme.'/bootstrap.min_'.__('diriction'),
        $currentTheme.'/style_'.__('diriction'),
        $currentTheme.'/responsive_'.__('diriction'),
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery.min',
        $currentTheme.'/bootstrap.min',
        $currentTheme.'/bootstrap-datepicker.min',
        $currentTheme.'/css3-animate-it',
        $currentTheme.'/bootstrap-dropdownhover.min',
        $currentTheme.'/owl.carousel.min',
        $currentTheme.'/gallery',
        $currentTheme.'/player.min',
        $currentTheme.'/comming-soon',
        $currentTheme.'/script',
        ),array('block' => 'scriptBottom'));
?>
<section class="inner-bg over-layer-black" style="background-image: url('<?php echo $this->Html->url('/img/MhfTheme/bg/4.jpg')?>')">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="mini-title inner-style-2">
                    <h3></h3>
                    <p><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a> <span class="fa fa-angle-right"></span> <a href="#"><?php echo $current_part['Part']['name'];?></a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (isset($images) && sizeof($images) > 0): ?>
<section class="gallery-area">
    <div class="container">
        <div class="section-content">
            <div class="row clearfix">
                <div class="gallery-filter-item text-center">
                    <h2><?php echo $current_part['Part']['name'] ?></h2>
                </div>
                <div class="gallery col-3 gutter">
                <?php foreach($images as $image):  ?>
                    <div class="gallery-item gp-two">
                        <div class="thumb">
                            <img src="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/larg_'.$image['Image']['path'][1]); ?>" alt="<?php echo $image['Image']['name'] ?>">
                            <div class="gallery-hover">
                                <div class="gallery-info">
                                <?php if(empty($image['Image']['vedio_url'])) { ?>
                                    <div class="gallery-btn">
                                        <a href="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/'.$image['Image']['path'][1]); ?>" data-fancybox-group="gallery" class="lightbox-image" title="lightbox view"> <i class="pe-7s-graph2"></i>  </a>
                                    </div>
                                    <h4><a href="<?php echo $this->Html->url('/img/images/'.$image['Image']['path'][0].'/'.$image['Image']['path'][1]); ?>" data-fancybox-group="gallery" class="lightbox-image" title="lightbox view"><?php echo $image['Image']['name'] ?></a></h4>
                                <?php } else {?> 
                                    <div class="gallery-btn">
                                        <a href="<?php echo $image['Image']['vedio_url']; ?>" data-fancybox-group="gallery" class="lightbox-image" title="lightbox view"><i class="icon icon-Play"></i></a>
                                    </div>
                                    <h4><a href="<?php echo $image['Image']['vedio_url']; ?>" data-fancybox-group="gallery" class="lightbox-image" title="lightbox view"><?php echo $image['Image']['name'] ?></a></h4>
                                <?php } ?>
                                    <p><?php echo $image['Image']['name'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
                <div class="text-center">
                    <ul class="pagination">
                        <?php
                    		echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('style' => 'display:none'));
                    		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));
                    		echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('style' => 'display:none'));
                    	?>
                    </ul><!-- end pagination-->
                </div> 
            </div>
        </div>
    </div>
</section>
<?php endif; ?>