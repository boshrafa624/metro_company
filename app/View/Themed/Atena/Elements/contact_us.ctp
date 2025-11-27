<?php
    echo $this->Html->css(array(
        $currentTheme.'/base_'.__('diriction'),
        $currentTheme.'/date_time_picker'
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/common_scripts_min',
        $currentTheme.'/functions',
        $currentTheme.'/validate',
        ),array('block' => 'scriptBottom'));
    echo $this->Html->script(array(  
        'http://maps.googleapis.com/maps/api/js?key=AIzaSyBKONnKjOCbDsn_wNM9JttPSEviGrWTxvs&sensor=false',
        $currentTheme.'/mapmarker.jquery',
        $currentTheme.'/mapmarker_func.jquery',
        $currentTheme.'/bootstrap-datepicker',
        $currentTheme.'/bootstrap-timepicker',
        ),array('block' => 'scriptBottom'));
     $this->Html->scriptStart(array('block' => 'scriptBottom')); ?>
      $(document).ready(function(){
       $('input.date-pick').datepicker();
          $('input.time-pick').timepicker({
            minuteStep: 15,
            showInpunts: false
        });
       });
<?php
       $this->Html->scriptEnd(); 
    App::uses('String', 'Utility'); 
    App::uses('Sanitize', 'Utility');
?>
<div id="map"></div>
<!-- --------------------------->
<div class="container_gray_bg">
            <div id="position">
                <div class="container">
                    <ul>
                        <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
                        <li><?php echo $page['Page']['name'];?></li>
                    </ul>
                </div>
            </div><!-- Position -->
            
            <div class="container margin_60">
                <div class="row">
                    <div class="col-md-9">
                        <div class="box_style_1">
                            <div class="indent_title_in">
                                <i class="pe-7s-mail-open-file"></i>
                                <h3><?php echo $page['Page']['name'];?></h3>
                                <p></p>
                            </div>
                            <div class="wrapper_indent">
                                <div id="message-contact"></div>
                                <form method="post" action="<?php echo $this->Html->url(array('controller' => 'Pages','action'=> 'contact','lang' => $currentLanguage)) ?>" id="contactform">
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
                                            <input type="submit" value="<?php echo __('Submit') ?>" class="button add_bottom_30" id="submit-contact"/>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- End wrapper_indent -->
                        </div><!-- End box style 1-->
                    </div><!-- End col-md-9 -->
                    
                    <aside class="col-md-3">
                    <?php echo $page['Page']['description'] ?>
                    <hr class="styled">
                    <div class="banner">
                        <i class="icon-heart-6" style="color: red;"></i>
                        <h3><?php echo __('Donate') ?></h3>
                        <p></p>
                        <a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','donate','lang' => $currentLanguage)) ?>" class="banner_bt"><?php echo __('Donate') ?></a>
                    </div>
                    </aside> 
                </div><!--End row -->
            </div><!--End container -->
        </div><!--End container_gray_bg -->
<!------------------------------>