<style>
.btn-circle {
  width: 34px;
  height: 34px;
  padding: 5px 0;
  border-radius: 50%;
  text-align: center;
  font-size: 16px;
  line-height: 1.3;
  margin:0 3px
}
</style>
<header>
  <div class="top-links">
    <div class="container">
      <div class="row">
        <div class="col-lg-2 col-sm-4 col-xs-7"> 
            <div class="dropdown language-box">
               <?php $i = 0;
                    foreach($allLanguages as $lang):
                    ?>
                    <a href="<?php echo $this->Html->url("/".$lang['Language']['code'])?>"><img title="<?= $lang['Language']['native'] ?>" src="<?php echo $this->Html->url('/img/'.$currentTheme.'/'.$lang['Language']['code'].'.png') ?>" alt="<?= $lang['Language']['native'] ?>" style="margin-top: 2px;" /></a>                
                    <?php $i++;   
                    endforeach;
                ?>
            </div>   
        </div>
        <div class="col-lg-10 col-sm-8 col-xs-5">
          <div class="toplinks">
            <div class="links">  
              <?php 
              $i = 0;
              foreach($allParentsCategories as $cat):
              if(!empty($cat['Category']['parent_id'])) { continue;}
              $i++;
              if($i <= 4){ ?>
                <div class="demo"><a href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            $cat['Category']['id'],
            'lang' => $currentLanguage
        )); ?>" title="Demo"><span class="hidden-xs"><?= $cat['Category']['name'] ?></span></a></div>     
             <?php } else { 
                if($i==5){ ?>
                    <div class="dropdown company hidden-xs"> <a role="button" data-toggle="dropdown" data-target="#" class="block-language dropdown-toggle click-nav" href="#"> <?php echo __('More'); ?> <span class="caret"></span> </a>
                        <ul class="dropdown-menu" role="menu">
                <?php } ?>
                <li role="presentation"><a  role="menuitem" tabindex="-1" href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            $cat['Category']['id'],
            'lang' => $currentLanguage
        )); ?>"><?= $cat['Category']['name'] ?></a></li>
             <?php } ?>
              <?php endforeach;
              if($i>=5){echo '</ul></div>';}
              ?>
              <!-- End Header Language -->
            </div>
            <!-- links --> 
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="header">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-sm-6 col-xs-12"> 
          <!-- Header Logo -->
          <div class="logo"><a title="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><img alt="<?php echo Configure::read('GlobalSettings.core_site_name_in_'.Configure::read('Config.language')); ?>" src="<?php echo $this->Html->url('/img/'.$currentTheme.'/logo.png'); ?>"/> </a></div>
          <!-- End Header Logo --> 
        </div>        
        <div class="col-lg-8 col-sm-6 col-xs-12">
            
        </div>
      </div>
    </div>
  </div>
</header>
<!-- end header --> 
<!-- Navbar -->
<nav>
  <div class="container">
    <div class="row">
      <div class="nav-inner"> 
        <!-- mobile-menu -->
        <div class="hidden-desktop" id="menu">
          <ul class="navmenu">
            <li>
              <div class="menutop">
                <div class="toggle"> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span></div>
                <!--<h2>Menu</h2>--> 
              </div>
              <ul style="display:none;" class="submenu">
                <li>
                  <ul class="topnav">
                    <li class="level0 nav-6 level-top first parent"> <a class="level-top" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"> <span><?php echo __('Home'); ?></span> </a>
                    </li>
                    <li class="level0 nav-6 level-top"> <a class="level-top" href="#"> <span><?php echo __('About Us'); ?></span> </a>
                      <ul class="level0">
                        <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                            <li class="level1"><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><span><?php echo $page['Page']['name'] ?></span></a></li>
                        <?php endforeach; ?> 
                      </ul>
                    </li> 
                    <li class="level0 nav-6 level-top"> <a class="level-top" href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"> <span><?php echo __('News'); ?></span> </a>
                    </li>                 
                    <?php echo $this->CategoriesMenu->generateMobileMenu($allParentsAtenaCategories,$currentLanguage); ?>
                    <li class="level0 nav-6 level-top"> <a class="level-top" href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>"> <span><?php echo __('Contact Us'); ?></span> </a>
                    </li>
                  </ul>
                </li>
              </ul>
            </li>
          </ul>
          <!--navmenu--> 
        </div>
        <!--End mobile-menu -->
        <ul id="nav" class="hidden-xs">
        <li class="level0 parent drop-menu" <?php if(strtolower($this->request->params['controller']) == 'pages' && strtolower($this->request->params['action']) == 'home' ){ echo 'id="current-page"';} ?>><a href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><span><?php echo __('Home'); ?></span> </a>
          </li>        
            <li class="level0 parent drop-menu" <?php if(strtolower($this->request->params['controller']) == 'pages' && !in_array(strtolower($this->request->params['action']),array('contact','home'))){ echo 'id="current-page"';} ?>> <a href="javascript:void(0)"> <span><?php echo __('About Us'); ?></span> </a>
              <ul class="level1">
               <?php  $i = 0; foreach($allPages_who_us as $page):  ?>
                    <li class="level1"><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage)) ?>"><span><?php echo $page['Page']['name'] ?></span></a></li>
                <?php endforeach; ?> 
              </ul>
            </li>
          <li class="level0 parent drop-menu" <?php if(strtolower($this->request->params['controller']) == 'news' ){ echo 'id="current-page"';} ?>><a href="<?php echo $this->Html->url(array('controller' => 'News','action' => 'index',$currentLanguage,'lang' => $currentLanguage)) ?>"><span><?php echo __('News'); ?></span> </a>
          </li>
          <li class="level0 parent drop-menu" <?php if(strtolower($this->request->params['controller']) == 'categories' || strtolower($this->request->params['controller']) == 'products'){ echo 'id="current-page"';} ?>> <a class="level-top" href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            'lang' => $currentLanguage
        )); ?>"> <span><?php echo __('Our Products'); ?></span> </a>
              <ul class="level1">
               <?php 
              $i = 0;
              foreach($allParentsCategories as $cat):
              if(!empty($cat['Category']['parent_id'])) { continue;} ?>
                    <li class="level1"><a href="<?php echo $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            $cat['Category']['id'],
            'lang' => $currentLanguage
        )); ?>"><span><?php echo $cat['Category']['name'] ?></span></a></li>
                <?php endforeach; ?> 
              </ul>
            </li>
          <li class="level0 parent drop-menu" <?php if(strtolower($this->request->params['controller']) == 'pages' && strtolower($this->request->params['action']) == 'contact' ){ echo 'id="current-page"';} ?>><a href="<?php echo $this->Html->url(array('controller' => 'Pages','action' => 'contact','lang' => $currentLanguage)) ?>"><span><?php echo __('Contact Us'); ?></span> </a>
          </li>
          <?php //echo $this->CategoriesMenu->generateDesktopMenu($allParentsAtenaCategories, $currentLanguage); ?>
        </ul>
        <div class="search-box">
          <?php echo $this->Form->create('Product',array('url'=>array('controller' => 'Products','action' => 'search','all','admin' => false,'lang' => $currentLanguage),'id' => 'search_mini_form')); ?>
            <input type="text" placeholder="<?php echo __('Search') ?>..."  name="data[Product][search_name]" id="search">
            <button id="submit-button" class="button-common search-btn-bg"><span class="searchIconNew"></span></button>
          </form>
        </div>
      </div>
    </div>
  </div>
</nav>