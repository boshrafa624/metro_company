<div class="products index">
	<h2><?php echo $title_for_layout; ?></h2>
    <hr />
    <?php echo $this->Form->create('Product'); ?>
    	<fieldset style="margin: 0;border: 0;padding: 0;">
    	<?php
    		echo $this->Form->input('Product.search_name',array('label' => __d('admin','search for code or id Product')));
    	?>
    	</fieldset>
    <?php echo $this->Form->end(array('label' => __('Search'),'div' =>array('style' => 'margin-top:0;padding-top:0'))); ?>
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('code'); ?></th>
			<th><?php echo $this->Paginator->sort('category_id'); ?></th>
			
			<th><?php echo $this->Paginator->sort('active'); ?></th>
			<th><?php echo $this->Paginator->sort('visibility'); ?></th>
            <th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified',__('Updated')); ?></th>
			<th class="actions"><?php echo __d('admin','Actions'); ?></th>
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
		<td class="actions">
			<?php echo $this->Html->link(__d('admin','View'), array('action' => 'view', $product['Product']['id'])); ?>
			<?php echo $this->Html->link(__d('admin','Edit'), array('action' => 'edit', $product['Product']['id'])); ?>
            <?php echo $this->Html->link(__d('admin','Show Attachments'), array('controller' => 'Attachments','action' => 'index', $product['Product']['id'])); ?>
            <?php if($product['Product']['active']){  ?>
                <?php echo $this->Html->link(__d('admin','unactive'), array('action' => 'toggle_active', $product['Product']['id'])); ?>
            <?php }else{
                 echo $this->Html->link(__d('admin','active'), array('action' => 'toggle_active', $product['Product']['id'])); 
               }?>
			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $product['Product']['id']), null, __('Are you sure you want to delete # %s?', $product['Product']['id'])); ?>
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
		<li><?php
            if (isset($curr_category)) {
                echo $this->Html->link(__d('admin','Add Product to Category: ').$curr_category['Category']['name'], array('action' => 'add',$curr_category['Category']['id'])).'</li>';
                echo '<li>'.$this->Html->link(__d('admin','Show Category: ').$curr_category['Category']['name'], array('controller' => 'Categories','action' => 'index',$curr_category['Category']['id']));
            } else {
                echo $this->Html->link(__d('admin','New Product'), array('action' => 'add'));
            }
        ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?></li>
		<br />
        <?php echo $this->element('admin/main_menu') ?>
		
	</ul>
</div>
