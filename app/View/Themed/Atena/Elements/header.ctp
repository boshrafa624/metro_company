<header id="contacts">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-sm-3 col-xs-3">
                <div id="logo">
                    <a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><img src="<?php echo $this->Html->url('/img/Atena/logo.png') ?>"  alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" data-retina="true"></a>
                </div>
            </div>
            <nav class="col-md-9 col-sm-9 col-xs-9">
            <a class="cmn-toggle-switch cmn-toggle-switch__htx open_close" href="javascript:void(0);"><span><?php echo __('Menu mobile') ?></span></a>
            <div class="main-menu">
                <div id="header_menu">
                    <img src="<?php echo $this->Html->url('/img/Atena/logo.png') ?>"  alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" data-retina="true">
                </div>
                <a href="#" class="open_close" id="close_in"><i class="icon_close"></i></a>
                <ul>
                    <li><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a></li>
                    <li class="submenu">
                    <a href="javascript:void(0);" class="show-submenu"><?php echo __('Who Us'); ?><i class="icon-down-open-mini"></i></a>
                    <ul>
                    <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                        <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><?php echo $page['Page']['name'] ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                    </li>
                    <?php 
                    $isNewParent = true;
                    foreach($allParentsAtenaCategories as $key => $value):
                        if($value[0] != '_'){ 
                            if(!$isNewParent){
                                echo '</ul></li>'; $closMenu = true; $beginMenu = false;
                            }
                        ?>
                        <li class="submenu">
                        <a href="javascript:void(0);" class="show-submenu"><?php echo $value ?><i class="icon-down-open-mini"></i></a>
                        <ul>    
                        <?php
                        $beginMenu = true;$closMenu = false;  $isNewParent = false;
                        }
                        if($value[0] == '_'){
                            $value = trim($value,'_');
                            echo '<li>'.$this->Html->link($value,array('controller' => 'categories','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';
                        }
                         
                    ?>
                    <?php endforeach;
                        if($beginMenu && !$closMenu){
                            echo '</ul></li>';
                        }
                    ?>
                    <?php 
                    $isNewParent = true;
                    foreach($allParentsAtenaParts as $key => $value):
                        if($value[0] != '_'){ 
                            if(!$isNewParent){
                                echo '</ul></li>'; $closMenu = true; $beginMenu = false;
                            }
                        ?>
                        <li class="submenu">
                        <a href="javascript:void(0);" class="show-submenu"><?php echo $value ?><i class="icon-down-open-mini"></i></a>
                        <ul>    
                        <?php
                        $beginMenu = true;$closMenu = false;  $isNewParent = false;
                        }
                        if($value[0] == '_'){
                            $value = trim($value,'_');
                            echo '<li>'.$this->Html->link($value,array('controller' => 'parts','action' => 'index',$currentLanguage,$key,'lang' => $currentLanguage)).'</li>';
                        }
                         
                    ?>
                    <?php endforeach;
                        if($beginMenu && !$closMenu){
                            echo '</ul></li>';
                        }
                    ?>
                    <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','contact_us','lang' => $currentLanguage)) ?>"><?php echo __('Contact Us'); ?></a></li>
                    <li><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view','donate','lang' => $currentLanguage)) ?>"><?php echo __('Donate'); ?></a></li>
                    <li class="submenu">
                    <a href="javascript:void(0);" class="show-submenu"><?php echo __('Language'); ?><i class="icon-down-open-mini"></i></a>
                    <ul>
                    <?php 
                        foreach($allLanguages as $lang):
                            echo '<li>'.$this->Html->link($lang['Language']['native'],"/".$lang['Language']['code']).'</li>';
                        endforeach;
                    ?>
                    </ul>
                    </li>
                </ul>
            </div><!-- End main-menu -->
            </nav>
        </div>
    </div><!-- container -->
    </header><!-- End Header -->