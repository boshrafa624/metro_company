


<div class="settings index">
	<h2><?php echo __d('admin','List Settings');?></h2>
        <h4><?php echo $this->Html->link(__d('admin','Core Settings'), array('action' => 'edit_all','core')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Social Url Settings'), array('action' => 'edit_all','social')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Category Settings'), array('action' => 'edit_all','category')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','News Settings'), array('action' => 'edit_all','news')); ?></h4>
         <h4><?php echo $this->Html->link(__d('admin','Advertise Settings'), array('action' => 'edit_all','advertise')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Attachment Settings'), array('action' => 'edit_all','attachment')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Album Settings'), array('action' => 'edit_all','album')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Page Settings'), array('action' => 'edit_all','page')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Product Settings'), array('action' => 'edit_all','product')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Part Settings'), array('action' => 'edit_all','part')); ?></h4>
        <h4><?php echo $this->Html->link(__d('admin','Image Settings'), array('action' => 'edit_all','image')); ?></h4>
    <?php if(Configure::read('debug') >= 2) : ?>    
    <?php
    //echo $this->Html->css('ui/jquery.ui.all',array('inline' => false));
        echo $this->Html->script(array('jquery-1.9.0.min'),array('inline' => false));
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
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id');?></th>
			<th><?php echo $this->Paginator->sort('type');?></th>
            <th class="actions" width="150px"><?php echo __d('admin','Actions');?></th>
            <th><?php echo $this->Paginator->sort('is_hidden');?></th>
			<th><?php echo $this->Paginator->sort('key');?></th>
			<th><?php echo $this->Paginator->sort('value_actual');?></th>
			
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
		<td><?php echo $setting['Setting']['id']; ?>&nbsp;</td>
		<td><?php echo __d('admin',$setting['Setting']['type']); ?>&nbsp;</td>
        <td class="actions">
            <div class="actions_container" style="display: none;">
			<?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $setting['Setting']['id'])); ?>
            <?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $setting['Setting']['id']), null, __('هل أنت متأكد من أنك تريد حذف السجل رقم  # %s?', $setting['Setting']['id'])); ?>
             <?php
            if (1 == $setting['Setting']['is_hidden']) {
               echo $this->Html->link(__d('admin','visible'), array('action' => 'toggle_visible', $setting['Setting']['id'])); 
            } else {
               echo $this->Html->link(__d('admin','hidden'), array('action' => 'toggle_visible', $setting['Setting']['id']));
            }
            ?>
            </div>
		</td>
        <td><?php if(!$setting['Setting']['is_hidden']){echo '<font color=green><b>'.__('no').'</b></font>';}else{echo '<font color=red><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
		<td><?php echo $setting['Setting']['key']; ?>&nbsp;</td>
		<td><?php echo $setting['Setting']['value_actual']; ?>&nbsp;</td>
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
    <?php endif; ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions');?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','New Setting'), array('action' => 'add')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','Edit All Settings'), array('action' => 'edit_all')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
