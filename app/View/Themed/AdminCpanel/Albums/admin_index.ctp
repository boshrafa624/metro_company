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
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','List Albums') ?></span>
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
            <td><?php echo $this->Paginator->sort('type'); ?></td>
			<td><?php echo $this->Paginator->sort('name'); ?></td>
            <td><?php echo $this->Paginator->sort('order','ترتيب الظهور'); ?></td>
			<td><?php echo $this->Paginator->sort('path','الصورة'); ?></td>
            <td><?php echo __d('admin','Actions'); ?></td>
			
	</tr>
	<?php foreach ($albums as $attachment): ?>
	<tr>
		<td><?php echo h($attachment['Album']['id']); ?>&nbsp;</td>
		<td><?php echo $options[$attachment['Album']['type']] ?>&nbsp;</td>
		<td><?php echo h($attachment['Album']['name']); ?>&nbsp;</td>
        <td><?php echo h($attachment['Album']['order']); ?>&nbsp;</td>
        <td><?php
            if (0 == $attachment['Album']['type']) {
                echo $this->Html->link(
                    $this->Html->image('/img/albums/'.$attachment['Album']['path'][0].'/small_'.$attachment['Album']['path'][1],array('alt' => __d('admin','Load image'))),
                    array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true),
                    array('escape' => false)
                );  
            } else {
                echo $this->Html->link(' ',array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true),array('class' => 'icon-down actions green-hover','title' => __d('admin','download file')));
            }
        ?>&nbsp;</td>
        <td>
			 <?php echo $this->Form->postLink(' ', array('action' => 'delete', $attachment['Album']['id']),  array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $attachment['Album']['id'])); ?>
             <?php echo $this->Html->link('  ', array('action' => 'edit', $attachment['Album']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit'))); ?>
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