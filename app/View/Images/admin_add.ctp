<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="attachments form">
<?php echo $this->Form->create('Image',array('type' => 'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Add New Image for Part: ').$currentPart['Part']['name']; ?></legend>
	<?php
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio file'),
            2 => __d('admin','sound file'),
            3 => __d('admin','swf file'),
            4 => __d('admin','zip file'),
            5 => __d('admin','pdf file')
        );
		echo $this->Form->input('type',array('type' => 'hidden','value' => '0'));
        ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
            	?>
        	</div>
            <?php } ?>
        </div>
        <?php
		echo $this->Form->input('path',array('type' => 'file'));
		//echo $this->Form->input('product_id');
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Images For Part: ').$currentPart['Part']['name'], array('controller' => 'Images','action' => 'index',$currentPart['Part']['id'])); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'parts', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New Part'), array('controller' => 'parts', 'action' => 'add')); ?> </li>
        <br />
        <?php echo $this->element('admin/main_menu'); ?>
	</ul>
</div>
