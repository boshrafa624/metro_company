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
<?php if (!empty($page['Page']['cover'])) { ?>
<section class="inner-bg over-layer-black" style="background-image: url('<?php echo $this->Html->url('/img/pages/'.$page['Page']['cover'][0].'/'.$page['Page']['cover'][1]) ?>')">
<?php } else { ?>
<section class="inner-bg over-layer-black" style="background-image: url('<?php echo $this->Html->url('/img/MhfTheme/bg/4.jpg')?>')">
<?php } ?>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="mini-title inner-style-2">
                    <h3></h3>
                    <p><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a> <span class="fa fa-angle-right"></span> <a href="#"><?php echo $page['Page']['name'];?></a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="section-title margin-left-20 ">
                        <h2><?php echo $page['Page']['name'];?></h2>
                        <div class="small-line-border-2"></div>
                    </div>
                    <form id="ajax-contact" method="post" action="<?php echo $this->Html->url(array('controller' => 'Pages','action'=> 'contact','lang' => $currentLanguage)) ?>">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo __('First name') ?></label>
                                    <input type="text" class="form-control styled" id="name_contact" name="data[Page][fname]" placeholder="<?php echo __('First name') ?>">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo __('Last name') ?></label>
                                    <input type="text" class="form-control styled" id="lastname_contact" name="data[Page][lname]" placeholder="<?php echo __('Last name') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo __('Email') ?></label>
                                    <input type="email" id="email_contact" name="data[Page][email]" class="form-control styled" placeholder="<?php echo __('Enter Email') ?>">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo __('Phone number') ?></label>
                                    <input type="text" id="phone_contact" name="data[Page][phone]" class="form-control styled" placeholder="<?php echo __('Phone number') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label><?php echo __('Your message') ?></label>
                                    <textarea rows="5" id="message_contact" name="data[Page][description]" class="form-control styled" style="height:100px;" placeholder="<?php echo __('Your message') ?>"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="submit" value="<?php echo __('Submit') ?>" class="btn btn-theme" id="submit-contact"/>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>
</section>