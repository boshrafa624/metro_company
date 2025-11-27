<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>

<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="categories form">
<?php echo $this->Form->create('Category',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Add Category'); ?></legend>
        <?php echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value' => $parentID)); ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']))); ?>
        	</div>
            <?php } ?>
        </div>
        <?php 
            echo $this->Form->input('visible',array('checked' => true));
            if (Configure::read('GlobalSettings.category_allow_upload_img')) {
                echo $this->Form->input('image',array('type'=>'file'));
            }
         ?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Add')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'products', 'action' => 'index')); ?> </li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
   