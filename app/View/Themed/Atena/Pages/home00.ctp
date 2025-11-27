<?php
    echo $this->Html->css(array(
        $currentTheme.'/bootstrap_'.__('diriction'),
        $currentTheme.'/style_'.__('diriction'),
        $currentTheme.'/motive_'.__('diriction'),
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/modernizr.custom',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery.min',
        $currentTheme.'/dependencies',
        $currentTheme.'/bootstrap.min',
        $currentTheme.'/plugins/slick/slick.min',
        $currentTheme.'/plugins/slick/init',
        $currentTheme.'/twitter/js/jquery.tweet',
        $currentTheme.'/form/js/contact-form',
        $currentTheme.'/ct-mediaSection/jquery.stellar.min',
        $currentTheme.'/ct-mediaSection/init',
        $currentTheme.'/headroom/init',
        $currentTheme.'/main',
        ),array('block' => 'scriptBottom'));
        App::uses('String', 'Utility'); 
        App::uses('Sanitize', 'Utility');
?>
    <div class="container">
        <section class="ct-u-marginTop50 ct-u-marginBottom30">

            <div class="row">
                <div class="col-lg-8">

                <section class="ct-js-slick is-loading ct-slick ct-slick-arrow--type3 ct-u-marginBottom30" data-autoplay="false" data-arrows="true" data-items="1" data-XSitems="1" data-SMitems="1" data-MDitems="1">
                <?php $i=0; foreach($photoSlider as $attachment):   ?>
                <div class="item">
                    <article class="ct-imageBox ct-u-paddingBoth0">
                        <figure class="ct-imageBox-wrapperOuter">
                            <div class="ct-imageBox-container">
                                <img src="<?php echo $this->Html->url('/img/albums/'.$attachment['Album']['path'][0].'/'.$attachment['Album']['path'][1]); ?>" alt="">
                            </div>
                            <figcaption class="ct-imageBox-wrapperInner ct-imageBox-wrapperInner--type1">
                                <div class="ct-imageBox-titleContainer">
                                    <header class="ct-imageBox-title">
                                        <h4 class="ct-u-marginBottom0"><span><?php echo $attachment['Album']['name']; ?></span></h4>
                                        <h1>
                                            <span style="font-size: 16px;"><?php echo $attachment['Album']['discription']; ?></span>
                                        </h1>
                                        <?php if(!empty($attachment['Album']['url'])){ ?>
                                        <div class="text-right">
                                            <a href="<?php echo $attachment['Album']['url']; ?>" class="btn btn-lg ct-btn-image btn-warning"><span><?php echo __('Read More') ?></span></a>
                                        </div>
                                        <?php } ?>
                                    </header>
                                </div>
                            </figcaption>
                        </figure>
                    </article>
                </div>
                <?php $i++;
                 endforeach; ?>
                </section>
                </div>
                
                <div class="col-lg-4">
                    <div class="row">
                    <?php $i = 0; foreach($lastServices as $attachment): $i++; ?>
                        <div class="col-lg-12 col-md-6 col-sm-6">
                            <article class="ct-imageBox">
                                <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$attachment['Product']['id'],'lang' => $currentLanguage)) ?>" title="image">
                                    <figure class="ct-imageBox-wrapperOuter">
                                        <div class="ct-imageBox-container">
                                            <?php
                                                $attachment['Attachment']['path'] = unserialize($attachment['Attachment'][0]['path']);
                                                echo $this->Html->image('/img/attachments/'.$attachment['Attachment']['path'][0].'/medium_'.$attachment['Attachment']['path'][1],array('alt' => $attachment['Product']['name'],'width' => 360,'height' => 243));
                                            ?>
                                            <div class="ct-decoration ct-decoration--type<?php echo $i; ?>">
                                                <div>
                                                    <div class="ct-decoration-textContainer">
                                                        <div class="ct-decoration-text">
                                                            <h4><span><?php echo $attachment['Product']['name']; ?></span></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </figure>
                                </a>
                            </article>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section class="container">
        <h3 class="ct-headline text-center ct-u-marginBottom50">
            <span class="ct-headline-container ct-u-colorMotive">
                <span class="ct-headline-line ct-headline-line--left"></span>
                    <?php echo __('Our - Latest Projects'); ?>
                <span class="ct-headline-line ct-headline-line--right"></span>
            </span>
        </h3>
    </section>

    <div class="container">
        <section class="ct-js-slick ct-slick ct-slick-arrow--type1" data-animations="true" data-autoplay="false" data-arrows="true" data-items="1" data-XSitems="1" data-SMitems="2" data-MDitems="3">
            <?php foreach($lastProducts as $attachment): ?>
            <div class="item">
                <article class="ct-imageBox">
                    <figure class="ct-imageBox-wrapperOuter">
                        <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$attachment['Product']['id'],'lang' => $currentLanguage)) ?>">
                            <div class="ct-imageBox-container ct-imageBox-container-shadow">
                                <div class="ct-imageBox-hover ct-imageBox-hover--type1"></div>
                                <?php
                                    $attachment['Attachment']['path'] = unserialize($attachment['Attachment'][0]['path']);
                                    echo $this->Html->image('/img/attachments/'.$attachment['Attachment']['path'][0].'/medium_'.$attachment['Attachment']['path'][1],array('alt' => $attachment['Product']['name'],'style' => 'width:356px;height:259px'));
                                ?>
                                <div class="ct-decoration ct-decoration-decorationBorder"><div></div></div>
                            </div>
                        </a>
                        <figcaption class="ct-imageBox-wrapperInner ct-imageBox-wrapperInner--type3">
                            <div class="ct-imageBox-titleContainer">
                                <header class="ct-imageBox-title">
                                    <a href="<?php echo $this->Html->url(array('controller' => 'Products','action' => 'view',$attachment['Product']['id'],'lang' => $currentLanguage)) ?>"><h6><span class="ct-u-colorBrown"><?php echo $attachment['Product']['name']; ?></span></h6></a>
                                </header>
                            </div>
                        </figcaption>
                    </figure>
                </article>
            </div>
            <?php endforeach; ?>
        </section>
    </div>

    <section class="ct-u-backgroundGray">
        <div class="container">
            <div class="ct-js-twitter ct-twitter" data-snap-ignore="true"></div>
        </div>
    </section>