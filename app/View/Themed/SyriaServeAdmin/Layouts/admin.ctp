<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <!-- IE Compatibility Meta -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <!-- First Mobile Meta -->
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <title><?php echo $title_for_layout; ?></title>
        <?php 
            echo $this->Html->css(array('/css/SyriaServeAdmin/bootstrap-rtl',
            '/css/SyriaServeAdmin/font-awesome',
            '/css/SyriaServeAdmin/ar',
            '/css/SyriaServeAdmin/main',
            '/css/SyriaServeAdmin/tables'));
            //echo $this->Html->script('/js/SyriaServeAdmin/jquery-2.1.3.min');
            
            echo $this->fetch('meta');
    		echo $this->fetch('css');
    		echo $this->fetch('script');
        ?>
        <!--[if lt IE 9]-->
        <?php
        echo $this->Html->script('/js/SyriaServeAdmin/html5shiv.min');
        echo $this->Html->script('/js/SyriaServeAdmin/respond.min');
        ?>
    <!--[endif]-->
    </head>
    <body>
        <?php echo $this->element('header'); ?>
        <!-- Start Content Section-->
    <section class="header text-center">
        <div class="container body-content">
            <div class="row">
                <div class="col-md-3 menu hidden-sm hidden-xs">
                    <div class="menu-header"><h3>الأقسام الرئيسية</h3></div>
                    <div class="text-right">
                        <?php echo $this->element('side_menu',array('class' => 'list-item')); ?>
                    </div>
                </div>
                <div class="col-lg-9 text-right rtl">
                    <div class="col-lg-12 col-md-9">
                        <?php echo $this->fetch('content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Start Footer Section-->
    <section class="footer-content">
        <div class="container text-center">
            <span><?php echo __('جميع الحقوق محفوظة ') ?>&copy; <?php echo date("Y"); ?></span>
        </div>
    </section>
    <!-- End Footer Section-->
    <?php
    echo $this->Html->script('/js/SyriaServeAdmin/jquery-2.1.3.min');
    echo $this->Html->script('/js/SyriaServeAdmin/bootstrap.min'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.2/js/swiper.jquery.min.js"></script>
    <?php
    //echo $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.4.2/js/swiper.jquery.min');
    echo $this->Html->script('/js/SyriaServeAdmin/plugins');
    echo $this->Html->script('/js/SyriaServeAdmin/jquery.nicescroll');
    ?>
<?php echo $this->fetch('scriptBottom'); ?>
<?php if (class_exists('JsHelper') && method_exists($this->Js, 'writeBuffer')) echo $this->Js->writeBuffer(); ?>
</body>
</html>