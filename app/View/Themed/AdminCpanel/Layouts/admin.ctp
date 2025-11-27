<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1"/>

        <title><?php echo $title_for_layout; ?></title>
        <?php 
            echo $this->Html->css(array('/css/AdminCpanel/aw_icons','/css/AdminCpanel/'.__('diriction').'_style'));
            echo $this->Html->script('/js/AdminCpanel/jquery.min');
            
            echo $this->fetch('meta');
    		echo $this->fetch('css');
    		echo $this->fetch('script');
        ?>
    </head>
    <body>
        <?php echo $this->element('header'); ?>
        <div id="main-container">
            <?php echo $this->element('side_menu'); ?> 
            <div id="content-container">
                <?php echo $this->fetch('content'); ?>
            </div>
        </div>
    </body>
</html>