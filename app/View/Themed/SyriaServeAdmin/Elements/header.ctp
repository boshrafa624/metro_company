<section class="header text-center">
    <div class="container">
    
        <div class="row">
            <div class="col-md-3 logo text-right"><a href="#"><img class="img-responsive center-block" src="<?php echo $this->Html->url('/img/SyriaServeAdmin/logo.png') ?>" alt="Logo" title="logo"/></a></div>
            <div class="col-md-9 nav">
                <div id="main-nav" style="display: none;">
                    <div class="row">
                        <div class="col-md-3 col-sm-3 col-xs-3">
                            <div id="close"><span class="glyphicon glyphicon-remove"></span></div>
                        </div>
                        <div class="col-md-9 col-sm-9 col-xs-9 text-right">
                            <h3>الأقسام الرئيسية</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-right">
                            <hr class="my-hr">
                            <?php echo $this->element('side_menu',array('class' => 'list-item new')); ?>
                        </div>
                    </div>
                </div>
                
                <div id="mnu-btn" class="hidden-lg hidden-md show-sm">
                    <span class="glyphicon glyphicon-align-justify"></span>
                </div>
            </div>
        </div>
    </div>
</section>