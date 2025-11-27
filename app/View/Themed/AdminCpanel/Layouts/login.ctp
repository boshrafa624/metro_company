<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1"/>

        <title><?php echo $title_for_layout; ?></title>       
        <?php 
            echo $this->Html->css(array('/css/AdminCpanel/aw_icons','/css/AdminCpanel/'.__('diriction').'_login'));
            echo $this->Html->script('/js/AdminCpanel/jquery.min');
        ?>
    </head>
    <body>
        <div id="main-container">
            <div id="main-border">
                <?php echo $this->fetch('content'); ?>
            </div>
            <div id="footer">
                <?php echo __('جميع الحقوق محفوظة ') ?>
                &copy; <?php echo date("Y"); ?>
            </div>
        </div>
    </body>
</html>