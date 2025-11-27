<div class="users form">
<?php echo $this->Form->create('User'); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Edit User'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('username',array('label'=>__('username'),'disabled'=>'true'));
		echo $this->Form->input('password',array('value' => '','label'=>__d('admin','New Password')));
		echo $this->Form->input('confirm_password',array('value' => '','type' => 'password','label'=>__d('admin','New Password')));
        echo $this->Form->input('email');
        if ($this->Form->value('User.id') == 1){
           echo $this->Form->input('role',array('label'=>__d('admin','role'),'disabled'=>'true','options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
           echo $this->Form->input('active',array('disabled'=>'true')); 
        }else{
           echo $this->Form->input('role',array('label'=>__d('admin','role'),'options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
           echo $this->Form->input('active'); 
        }
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Edit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $this->Form->value('User.id')), null, __d('admin','Are you sure you want to delete # %s?', $this->Form->value('User.id'))); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Users'), array('action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
