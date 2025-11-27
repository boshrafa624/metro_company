<?php
echo $this->Html->script(array('jquery-1.9.0.min'),array('inline' => false)); 
$options = array(
    0 => __d('admin','image'),
    1 => __d('admin','vedio file'),
    2 => __d('admin','sound file'),
    3 => __d('admin','swf file'),
    4 => __d('admin','zip file'),
    5 => __d('admin','pdf file')
);
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $('tr').mouseover(function(){
            $(this).find('.actions_container').show().parent().css({'border-bottom':'1px solid red'});
        });
        $('tr').mouseleave(function(){
            $(this).find('.actions_container').hide().parent().css({'border-bottom':'1px solid #DDDDDD'});
        });
    });
<?php $this->Html->scriptEnd(); ?>

<div class="albums index">
	<h2><?php echo __d('admin','List Albums') ?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('type'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
            <th class="actions" width="100px"><?php echo __d('admin','Actions'); ?></th>
			<th><?php echo $this->Paginator->sort('path'); ?></th>
			
	</tr>
	<?php foreach ($albums as $attachment): ?>
	<tr>
		<td><?php echo h($attachment['Album']['id']); ?>&nbsp;</td>
		<td><?php echo $options[$attachment['Album']['type']] ?>&nbsp;</td>
		<td><?php echo h($attachment['Album']['name']); ?>&nbsp;</td>
        <td class="actions" align="center">
            <div class="actions_container" style="display: none;">
			 <?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $attachment['Album']['id']), null, __d('admin','Are you sure you want to delete # %s?', $attachment['Album']['id'])); ?>
             <?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $attachment['Album']['id'])); ?>
            </div>
		</td>
		<td><?php
            if (0 == $attachment['Album']['type']) {
                echo $this->Html->link(
                    $this->Html->image('/img/albums/'.$attachment['Album']['path'][0].'/small_'.$attachment['Album']['path'][1],array('alt' => __d('admin','Load image'))),
                    array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true),
                    array('escape' => false)
                );  
            } else {
                echo $this->Html->link(__d('admin','download file'),array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true));
            }
            ?>&nbsp;</td>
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
		echo $this->Paginator->prev('< ' . __d('admin','previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next(__d('admin','next') . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','New Album'), array('action' => 'add')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu'); ?>
	</ul>
</div>
