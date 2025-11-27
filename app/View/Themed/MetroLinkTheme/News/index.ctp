<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>          
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>

<section class="blog_fix latest-news">
  <div class="container">
    <div class="row">
      <div class="new_title center">
        <h2><span><?= __('Last News') ?></span></h2>
      </div>
      <?php foreach($news as $n): ?>
      <div class="col-xs-12 col-sm-3">
        <div class="blog_inner">
          <div class="blog-img">
            <?php 
                if (!empty($n['News']['image'])) {
                    echo $this->Html->image('/img/news/'.$n['News']['image'][0].'/larg_'.$n['News']['image'][1],array('alt' => $n['News']['name']));
                }
            ?>
            <div class="mask"> <a class="info" href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>"><?php echo __('Read more'); ?></a> </div>
          </div>
          <h2><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'view',$n['News']['id'],'lang' => $currentLanguage)) ?>"><?php echo $n['News']['name']; ?></a> </h2>
          <div class="post-date"><i class="icon-calendar"></i><?php echo $n['News']['created']; ?></div>
          <p><?php 
                $n['News']['description'] = Sanitize::stripAll($n['News']['description']);
                $n['News']['description'] = Sanitize::stripTags($n['News']['description'],'p','span','br','table','tr','td');
                echo CakeText::truncate($n['News']['description'],500,array('ellipsis' => '...','exact' => false));
            ?></p>
        </div>
      </div>
      <?php endforeach; ?>  
    </div>
    <div class="row">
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
    </div>
  </div>
</section>