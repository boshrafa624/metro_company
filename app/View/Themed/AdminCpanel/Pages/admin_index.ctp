<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title">إدارة الصفحات</span>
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
			<td><?php echo $this->Paginator->sort('name'); ?></td>
			<td><?php echo $this->Paginator->sort('slug'); ?></td>
			<td width="210px"><?php echo __d('admin','Actions'); ?></td>
	</tr>
	<?php
	foreach ($pages as $page): ?>
	<tr>
		<td width="20"><?php echo h($page['Page']['id']); ?>&nbsp;</td>
		<td class="tbl-data-item"><?php echo h($page['Page']['name']); ?>&nbsp;</td>
		<td><?php echo h($page['Page']['slug']); ?>&nbsp;</td>
		<td>
                <?php echo $this->Html->link(' ', array('action' => 'edit', $page['Page']['id']),array('class' => 'icon-edit actions green-hover')); ?>
                <?php echo $this->Html->link('  ', array('controller' => 'Pimages','action' => 'index', $page['Page']['id']),array('class' => 'icon-doc-text actions green-hover','title' => __d('admin','show Images'))); ?>
    			<?php echo $this->Form->postLink(' ', array('action' => 'delete', $page['Page']['id']), array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $page['Page']['id'])); ?>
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