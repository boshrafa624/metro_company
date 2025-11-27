<div class="pages index">
	<h2><?php echo __d('admin','List Advertises'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('slug'); ?></th>
			<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php
	foreach ($advertises as $n): ?>
	<tr>
		<td><?php echo h($n['Advertise']['id']); ?>&nbsp;</td>
		<td><?php echo h($n['Advertise']['name']); ?>&nbsp;</td>
		<td><?php echo h($n['Advertise']['slug']); ?>&nbsp;</td>
		<td class="actions">
            <?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $n['Advertise']['id'])); ?>
			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $n['Advertise']['id']), null, __d('admin','Are you sure you want to delete # %s?', $n['Advertise']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>

	<div class="paging">
	<?php
		echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','New Advertise'), array('action' => 'add')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
