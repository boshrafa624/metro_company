<div id="magik-verticalmenu" class="block magik-verticalmenu">
  <div class="nav-title"> <span><?= __('all categories') ?></span> </div>
  <b class="caret-arrow">&nbsp;</b>
  <div class="nav-content">
    <div class="navbar navbar-inverse">
      <div id="verticalmenu" class="verticalmenu" role="navigation">
        <div class="navbar">
          <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav verticalmenu">
            <li><ul class="topnav_side" style="margin-top: 0px;">
              <?php //echo $this->CategoriesMenu->generateMegaMenu($allParentsAtenaCategories,$currentLanguage); ?>
              <?php echo $this->CategoriesMenu->generateMobileMenu($allParentsAtenaCategories,$currentLanguage,$currentCategoryId); ?>
            </ul></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="cat_b_img" style="margin-bottom: 5px;"><img src="<?php echo $this->Html->url('/img/'.$currentTheme.'/nav-b.png')?>" alt="nav b"></div>