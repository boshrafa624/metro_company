<div class="users form">
<?php echo $this->Form->create('User'); ?>
	<fieldset>
		<legend><?php echo __d('admin','New User'); ?></legend>
	<?php
		echo $this->Form->input('username');
		echo $this->Form->input('password',array('value' => '','label'=>__d('admin','password')));
        echo $this->Form->input('confirm_password',array('type' => 'password','label'=>__d('admin','confirm_password')));
		echo $this->Form->input('email');
        echo $this->Form->input('role',array('label'=>__d('admin','role'),'options' =>array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
		echo $this->Form->input('active');
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Add')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Users'), array('action' => 'index')); ?></li>
		<br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
