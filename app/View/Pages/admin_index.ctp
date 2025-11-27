<?php 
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
<div class="pages index">
	<h2><?php echo __d('admin','List Fixed Pages'); ?></h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('slug'); ?></th>
            <th><?php echo $this->Paginator->sort('in_menu'); ?></th>
            <th><?php echo $this->Paginator->sort('in_side_menu'); ?></th>
			<th class="actions" width="210px"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php
	foreach ($pages as $page): ?>
	<tr>
		<td><?php echo h($page['Page']['id']); ?>&nbsp;</td>
		<td><?php echo h($page['Page']['name']); ?>&nbsp;</td>
		<td><?php echo h($page['Page']['slug']); ?>&nbsp;</td>
        <td><?php if(!$page['Page']['in_menu']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
        <td><?php if(!$page['Page']['in_side_menu']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
		<td class="actions">
            <div class="actions_container" style="display: none;">
                <?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $page['Page']['id'])); ?>
    			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $page['Page']['id']), null, __d('admin','Are you sure you want to delete # %s?', $page['Page']['id'])); ?>
                <?php if (!$page['Page']['in_menu']) {
                    echo $this->Html->link(__d('admin','Insert In Menu'), array('action' => 'toggle_show_in_menu', $page['Page']['id'],'in_menu')); 
                } else {
                    echo $this->Html->link(__d('admin','Delete From Menu'), array('action' => 'toggle_show_in_menu', $page['Page']['id'],'in_menu'));
                } ?>
                <?php if (!$page['Page']['in_side_menu']) {
                    echo $this->Html->link(__d('admin','Insert In Side Menu'), array('action' => 'toggle_show_in_menu', $page['Page']['id'],'in_side_menu')); 
                } else {
                    echo $this->Html->link(__d('admin','Delete From Side Menu'), array('action' => 'toggle_show_in_menu', $page['Page']['id'],'in_side_menu'));
                } ?>
            </div>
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
		<li><?php echo $this->Html->link(__d('admin','New Page'), array('action' => 'add')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
