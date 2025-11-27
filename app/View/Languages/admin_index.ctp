<div class="languages index">
	<h2><?php echo __d('admin','Languages'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id',__d('admin','Id')); ?></th>
			<th><?php echo $this->Paginator->sort('code'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('native'); ?></th>
			<th><?php echo $this->Paginator->sort('direction'); ?></th>
			<th><?php echo $this->Paginator->sort('icon'); ?></th>
			<th><?php echo $this->Paginator->sort('is_default'); ?></th>
			<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php
	foreach ($languages as $language): ?>
	<tr>
		<td><?php echo h($language['Language']['id']); ?>&nbsp;</td>
		<td><?php echo h($language['Language']['code']); ?>&nbsp;</td>
		<td><?php echo h($language['Language']['name']); ?>&nbsp;</td>
		<td><?php echo h($language['Language']['native']); ?>&nbsp;</td>
		<td><?php echo h($language['Language']['direction']); ?>&nbsp;</td>
		<td><?php echo $this->Html->image('/img/languages/'.$language['Language']['icon'],array('style' => 'width:23px;height:15px')); ?>&nbsp;</td>
		<td>
            <?php if($language['Language']['is_default'] ){
    		  echo __('yes');
    		   }else{
    		  echo __('no');
    		 }?>&nbsp;
        </td>
		<td class="actions">
			<?php echo $this->Html->link(__d('admin','View'), array('action' => 'view', $language['Language']['id'])); ?>
			<?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $language['Language']['id'])); ?>
			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $language['Language']['id']), null, __d('admin','Are you sure you want to delete # %s?', $language['Language']['id'])); ?>
            <?php echo $this->Form->postLink(__d('admin','set Default'), array('action' => 'setDefault', $language['Language']['id']), null, __d('admin','Are you sure you want to set default  # %s?', $language['Language']['code'])); ?>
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
		<li><?php echo $this->Html->link(__d('admin','New Language'), array('action' => 'add')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
