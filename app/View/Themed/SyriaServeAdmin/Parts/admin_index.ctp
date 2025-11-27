<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php    
            if(!isset($parentPart)) {
                echo $this->Html->link(__d('admin','List Parts'), array('action' => 'index'));
            } else {
                echo $this->Html->link(__d('admin','List Parts'), array('action' => 'index'));
                foreach ($parentPart as $cat) {
                    echo '<span class="path-icon"></span>'.$this->Html->link($cat['Part']['name'], array('controller' => 'parts','action' => 'index',$cat['Part']['id']));
                }
            }        
        ?>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<div class="centering-container">
    <div class="centering-content">    
        <div style="text-align: center">
                <?php echo $this->Html->link(__d('admin','New Part'), array('action' => 'add',$parentID)); ?>
            <br/><br/>
        </div>  
	<p style="margin-bottom: 10px;">
	<?php
	echo $this->Paginator->counter(array(
	'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>
    <div class="clear"></div>   
	<table class="tbl-data"><tbody>
	<tr class="tbl-data-labels">
	   <td><?php echo $this->Paginator->sort('id','تس'); ?></td>
        <td><?php echo $this->Paginator->sort('name','اسم التصنيف'); ?></td>
        <td><?php echo $this->Paginator->sort('visible','حالة الظهور'); ?></td>
        <td><?php echo __('خيارات'); ?></td>
	</tr>
    <?php
	foreach ($parts as $part): ?>
	<tr>
		<td><?php echo h($part['Part']['id']); ?>&nbsp;</td>
		<td><?php 
            echo $this->Html->link($part['Part']['name'], array('action' => 'index', $part['Part']['id']),array('title' => __d('admin','show sub part')));
         ?>&nbsp;</td>
        <td><?php 
            if (1 == $part['Part']['visible']) {
                echo '<font color=green><b>'.__('yes').'</b></font>';
            } else {
                echo '<font color=red><b>'.__('no').'</b></font>';
            }      
        ?>&nbsp;</td> 
		<td>
        <?php
            if (0 == $part['Part']['visible']) {
               echo $this->Html->link(' ', array('action' => 'toggle_visible', $part['Part']['id']),array('class' => 'icon-camera actions green-hover','title' => __d('admin','visible'))); 
            } else {
               echo $this->Html->link('  ', array('action' => 'toggle_visible', $part['Part']['id']),array('class' => 'icon-camera actions red-hover','title' => __d('admin','hidden')));
            }           
            echo $this->Html->link('  ', array('action' => 'edit', $part['Part']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit')));         
            echo $this->Html->link('  ', array('controller' => 'Images','action' => 'index', $part['Part']['id']),array('class' => 'icon-doc-text actions green-hover','title' => __d('admin','show Images')));                           
            echo $this->Html->link(' ', array('action' => 'index', $part['Part']['id']),array('class' => 'icon-wrench actions green-hover','title' => __d('admin','show sub category')));                       
            echo $this->Html->link('  ', array('action' => 'add', $part['Part']['id']),array('class' => 'icon-plus actions green-hover','title' => __d('admin','Add Sub Part')));                 
            echo $this->Html->link(' ', array('action' => 'moveup', $part['Part']['id']),array('class' => 'icon-up-1 actions green-hover', 'title' => __d('admin','Move Up')));
            echo $this->Html->link(' ', array('action' => 'movedown', $part['Part']['id']),array('class' => 'icon-down actions green-hover', 'title' => __d('admin','Move Down')));
            echo $this->Form->postLink(' ', array('action' => 'delete', $part['Part']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $part['Part']['id'])); 
        ?>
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