<?php 
$options = array(
        0 => __d('admin','image'),
        1 => __d('admin','vedio file'),
        2 => __d('admin','sound file'),
        3 => __d('admin','swf file'),
        4 => __d('admin','zip file'),
        5 => __d('admin','pdf file')
    );
?>
<div class="attachments index">
	<h2><?php echo __d('admin','List Attachments for Product:').' '.$currentProduct['Product']['name'].__d('admin',', in Category: ').$currentCategory['Category']['name']; ?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('type'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('path'); ?></th>
			<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php foreach ($attachments as $attachment): ?>
	<tr>
		<td><?php echo h($attachment['Attachment']['id']); ?>&nbsp;</td>
		<td><?php echo $options[$attachment['Attachment']['type']] ?>&nbsp;</td>
		<td><?php echo h($attachment['Attachment']['name']); ?>&nbsp;</td>
		<td><?php
            if (0 == $attachment['Attachment']['type']) {
                echo $this->Html->link(
                    $this->Html->image('/img/attachments/'.$attachment['Attachment']['path'][0].'/small_'.$attachment['Attachment']['path'][1],array('alt' => __('Load image'))),
                    array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true),
                    array('escape' => false)
                );  
            } else {
                echo $this->Html->link(__('download file'),array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true));
            }
            ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $attachment['Attachment']['id']), null, __d('admin','Are you sure you want to delete # %s?', $attachment['Attachment']['id'])); ?>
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
		<li><?php echo $this->Html->link(__d('admin','New Attachment For Product: ').$currentProduct['Product']['name'], array('action' => 'add',$currentProduct['Product']['id'])); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Products For Category: ').$currentCategory['Category']['name'], array('controller' => 'products', 'action' => 'index',$currentCategory['Category']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New Product For Category: ').$currentCategory['Category']['name'], array('controller' => 'products', 'action' => 'add',$currentCategory['Category']['id'])); ?> </li>
        <br />
        <?php echo $this->element('admin/main_menu'); ?>
	</ul>
</div>
