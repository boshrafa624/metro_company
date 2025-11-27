<?php
    echo $this->Html->css(array(
        $currentTheme.'/bootstrap.min_'.__('diriction'),
        $currentTheme.'/jquery.bxslider',
        $currentTheme.'/font-awesome',
        $currentTheme.'/animate',
        //$currentTheme.'/settings_'.__('diriction'),
        $currentTheme.'/style_'.__('diriction'),
        ),array('inline' => false,'media' => 'screen'));
    echo $this->Html->script(array(
        $currentTheme.'/jquery.min_'.__('diriction'),
        $currentTheme.'/jquery.migrate',
        //$currentTheme.'/jquery.bxslider.min_'.__('diriction'),
        $currentTheme.'/bootstrap.min_'.__('diriction'),
        $currentTheme.'/jquery.imagesloaded.min',
        //$currentTheme.'/jquery.isotope.min',
        $currentTheme.'/retina-1.1.0.min',
        $currentTheme.'/plugins-scroll',
        //$currentTheme.'/jquery.themepunch.tools.min',
        //$currentTheme.'/jquery.themepunch.revolution.min',
        $currentTheme.'/script',
        ),array('block' => 'scriptBottom'));
        //App::uses('String', 'Utility'); 
        App::uses('Sanitize', 'Utility'); 
        
?>
<!-- page-banner-section 
	================================================== -->
<section class="page-banner-section">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h2><?php echo $title_for_layout ?></h2>
			</div>
			<div class="col-md-6">
				<ul class="page-depth">
					<li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
					<li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><?php echo __('Support') ?></a></li>
				</ul>
			</div>
		</div>
	</div>
</section>
<!-- End page-banner section -->

<!-- blog section 
	================================================== -->
<section class="blog-section">
	<div class="container">
		<div class="row">
			<div class="col-md-8">
				<div class="blog-box">
                <?php foreach($pages as $n): ?>
					<div class="blog-post">
                    <?php 
                        if (!empty($n['Page']['image'])) {
                            echo $this->Html->image('/img/pages/'.$n['Page']['image'][0].'/larg_'.$n['Page']['image'][1],array('alt' => $n['Page']['name']));
                        }
                    ?>
						<div class="post-content-text">
							<h2><a href="<?php echo $this->Html->url(array('controller' => 'Page','action' => 'view',$n['Page']['id'],'lang' => $currentLanguage)) ?>"><?php echo $n['Page']['name']; ?></a></h2>
							<p><?php 
                                $n['Page']['description'] = Sanitize::stripAll($n['Page']['description']);
                                $n['Page']['description'] = Sanitize::stripTags($n['Page']['description']);
                                echo CakeText::truncate($n['Page']['description'],500,array('ellipsis' => '...','exact' => false));
                            ?></p>
							<a href="<?php echo $this->Html->url(array('controller' => 'Page','action' => 'view',$n['Page']['id'],'lang' => $currentLanguage)) ?>"><?php echo __('Read more') ?>...</a>
						</div>
					</div>
                <?php endforeach; ?>
					<ul class="pagination-list">
                        <?php
                    		echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('class' => 'prev-pag','style' => 'display:none'));
                    		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active'));
                    		echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('class' => 'next-pag','style' => 'display:none'));
                    	?> 
					</ul>

				</div>
				
			</div>
			<div class="col-md-4">
				<div class="sidebar">

					<div class="category-widget widget">
						<h2><?php echo __('Main Categories'); ?></h2>
						<ul class="category-list">
                        <?php foreach($allParentsCategories as $cat): ?>
							<li><a href="<?php echo $this->Html->url(array('controller' => 'categories','action' => 'index',$cat['Category']['id'],'lang' => $currentLanguage)) ?>"><?php echo $cat['Category']['name'] ?></a></li>
                        <?php endforeach; ?>
						</ul>
					</div>


					<div class="tags-widget widget">
						<h2><?php echo __('Tags') ?></h2>
						<ul class="tags-list">
                            <?php foreach($allPages as $page): ?>
                                <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a></li>
                            <?php endforeach; ?>
                           	<?php foreach($allParentsCategories as $cat): ?>
    							<li><a href="<?php echo $this->Html->url(array('controller' => 'categories','action' => 'index',$cat['Category']['id'],'lang' => $currentLanguage)) ?>"><?php echo $cat['Category']['name'] ?></a></li>
                            <?php endforeach; ?>
						</ul>
					</div>

				</div>
			</div>
		</div>
	</div>
</section>
<!-- End blog section -->