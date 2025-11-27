<div class="users view">
<h2><?php  echo __('User'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($user['User']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Username'); ?></dt>
		<dd>
			<?php echo h($user['User']['username']); ?>
			&nbsp;
		</dd>
	
		<dt><?php echo __('Email'); ?></dt>
		<dd>
			<?php echo h($user['User']['email']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Active'); ?></dt>
		<dd>
			<?php if($user['User']['active']) {echo __('yes');} else { echo __('no');} ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($user['User']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __d('admin','Modified'); ?></dt>
		<dd>
			<?php echo h($user['User']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','Edit User'), array('action' => 'edit', $user['User']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__d('admin','Delete User'), array('action' => 'delete', $user['User']['id']), null, __d('admin','Are you sure you want to delete # %s?', $user['User']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','List Users'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New User'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'products', 'action' => 'index')); ?> </li>
		
	</ul>
</div>
<div class="related">
	<h3><?php echo __d('admin','Related Products'); ?></h3>
	<?php if (!empty($user['Product'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Title'); ?></th>
		<th><?php echo __('Type'); ?></th>
		<th><?php echo __('City'); ?></th>
        <th><?php echo __('Category Id'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Active'); ?></th>
		<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php
		$i = 0;
		foreach ($user['Product'] as $product): ?>
		<tr>
			<td><?php echo $product['id']; ?></td>
			<td><?php echo $product['title']; ?></td>
	        <td><?php if(!$product['type']){echo __('Private');}else{echo __('Company');}?></td>
			<td><?php echo $product['city']; ?></td>
			<td><?php echo $product['category_id']; ?></td>
			<td><?php echo $product['created']; ?></td>	
			<td><?php if(!$product['active']){echo __('no');}else{echo __('yes');}?>&nbsp;</td>
			<td class="actions">
				<?php echo $this->Html->link(__d('admin','View'), array('controller' => 'products', 'action' => 'view', $product['id'])); ?>
				<?php echo $this->Html->link(__d('admin','Edit'), array('controller' => 'products', 'action' => 'edit', $product['id'])); ?>
				<?php echo $this->Form->postLink(__d('admin','Delete'), array('controller' => 'products', 'action' => 'delete', $product['id']), null, __d('admin','Are you sure you want to delete # %s?', $product['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	
</div>
