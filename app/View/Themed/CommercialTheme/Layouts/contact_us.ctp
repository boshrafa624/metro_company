<?php
	$siteDescription = Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language'));
    App::uses('Sanitize', 'Utility');
?>
<!DOCTYPE html>
<!--[if IE 9]><html class="ie ie9"> <![endif]-->
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (isset($keywords)){?>
        <meta name="keywords" content="<?php echo strip_tags(trim($keywords)) ?>" />
    <?php }?>
    <?php if (isset($description)){
        $description = Sanitize::stripTags($description,'br','p','blockquote','span','div','table','tr','td','strong','b');
    ?>
    <meta name="description" content="<?php echo $this->text->truncate(str_replace(array("\r\n", "\n", "\r")," ",strip_tags(trim($description))))  ?>" />
    <?php } ?>
    <meta name="author" content="Syriaserv.com">
    <title><?php echo $siteDescription ?> - <?php echo $title_for_layout; ?></title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="<?php echo $this->Html->url('/img/Atena/favicon.ico') ?>" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?php echo $this->Html->url('/img/Atena/apple-touch-icon-57x57-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?php echo $this->Html->url('/img/Atena/apple-touch-icon-72x72-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?php echo $this->Html->url('/img/Atena/apple-touch-icon-114x114-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?php echo $this->Html->url('/img/Atena/apple-touch-icon-144x144-precomposed.png') ?>">
<?php       
 	echo $this->fetch('meta');
	echo $this->fetch('css');
	echo $this->fetch('script');
?>
    <!--[if lt IE 9]>
      <script src="<?php echo $this->Html->url('/js/Atena/html5shiv.min.js') ?>"></script>
      <script src="<?php echo $this->Html->url('/js/FarmFresh/respond.min.js') ?>"></script>
    <![endif]-->

</head>

<body>

<!--[if lte IE 8]>
    <p class="chromeframe">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a>.</p>
<![endif]-->

<div id="preloader">
	<div class="pulse"></div>
</div><!-- Pulse Preloader -->

    <!-- Header================================================== -->
    <?php echo $this->element('header'); ?>
    <!-- main content -->
		<?php
    echo $this->Html->css(array(
        $currentTheme.'/base',
        ),array('inline' => false));
    echo $this->Html->script(array(
        $currentTheme.'/jquery-1.11.2.min',
        $currentTheme.'/common_scripts_min',
        $currentTheme.'/functions',
        $currentTheme.'/validate',
        ),array('block' => 'scriptBottom'));
    echo $this->Html->script(array(
        $currentTheme.'/mapmarker.jquery',
        'http://maps.googleapis.com/maps/api/js?sensor=false',
        $currentTheme.'/mapmarker_func.jquery',
        ),array('block' => 'scriptBottom'));
    //App::uses('String', 'Utility'); 
    App::uses('Sanitize', 'Utility');
?>

<div id="map"></div>

<div id="position">
    <div class="container">
        <ul>
            <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
            <li><?php echo $page['Page']['name'];?></li>
        </ul>
    </div>
</div><!-- Position -->
<!-- --------------------------->
<div class="container_gray_bg">
            <div id="position">
                <div class="container">
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Category</a></li>
                        <li>Page active</li>
                    </ul>
                </div>
            </div><!-- Position -->
            
            <div class="container margin_60">
                <div class="row">
                    <div class="col-md-9">
                        <div class="box_style_1">
                            <div class="indent_title_in">
                                <i class="pe-7s-mail-open-file"></i>
                                <h3>Contact us</h3>
                                <p>
                                    Mussum ipsum cacilds, vidis litro abertis.
                                </p>
                            </div>
                            <div class="wrapper_indent">
                                <div id="message-contact"></div>
                                <form method="post" action="assets/contact.php" id="contactform">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>First name</label>
                                                <input type="text" class="form-control styled" id="name_contact" name="name_contact" placeholder="First name">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Last name</label>
                                                <input type="text" class="form-control styled" id="lastname_contact" name="lastname_contact" placeholder="Last name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" id="email_contact" name="email_contact" class="form-control styled" placeholder="Enter Email">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Phone number</label>
                                                <input type="text" id="phone_contact" name="phone_contact" class="form-control styled" placeholder="Phone number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Your message</label>
                                                <textarea rows="5" id="message_contact" name="message_contact" class="form-control styled" style="height:100px;" placeholder="Your message"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Are you human? 3 + 1 =</label>
                                                <input type="text" id="verify_contact" class=" form-control styled" placeholder="Are you human? 3 + 1 =">
                                            </div>
                                            <input type="submit" value="Submit" class="button add_bottom_30" id="submit-contact"/>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- End wrapper_indent -->
                            
                            <hr class="styled_2">
                            
                            <div class="indent_title_in">
                                <i class="pe-7s-look"></i>
                                <h3>Plan a visit</h3>
                                <p>
                                    Mussum ipsum cacilds, vidis litro abertis.
                                </p>
                            </div>
                            <div class="wrapper_indent">
                                <div id="message-visit"></div>
                                <form method="post" action="assets/visit.php" id="visit">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>First name</label>
                                                <input type="text" class="form-control styled" id="name_visit" name="name_visit" placeholder="First name">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Last name</label>
                                                <input type="text" class="form-control styled" id="lastname_visit" name="lastname_visit" placeholder="Last name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" id="email_visit" name="email_visit" class="form-control styled" placeholder="Enter Email">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Phone number</label>
                                                <input type="text" id="phone_visit" name="phone_visit" class="form-control styled" placeholder="Phone number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Preferred visit date</label>
                                                <input class="date-pick form-control styled" data-date-format="M d, D" type="text" name="date_visit" id="date_visit" placeholder="Select date">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="form-group">
                                                <label>Preferred visit time</label>
                                                <input class="time-pick form-control styled" type="text" name="time_visit" id="time_visit">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="submit" value="Submit" class="button add_bottom_30" id="submit-visit">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- End wrapper_indent -->
                        </div><!-- End box style 1-->
                    </div><!-- End col-md-9 -->
                    
                    <aside class="col-md-3">
                    <h3>Contacts info</h3>
                    <p>
                         11 Fifth Ave - New York, US<br>
                         + 61 (2) 8093 3400 / + 61 (2) 8093 3402<br>
                        <a href="#">info@domain.com</a>
                    </p>
                    <h5>Get directions</h5>
                    <form action="http://maps.google.com/maps" method="get" target="_blank">
                        <div class="form-group">
                            <input type="text" name="saddr" placeholder="Enter your location" class="form-control styled">
                            <input type="hidden" name="daddr" value="New York, NY 11430">
                            <!-- Write here your end point -->
                        </div>
                        <input type="submit" value="Get directions" class="button small nomargin">
                    </form>
                    <hr class="styled">
                    <h3>Dipartmens</h3>
                    <ul class="contacts_info">
                        <li><strong>Administration</strong><br>
                        <a href="tel://003823932342">0038 23932342</a> - <a href="tel://003823932342">admin@atena.com</a><br>
                        <small>Monday to Friday 9am - 7pm</small></li>
                        <li><strong>Admission</strong><br>
                        <a href="tel://003823932342">0038 23932342</a> - <a href="tel://003823932342">admission@atena.com</a><br>
                        <small>Monday to Friday 9am - 7pm</small></li>
                        <li><strong>General questions</strong><br>
                        <a href="tel://003823932342">0038 23932342</a> - <a href="tel://003823932342">questions@atena.com</a><br>
                        <small>Monday to Friday 9am - 7pm</small></li>
                    </ul>
                    <hr class="styled">
                    <div class="banner">
                        <i class=" iconcustom-school"></i>
                        <h3>Take a campus tour</h3>
                        <p>
                            Zril causae ancillae sit ea. Dicam veritus mediocritatem sea ex, nec id agam eius.
                        </p>
                        <a href="tour.html" class="banner_bt">Start tour</a>
                    </div>
                    </aside>
                    
                </div><!--End row -->
            </div><!--End container -->
        </div><!--End container_gray_bg -->
<!------------------------------>
<div class="container_gray_bg" id="newsletter_container">
<div class="container margin_60">
    <div class="row">
        <div class="col-md-8 col-md-offset-2 text-center">
            <h3><?php echo __('Subscribe to our Newsletter for latest news.') ?></h3>
            <div id="message-newsletter"></div>
            <form method="post" action="<?php echo $this->Html->url('/files/Atena/newsletter.php') ?>" name="newsletter" id="newsletter" class="form-inline">
                <input name="email_newsletter" id="email_newsletter" type="email" value="" placeholder="<?php echo __('Your Email') ?>" class="form-control">
                <button id="submit-newsletter" class="button"><?php echo __('Subscribe') ?></button>
            </form>
        </div>
    </div>
</div>
</div><!-- End newsletter_container -->

     <?php echo $this->element('footer'); ?>   
	
 <!-- Login modal -->   
<div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="myLogin" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content modal-popup">
				<a href="#" class="close-link"><i class="icon_close_alt2"></i></a>
				<form action="#" class="popup-form" id="myLogin">
					<input type="text" class="form-control form-white" placeholder="Username">
					<input type="text" class="form-control form-white" placeholder="Password">
					<div class="checkbox-holder text-left">
						<div class="checkbox">
							<input type="checkbox" value="accept_1" id="check_1" name="check_1" />
							<label for="check_1"><span>I Agree to the <strong>Terms &amp; Conditions</strong></span></label>
						</div>
					</div>
					<button type="submit" class="btn btn-submit">Submit</button>
				</form>
			</div>
		</div>
	</div>  
    
<!-- Register modal -->   
<div class="modal fade" id="register" tabindex="-1" role="dialog" aria-labelledby="myRegister" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content modal-popup">
				<a href="#" class="close-link"><i class="icon_close_alt2"></i></a>
				<form action="#" class="popup-form" id="myRegister">
					<input type="text" class="form-control form-white" placeholder="Name">
					<input type="text" class="form-control form-white" placeholder="Last Name">
                    <input type="email" class="form-control form-white" placeholder="Email">
                    <input type="text" class="form-control form-white" placeholder="Password">
					<div class="checkbox-holder text-left">
						<div class="checkbox">
							<input type="checkbox" value="accept_2" id="check_2" name="check_2" />
							<label for="check_2"><span>I Agree to the <strong>Terms &amp; Conditions</strong></span></label>
						</div>
					</div>
					<button type="submit" class="btn btn-submit">Register</button>
				</form>
			</div>
		</div>
	</div>
    
  <!-- Search modal -->   
 <div id="search">
    <button type="button" class="close">X</button>
    <form>
        <input type="search" value="" placeholder="type keyword(s) here" >
        <button type="submit" class="button">Search</button>
    </form>
</div>
    
<?php
echo $this->fetch('scriptBottom');
if (class_exists('JsHelper') && method_exists($this->Js, 'writeBuffer')) echo $this->Js->writeBuffer();
// Writes cached scripts
?> 
</body>
</html>