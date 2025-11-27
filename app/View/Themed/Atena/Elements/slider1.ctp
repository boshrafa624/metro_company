<div id="full-slider-wrapper">
<div id="layerslider" style="width:100%;height:650px;">
<?php $i=0; foreach($photoSlider as $attachment):  ?>
    <div class="ls-slide" data-ls="slidedelay: 5000; transition2d:5;">
        <img src="<?php echo $this->Html->url('/img/albums/'.$attachment['Album']['path'][0].'/'.$attachment['Album']['path'][1]); ?>" class="ls-bg" alt="<?php echo $attachment['Album']['name']; ?>">
    	<h3 class="ls-l slide_typo" style="top: 82%; left: 50%;" data-ls="offsetxin:0;durationin:2000;delayin:1000;easingin:easeOutElastic;rotatexin:90;transformoriginin:50% bottom 0;offsetxout:0;rotatexout:90;transformoriginout:50% bottom 0;" ><?php echo $attachment['Album']['name']; ?></h3>
        <p class="ls-l slide_typo_2" style="top:90%; left:50%;" data-ls="durationin:2000;delayin:1000;easingin:easeOutElastic;" ><?php echo $attachment['Album']['discription']; ?></p>
        <?php if(!empty($attachment['Album']['url'])){ ?>
        <p class="ls-l" style="top:62%; left:50%;" data-ls="durationin:2000;delayin:1300;easingin:easeOutElastic;" ><a href="<?php echo $attachment['Album']['url']; ?>" class="button_intro outline"><?php echo __('Read more'); ?></a></p>
        <?php } ?>
   </div>
 <?php endforeach; ?>  
</div>
</div><!-- End layerslider -->