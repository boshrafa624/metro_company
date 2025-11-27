<h2><?php echo __d('admin','List Settings');?></h2>
<div style="text-align: center">
    <?php echo $this->Html->link(__d('admin','Core Settings'), array('action' => 'edit_all','core')); ?> |
    <?php echo $this->Html->link(__d('admin','Social Url Settings'), array('action' => 'edit_all','social')); ?> |
    <?php echo $this->Html->link(__d('admin','Category Settings'), array('action' => 'edit_all','category')); ?> | 
    <?php echo $this->Html->link(__d('admin','Page Settings'), array('action' => 'edit_all','page')); ?> |
    <?php echo $this->Html->link(__d('admin','الإعدادات المتعلقة بالتصويتات'), array('action' => 'edit_all','poll')); ?>
    <br/><br/>
</div>

<div class="centering-container">
    <div class="centering-content">      
    <?php if(Configure::read('debug') >= 2) : ?> 
    <p style="margin-bottom: 10px;">
	<?php
	echo $this->Paginator->counter(array(
	'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>
    <div class="clear"></div>   
	<table class="tbl-data"><tbody>
	<tr class="tbl-data-labels">
			<td><?php echo $this->Paginator->sort('id');?></td>
			<td><?php echo $this->Paginator->sort('type');?></td>
            <td><?php echo $this->Paginator->sort('is_hidden');?></td>
			<td><?php echo $this->Paginator->sort('key');?></td>
			<td><?php echo $this->Paginator->sort('value_actual');?></td>
            <td><?php echo __d('admin','Actions');?></td>
			
	</tr>
	<?php
	$i = 0;
	foreach ($settings as $setting):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td width="20"><?php echo $setting['Setting']['id']; ?>&nbsp;</td>
		<td class="tbl-data-item"><?php echo __d('admin',$setting['Setting']['type']); ?>&nbsp;</td>
        <td><?php if(!$setting['Setting']['is_hidden']){echo '<font color=green><b>'.__('no').'</b></font>';}else{echo '<font color=red><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
		<td><?php echo $setting['Setting']['key']; ?>&nbsp;</td>
		<td><?php echo $setting['Setting']['value_actual']; ?>&nbsp;</td>
        <td>
			<?php echo $this->Html->link("تعديل", array('action' => 'edit', $setting['Setting']['id']),array('class' => 'icon-edit actions green-hover')); ?>
            <?php echo $this->Form->postLink("حذف", array('action' => 'delete', $setting['Setting']['id']), array('class' => 'icon-cancel actions red-hover'), __('هل أنت متأكد من أنك تريد حذف السجل رقم  # %s?', $setting['Setting']['id'])); ?>
             <?php
            if (1 == $setting['Setting']['is_hidden']) {
               echo $this->Html->link(__d('admin','visible'), array('action' => 'toggle_visible', $setting['Setting']['id'])); 
            } else {
               echo $this->Html->link(__d('admin','hidden'), array('action' => 'toggle_visible', $setting['Setting']['id']));
            }
            ?>
		</td>
	</tr>
    <?php endforeach; ?>
    </tbody>
	</table>

    <div class="clear"></div>
    <br /><br />
	<div class="paging">
	<?php
		echo $this->Paginator->prev('  < ' . __('previous'), array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => '     '));
		echo $this->Paginator->next(__('next') . ' >  ', array(), null, array('class' => 'next disabled'));
	?>
	</div>
    <?php endif; ?>
</div></div>
