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

<div class="categories index">
	<h2>
        <?php 
            if(!isset($parentCategory)) {
                echo __d('admin','List Categories');
            } else {
                echo __d('admin','List Categories');
                foreach ($parentCategory as $cat) {
                    echo '::'.$cat['Category']['name'];
                }
            }    
        ?>
     </h2>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th width="5%"><?php echo $this->Paginator->sort('id'); ?></th>
			<th width="15%"><?php echo $this->Paginator->sort('name'); ?></th>
            <th width="5%"><?php echo $this->Paginator->sort('visible'); ?></th>
			<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php
	foreach ($categories as $category): ?>
	<tr>
		<td><?php echo h($category['Category']['id']); ?>&nbsp;</td>
		<td><?php 
            echo $this->Html->link($category['Category']['name'], array('action' => 'index', $category['Category']['id']),array('title' => __d('admin','show sub category')));
         ?>&nbsp;</td>
        <td><?php 
            if (1 == $category['Category']['visible']) {
                echo '<font color=green><b>'.__('yes').'</b></font>';
            } else {
                echo '<font color=red><b>'.__('no').'</b></font>';
            }      
        ?>&nbsp;</td> 
		<td class="actions">
            &nbsp;
            <div class="actions_container" style="display: none;">
             <?php
            if (0 == $category['Category']['visible']) {
               echo $this->Html->link(__d('admin','visible'), array('action' => 'toggle_visible', $category['Category']['id'])); 
            } else {
               echo $this->Html->link(__d('admin','hidden'), array('action' => 'toggle_visible', $category['Category']['id']));
            }           
            echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $category['Category']['id']));         
            echo $this->Html->link(__d('admin','show Products'), array('controller' => 'Products','action' => 'index', $category['Category']['id']));                           
            echo $this->Html->link(__d('admin','show sub category'), array('action' => 'index', $category['Category']['id']));                       
            echo $this->Html->link(__d('admin','Add Sub Category'), array('action' => 'add', $category['Category']['id']));                 
            echo $this->Html->link(__d('admin','Move Up'), array('action' => 'moveup', $category['Category']['id']));
            echo $this->Html->link(__d('admin','Move Down'), array('action' => 'movedown', $category['Category']['id']));
            echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $category['Category']['id']), null, __d('admin','Are you sure you want to delete # %s?', $category['Category']['id'])); 
             ?>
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
        
		<li><?php echo $this->Html->link(__d('admin','New Category'), array('action' => 'add',$parentID)); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index')); ?></li>
        <?php
            if(isset($parentCategory)){
                foreach ($parentCategory as $cat) {
                    echo '<li>'.$this->Html->link($cat['Category']['name'], array('action' => 'index',$cat['Category']['id'])).'</li>';
                }
            }
         ?>
		<br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
