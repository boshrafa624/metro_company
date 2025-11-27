<div class="languages form">
<?php echo $this->Form->create('Language',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Add Language'); ?></legend>
	<?php
		echo $this->Form->input('code');
		echo $this->Form->input('name');
		echo $this->Form->input('native');
		echo $this->Form->input('direction',array('options'=>array('rtl'=>__d('admin','Right to left'),'ltr'=>__d('admin','Left to right'))));
		echo $this->Form->input('icon',array('type'=>'file'));
		echo $this->Form->input('is_default');
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Add')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Languages'), array('action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
