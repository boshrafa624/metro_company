<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title">الصفحة الرئيسية للوحة التحكم</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
    <div class="dashboard index">
    	<h2><?php echo __d('admin','Home Page For Cpanel'); ?></h2>
    </div>
</div>