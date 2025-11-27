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
    <meta name="description" content="<?php echo $this->text->truncate(str_replace(array("\r\n", "\n", "\r")," ",strip_tags(trim($description))),200)  ?>" />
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
		<?php echo $this->Session->flash(); ?>
        <?php echo $this->fetch('content'); ?>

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