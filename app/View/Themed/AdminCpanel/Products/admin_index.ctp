<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"> <?php echo __d('admin','New Product'); ?></span>     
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
        <?php
            if (isset($curr_category)) {
                echo $this->Html->link(__d('admin','Add Product to Category: ').$curr_category['Category']['name'], array('action' => 'add',$curr_category['Category']['id']));
            } else {
                echo $this->Html->link(__d('admin','New Product'), array('action' => 'add'));
            }
        ?>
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
	    <td><?php echo $this->Paginator->sort('id'); ?></td>
		<td><?php echo $this->Paginator->sort('name'); ?></td>
		<td><?php echo $this->Paginator->sort('code'); ?></td>
		<td><?php echo $this->Paginator->sort('category_id'); ?></td>
		
		<td><?php echo $this->Paginator->sort('active'); ?></td>
		<td><?php echo $this->Paginator->sort('visibility'); ?></td>
        <td><?php echo $this->Paginator->sort('created'); ?></td>
		<td><?php echo $this->Paginator->sort('modified',__('Updated')); ?></td>
		<td><?php echo __d('admin','Actions'); ?></td>
	</tr>
<?php foreach ($products as $product): ?>
	<tr>
		<td><?php echo h($product['Product']['id']); ?>&nbsp;</td>
		<td><?php echo h($product['Product']['name']); ?>&nbsp;</td>
		<td><?php echo h($product['Product']['code']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($product['Category']['name'], array('controller' => 'categories', 'action' => 'index', $product['Category']['id'])); ?>
		</td>
		<td><?php if(!$product['Product']['active']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
		<td><?php 
            if (0 == $product['Product']['visibility']) {
                echo '<font color=green><b>'.$roles[$product['Product']['visibility']].'</b></font>';
            } else {
                echo '<font color=red><b>'.$roles[$product['Product']['visibility']].'</b></font>';
            }      
        ?>&nbsp;</td>
        <td><?php
            $date_show = new DateTime($product['Product']['created']); 
            echo $date_show->format(Configure::read('GlobalSettings.core_date_format_ymd')); ?>&nbsp;</td>
		<td><?php
            $date_show = new DateTime($product['Product']['modified']);  
            echo $date_show->format(Configure::read('GlobalSettings.core_date_format_ymd')); ?>&nbsp;</td>
		<td>
			<?php //echo $this->Html->link(' ', array('action' => 'view', $product['Product']['id']),array('class' => 'icon-camera actions green-hover','title' => __d('admin','View'))); ?>
			<?php echo $this->Html->link(' ', array('action' => 'edit', $product['Product']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit'))); ?>
            <?php echo $this->Html->link(__d('admin','Show Attachments'), array('controller' => 'Attachments','action' => 'index', $product['Product']['id'])); ?>
            <?php if($product['Product']['active']){  ?>
                <?php echo $this->Html->link(__d('admin','unactive'), array('action' => 'toggle_active', $product['Product']['id'])); ?>
            <?php }else{
                 echo $this->Html->link(__d('admin','active'), array('action' => 'toggle_active', $product['Product']['id'])); 
               }?>
			<?php echo $this->Form->postLink(' ', array('action' => 'delete', $product['Product']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $product['Product']['id'])); ?>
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