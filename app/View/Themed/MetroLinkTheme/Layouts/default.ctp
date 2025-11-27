<?php
	$siteDescription = Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language'));
    App::uses('Sanitize', 'Utility');
?>
<!DOCTYPE html>
<html <?php if(Configure::read('Config.language') == 'ara'){echo 'dir="rtl"';} ?>>
<head>
    <meta charset="utf-8">
    <!--[if IE]>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <![endif]-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (isset($keywords)){?>
        <meta name="keywords" content="<?php echo strip_tags(trim($keywords)) ?>" />
    <?php }?>
    <?php if (isset($description)){
        $description = Sanitize::stripTags($description,'br','p','blockquote','span','div','table','tr','td','strong','b');
    ?>
    <meta name="description" content="<?php echo $this->text->truncate(str_replace(array("\r\n", "\n", "\r")," ",strip_tags(trim($description))),200)  ?>" />
    <?php } ?>
    <meta name="author" content="Kaanaaan.com">
    <title><?php echo $siteDescription ?> - <?php echo $title_for_layout; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <?php 
    if(__('diriction') == 'rtl'){
        echo $this->Html->css(array(
            $currentTheme.'/bootstrap.min_rtl',
            $currentTheme.'/owl.carousel',
            $currentTheme.'/owl.theme',            
            ));
        echo $this->Html->css(array(
            $currentTheme.'/font-awesome',
            $currentTheme.'/style4_rtl',
            ),array('media' => 'all'));
        echo $this->Html->css(array(                   
            $currentTheme.'/responsive_rtl',
            ));
    }else{
        echo $this->Html->css(array(
            $currentTheme.'/bootstrap.min_ltr',
            $currentTheme.'/owl.carousel',
            $currentTheme.'/owl.theme',
            ));
        echo $this->Html->css(array(
            $currentTheme.'/font-awesome',
            $currentTheme.'/style4_ltr',
            ),array('media' => 'all'));
        echo $this->Html->css(array(            
            $currentTheme.'/responsive_ltr',
            ));
    }
    ?>
    <!-- Favicons-->
    <link rel="shortcut icon" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/favicon.ico') ?>" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?php echo $this->Html->url('/img/'.$currentTheme.'/favicon-32x32.png') ?>">
    
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,300,700,800,400,600' rel='stylesheet' type='text/css'>
<?php       
 	echo $this->fetch('meta');
	echo $this->fetch('css');
	echo $this->fetch('script');
?>
</head>
<body class="cms-index-index cms-home-page">
    <?php 
        echo $this->element('header');
        echo $this->fetch('content');
        echo $this->element('hotlinks');        
        echo $this->element('footer');
    ?>
    <!-- End Page Wrap -->  
<?php  

    echo $this->Html->script(array(
        $currentTheme.'/jquery.min',
        $currentTheme.'/bootstrap.min',
        $currentTheme.'/owl.carousel.min',
        ));
    if(__('diriction') == 'rtl'){
        echo $this->Html->script(array(           
            $currentTheme.'/common2_rtl',
        ));
    } else {
         echo $this->Html->script(array(           
            $currentTheme.'/common2_ltr',
        ));
    }
    echo $this->fetch('scriptBottom'); 
?>
<script>
  function toggleMenu() {
    var menu = document.getElementById('menu216');
    menu.classList.toggle('show');
  }

  // إغلاق عند النقر خارج القائمة
  document.addEventListener('click', function (event) {
    var menu = document.getElementById('menu216');
    var button = document.querySelector('.floating-btn');
    if (!menu.contains(event.target) && !button.contains(event.target)) {
      menu.classList.remove('show');
    }
  });
  jQuery(document).ready(function () {
    var $activeLink = jQuery(".topnav_side a.active");

    if ($activeLink.length > 0) {
        var $activeItem = $activeLink.closest("li");
        $activeItem.parents("li.parent").addClass("active");
        $activeItem.parents("ul").show();
        $activeItem.parents("li.parent").children("em").html("-");
    }
});
</script>
<!--[if lt IE 10]><script type="text/javascript" src="js/placeholder.js"></script><![endif]-->
<?php 
if (class_exists('JsHelper') && method_exists($this->Js, 'writeBuffer')) echo $this->Js->writeBuffer();
// Writes cached scripts
?> 
</body>
</html>