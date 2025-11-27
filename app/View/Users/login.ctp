<div class="users form">
<?php echo $this->Form->create('User'); ?>
	<fieldset>
		<legend><?php echo __('Sign up'); ?></legend>
	<?php
		echo $this->Form->input('username',array('label' =>array('text' => __('username'))));
		echo $this->Form->input('password',array('label' =>array('text' => __('password'))));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Sign up')); ?>
</div>