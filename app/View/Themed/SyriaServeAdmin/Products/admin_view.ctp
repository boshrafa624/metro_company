<?php 
$options = array(
        0 => __d('admin','image'),
        1 => __d('admin','vedio file'),
        2 => __d('admin','sound file'),
        3 => __d('admin','swf file'),
        4 => __d('admin','zip file'),
        5 => __d('admin','pdf file')
    );
?>
<div class="products view">
<h2><?php echo __d('admin','View Product: ').h($product['Product']['name']); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($product['Product']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($product['Product']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Code'); ?></dt>
		<dd>
			<?php echo h($product['Product']['code']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Category'); ?></dt>
		<dd>
			<?php echo $this->Html->link($product['Category']['name'], array('controller' => 'Products', 'action' => 'index', $product['Category']['id'])); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($product['Product']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Updated'); ?></dt>
		<dd>
			<?php echo h($product['Product']['modified']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Active'); ?></dt>
		<dd>
			<?php if(!$product['Product']['active']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';} ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Visibility'); ?></dt>
		<dd>
			<?php if (0 == $product['Product']['visibility']) {
                echo '<font color=green><b>'.Configure::read('GlobalSettings.roles.'.$product['Product']['visibility']).'</b></font>';
            } else {
                echo '<font color=red><b>'.Configure::read('GlobalSettings.roles.'.$product['Product']['visibility']).'</b></font>';
            }   ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','Edit Product'), array('action' => 'edit', $product['Product']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $product['Product']['id']), null, __d('admin','Are you sure you want to delete # %s?', $product['Product']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New Product'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'categories', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
        <br />
        <li><?php echo $this->Html->link(__d('admin','New Attachment For Product: ').$product['Product']['name'], array('controller' => 'Attachments','action' => 'add',$product['Product']['id'])); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Products For Category: ').$product['Category']['name'], array('controller' => 'products', 'action' => 'index',$product['Category']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__d('admin','New Product For Category: ').$product['Category']['name'], array('controller' => 'products', 'action' => 'add',$product['Category']['id'])); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __d('admin','Related Attachments'); ?></h3>
	<?php if (!empty($product['Attachment'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Type'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('Path'); ?></th>
		<th class="actions"><?php echo __d('admin','Actions'); ?></th>
	</tr>
	<?php foreach ($attachments as $attachment): ?>
		<tr>
			<td><?php echo h($attachment['Attachment']['id']); ?>&nbsp;</td>
    		<td><?php echo $options[$attachment['Attachment']['type']] ?>&nbsp;</td>
    		<td><?php echo h($attachment['Attachment']['name']); ?>&nbsp;</td>
    		<td><?php
                if (0 == $attachment['Attachment']['type']) {
                    echo $this->Html->link(
                        $this->Html->image('/img/attachments/'.$attachment['Attachment']['path'][0].'/small_'.$attachment['Attachment']['path'][1],array('alt' => __('Load image'))),
                        array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true),
                        array('escape' => false)
                    );  
                } else {
                    echo $this->Html->link(__('download file'),array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true));
                }
                ?>&nbsp;</td>
    		<td class="actions">
    			<?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $attachment['Attachment']['id']), null, __d('admin','Are you sure you want to delete # %s?', $attachment['Attachment']['id'])); ?>
    		</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__d('admin','New Attachment For Product: ').$product['Product']['name'], array('controller' => 'Attachments','action' => 'add',$product['Product']['id'])); ?></li>
    		<li><?php echo $this->Html->link(__d('admin','List Products For Category: ').$product['Category']['name'], array('controller' => 'products', 'action' => 'index',$product['Category']['id'])); ?> </li>
    		<li><?php echo $this->Html->link(__d('admin','New Product For Category: ').$product['Category']['name'], array('controller' => 'products', 'action' => 'add',$product['Category']['id'])); ?> </li>
		</ul>
	</div>
</div>
