<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo $page['Page']['name'] ?></strong></li>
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
            <h2><?php echo $page['Page']['name'] ?></h2>
          </div> 
          <div class="blog-wrapper" id="main">
          <div class="site-content" id="primary">
            <div role="main" id="content">
              <article class="blog_entry clearfix" >
                <!--blog_entry-header clearfix-->
                <div class="entry-content">
                  <div class="featured-thumb"><a href="javascript:void(0)">
                  <?php
                  if(!empty($page['Page']['image'][0])){
                    echo $this->Html->image('/img/pages/'.$page['Page']['image'][0].'/'.$page['Page']['image'][1],array('alt' => $page['Page']['name']));
                  }
                  ?>
                  </a></div>
                  <div class="entry-content">
                    <?php echo $page['Page']['description'] ?> 
                  </div>
                </div>                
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