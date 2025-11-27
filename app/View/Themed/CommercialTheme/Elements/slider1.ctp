<!-- Fullwidth Slider -->
<div class="home-section fullwidth-slider bg-dark" id="home">
    <?php $i=0; foreach($photoSlider as $attachment):  ?>
    <!-- Slide Item -->
    <section class="home-section bg-scroll bg-dark-alfa-30" data-background="<?php echo $this->Html->url('/img/albums/'.$attachment['Album']['path'][0].'/'.$attachment['Album']['path'][1]); ?>">
        <div class="js-height-full container">
            <!-- Hero Content -->
            <div class="home-content">
                <div class="home-text">
                    <h2 class="hs-line-8 no-transp font-alt mb-50 mb-xs-30">
                        <?php echo $attachment['Album']['name']; ?>
                    </h2>                       
                    <h1 class="hs-line-14 font-alt mb-50 mb-xs-30">
                        <?php echo $attachment['Album']['discription']; ?>
                    </h1>
                    <div>
                    <?php if(!empty($attachment['Album']['url'])){ ?>
                        <a href="<?php echo $attachment['Album']['url'] ?>" class="btn btn-mod btn-border-w btn-medium btn-round"><?php echo __('Read more'); ?></a>
                    <?php } ?>
                    </div>
                </div>
            </div>
            <!-- End Hero Content -->
        </div>
    </section>
    <!-- End Slide Item -->
    <?php endforeach; ?>
</div>