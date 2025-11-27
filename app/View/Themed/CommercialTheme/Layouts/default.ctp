<?php
	$siteDescription = Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language'));
    App::uses('Sanitize', 'Utility');
?>
<!DOCTYPE html>
<html <?php if(Configure::read('Config.language') == 'ara'){echo 'dir="rtl"';} ?>>
<head>
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <?php if (isset($keywords)){?>
        <meta name="keywords" content="<?php echo strip_tags(trim($keywords)) ?>" />
    <?php }?>
    <?php if (isset($description)){
        $description = Sanitize::stripTags($description,'br','p','blockquote','span','div','table','tr','td','strong','b');
    ?>
    <meta name="description" content="<?php echo $this->text->truncate(str_replace(array("\r\n", "\n", "\r")," ",strip_tags(trim($description))),200)  ?>" />
    <?php } ?>
    <meta name="author" content="Alboraq-Tech.com">
    <title><?php echo $siteDescription ?> - <?php echo $title_for_layout; ?></title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/favicon.ico') ?>" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/apple-touch-icon-57x57-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/apple-touch-icon-72x72-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/apple-touch-icon-114x114-precomposed.png') ?>">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/apple-touch-icon-144x144-precomposed.png') ?>">
<?php       
 	echo $this->fetch('meta');
	echo $this->fetch('css');
	echo $this->fetch('script');
?>
</head>
<body class="appear-animate">
    <!-- Page Loader -->        
    <div class="page-loader">
        <div class="loader">
            ...<!--<img src="<?php echo $this->Html->url('/img/'.$currentTheme.'/looding.gif') ?>" width="100" height="100"/>-->
        </div>
    </div>
    <!-- End Page Loader -->
    
    <!-- Page Wrap -->
    <div class="page" id="top">
    <?php 
        if(strtolower($this->request->params['controller']) == 'pages' && strtolower($this->request->params['action']) == 'home' ){
            echo $this->element('slider1');
            if($this->Session->check('person_session')) {
                echo $this->element('header_person');
            } else {
                echo $this->element('header');
            }
        }else{
            if($this->Session->check('person_session')) {
                echo $this->element('header_person_blog');
            } else {
                echo $this->element('header_blog');
            }
        }
        
    ?>
    <!-- main content -->
    <?php echo $this->fetch('content'); ?>
    <?php echo $this->element('footer'); ?>      
    </div>
    <!-- End Page Wrap -->  
<?php
echo $this->fetch('scriptBottom'); ?>
<!--[if lt IE 10]><script type="text/javascript" src="js/placeholder.js"></script><![endif]-->
<?php 
if (class_exists('JsHelper') && method_exists($this->Js, 'writeBuffer')) echo $this->Js->writeBuffer();
// Writes cached scripts
?> 
</body>
</html>