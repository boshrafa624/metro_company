<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php 
            if(!isset($parentCategory)) {
                echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index'));
            } else {
                echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index'));
                foreach ($parentCategory as $node) {
                    echo '<span class="path-icon"></span>'.$this->Html->link($node['Category']['name'], array('controller' => 'categories','action' => 'index',$node['Category']['id']));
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
                <?php echo $this->Html->link(__d('admin','New Category'), array('action' => 'add',$parentID)); ?>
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
	<?php foreach ($categories as $category): ?>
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
		<td>
        <?php
            if (0 == $category['Category']['visible']) {
               echo $this->Html->link(' ', array('action' => 'toggle_visible', $category['Category']['id']),array('class' => 'icon-camera actions green-hover','title' => __d('admin','visible'))); 
            } else {
               echo $this->Html->link('  ', array('action' => 'toggle_visible', $category['Category']['id']),array('class' => 'icon-camera actions red-hover','title' => __d('admin','hidden')));
            }           
            echo $this->Html->link('  ', array('action' => 'edit', $category['Category']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit')));         
            echo $this->Html->link('  ', array('controller' => 'Products','action' => 'index', $category['Category']['id']),array('class' => 'icon-doc-text actions green-hover','title' => __d('admin','show Products')));                           
            echo $this->Html->link(' ', array('action' => 'index', $category['Category']['id']),array('class' => 'icon-wrench actions green-hover','title' => __d('admin','show sub category')));                       
            echo $this->Html->link('  ', array('action' => 'add', $category['Category']['id']),array('class' => 'icon-plus actions green-hover','title' => __d('admin','Add Sub Category')));                 
            echo $this->Html->link(' ', array('action' => 'moveup', $category['Category']['id']),array('class' => 'icon-up-1 actions green-hover', 'title' => __d('admin','Move Up')));
            echo $this->Html->link(' ', array('action' => 'movedown', $category['Category']['id']),array('class' => 'icon-down actions green-hover', 'title' => __d('admin','Move Down')));
            echo $this->Form->postLink(' ', array('action' => 'delete', $category['Category']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $category['Category']['id'])); 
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