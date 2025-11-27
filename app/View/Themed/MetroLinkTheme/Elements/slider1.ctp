<div class="slider-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-sm-3 col-xs-12">
        <?php echo $this->element('megaMenu'); ?>        
      </div>  
      <div class="col-lg-9 col-sm-9 col-xs-12">
        <div class="the-slideshow slideshow-wrapper">
          <ul style="overflow: hidden;" class="slideshow">
          <?php $i=0; foreach($photoSlider as $attachment):  ?>
            <li class="slide">
              <p><a href="<?php if(!empty($attachment['Album']['url'])){echo $attachment['Album']['url'];}else {echo '#';} ?>"> <img src="<?php echo $this->Html->url('/img/albums/'.$attachment['Album']['path'][0].'/'.$attachment['Album']['path'][1]); ?>" alt="<?php echo $attachment['Album']['name']; ?>"></a></p>
              <div class="caption light1 top-right">
                <div class="caption-inner">
                  <p class="heading"><?php echo $attachment['Album']['name']; ?></p>                  
                  <p class="heading1"><?php echo $attachment['Album']['discription']; ?></p>
                  <?php if(!empty($attachment['Album']['url'])){ ?>
                        <p class="intro-btn"><a href="<?php echo $attachment['Album']['url'] ?>" title="<?php echo __('Read more'); ?>"><?php echo __('Read more'); ?></a> </p>
                  <?php } ?>
                </div>
              </div>
            </li>
          <?php endforeach; ?>
          </ul>
          <a href="#" id="home-slides-prev" class="backward browse-button">previous</a> <a href="#" id="home-slides-next" class="forward browse-button">next</a>
          <div id="home-slides-pager" class="tab-pager tab-pager-img tab-pager-ring-lgray"></div>
        </div>
      </div>
    </div>
  </div>
</div>