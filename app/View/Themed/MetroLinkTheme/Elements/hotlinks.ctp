<div class="our-features-box">
  <div class="container">
    <div class="row">
      <div class="col-md-4 col-xs-12 col-sm-4">
        <div class="feature-box">
        <a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>">
          <div class="icon-reponsive">&nbsp;</div>
          <div class="content"><?php echo __('News'); ?> </div>
        </a>
        </div>
      </div>
      <div class="col-md-4 col-xs-12 col-sm-4">
        <div class="feature-box">
        <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>">
          <div class="icon-admin">&nbsp;</div>
          <div class="content"><?= __('Contact Us') ?> </div>
          </a>
        </div>
      </div>
      <div class="col-md-4 col-xs-12 col-sm-4">
        <div class="feature-box">
        <a href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            'lang' => $currentLanguage
        )); ?>">
          <div class="icon-support">&nbsp;</div>
          <div class="content"><?php echo __('Our Products'); ?></div>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>