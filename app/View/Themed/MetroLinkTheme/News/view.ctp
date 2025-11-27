<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class=""><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><?php echo __('News') ?></a><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo $news['News']['name'];?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>

<section class="main-container">
  <div class=" container">
    <div class="row">
      <div class="col-main col-sm-9 col-sm-push-3">
        <article class="col-main">
          <div class="page-title">
            <h2><?php echo $news['News']['name'];?></h2>
          </div> 
          <div class="blog-wrapper" id="main">
          <div class="site-content" id="primary">
            <div role="main" id="content">
              <article class="blog_entry clearfix" >
                <!--blog_entry-header clearfix-->
                <div class="entry-content">
                  <div class="featured-thumb"><a href="#">
                  <?php if (!empty($news['News']['image'])) { 
                        echo $this->Html->image('/img/news/'.$news['News']['image'][0].'/'.$news['News']['image'][1],array('alt' => $news['News']['name']));
                    }
                    ?>
                  </a></div>
                  <div class="entry-content">
                    <?php echo $news['News']['description'];?>
                  </div>
                </div>
                <footer class="entry-meta"><time datetime="<?php echo $news['News']['updated'];?>" class="entry-date"><?php echo $news['News']['updated'];?></time>
                  . </footer>
              </article>
            </div>
          </div>
        </div>  
        </article>
      </div>
      <!--	///*///======    End Col Main  ========= //*/// -->
      <?php echo $this->element('sidebar'); ?>
      <!--	///*///======    End Main Container  ========= //*/// --> 
    </div>
  </div>
</section>
    