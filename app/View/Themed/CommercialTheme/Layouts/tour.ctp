<?php
	$siteDescription = Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language'));
?>
<!DOCTYPE html>
<!--[if IE 9]><html class="ie ie9"> <![endif]-->
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="tour, Rajab, pasha">
    <meta name="description" content="<?php echo $siteDescription ?> - <?php echo __('Take a Tour') ?>">
    <meta name="author" content="Ansonika">
    <title><?php echo $siteDescription ?> - <?php echo __('Take a Tour') ?></title>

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
<div id="preloader">
	<div class="pulse"></div>
</div><!-- Pulse Preloader -->
<?php echo $this->fetch('content'); ?>
<?php
echo $this->fetch('scriptBottom');
if (class_exists('JsHelper') && method_exists($this->Js, 'writeBuffer')) echo $this->Js->writeBuffer();
// Writes cached scripts
?> 
</body>
</html>