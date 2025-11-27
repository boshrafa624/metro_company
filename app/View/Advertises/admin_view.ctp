<div class="pages view">
<h2><?php  echo __('Advertise'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Slug'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['slug']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Description'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['description']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Keywords'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['keywords']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Image'); ?></dt>
		<dd>
			<?php echo h($advertise['Advertise']['image']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Advertise'), array('action' => 'edit', $advertise['Advertise']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Advertise'), array('action' => 'delete', $advertise['Advertise']['id']), null, __('Are you sure you want to delete # %s?', $advertise['Advertise']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Advertise'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Advertise'), array('action' => 'add')); ?> </li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
