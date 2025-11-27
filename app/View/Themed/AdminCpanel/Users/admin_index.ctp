<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title">قائمة المشرفين</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
    </div>
    <div id="content">
    <?php echo $this->Session->flash(); ?>
<div class="centering-container">
    <div class="centering-content">     
	<p style="margin-bottom: 10px;">
	<?php
	echo $this->Paginator->counter(array(
	'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>
    <div class="clear"></div>   
	<table class="tbl-data"><tbody>
	<tr class="tbl-data-labels">
			<td><?php echo $this->Paginator->sort('id'); ?></td>
			<td><?php echo $this->Paginator->sort('username'); ?></td>
			<td><?php echo $this->Paginator->sort('email'); ?></td>
			<td><?php echo $this->Paginator->sort('active'); ?></td>
			<td><?php echo $this->Paginator->sort('created'); ?></td>
			<td><?php echo $this->Paginator->sort('modified',__d('admin','Modified')); ?></td>
			<td><?php echo __d('admin','Actions'); ?></td>
	</tr>
	<?php
	foreach ($users as $user): ?>
	<tr>
		<td><?php echo h($user['User']['id']); ?>&nbsp;</td>
		<td class="tbl-data-item"><?php echo h($user['User']['username']); ?>&nbsp;</td>
		<td><?php echo h($user['User']['email']); ?>&nbsp;</td>
		<td><?php if($user['User']['active']) {echo __('yes');} else { echo __('no');}?>&nbsp;</td>
		<td><?php echo h($user['User']['created']); ?>&nbsp;</td>
		<td><?php echo h($user['User']['modified']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link(' ', array('action' => 'edit', $user['User']['id']),array('class' => 'icon-edit actions green-hover')); ?>
			<?php echo $this->Form->postLink(' ', array('action' => 'delete', $user['User']['id']), array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $user['User']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</tbody></table>
    
    <div class="clear"></div>
    <br /><br />
	<div class="paging">
	<?php
		echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div></div></div>