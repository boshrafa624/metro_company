<?php
$options = array(
    0 => __d('admin','image'),
    1 => __d('admin','vedio'),
);
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'parts', 'action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','List Images for Part: ').$currentPart['Part']['name']; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<h2 style="margin:10px;color: blue;font-size: 16px;">إضافة صورة جديدة للألبوم : <?php echo $currentPart['Part']['name']; ?></h2>
    <?php echo $this->Form->create('Image',array('type'=>'file','url' => array('controller' => 'Images','action' => 'add',$currentPart['Part']['id']),'inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio'),
        );

		echo $this->Form->input('type',array('type' => 'hidden','value' => '0'));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
        	?>
        <?php } ?>
        <?php
            echo $this->Form->input('path',array('type' => 'file','before' => '<tr id="pathUrl"><td>','between' => '</td><td>','after' => '</td></tr>')); ?>    
        <?php
            echo $this->Form->input('vedio_url',array('before' => '<tr id="vedioUrl"><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table>
<div style="clear: both;"></div>

<div class="centering-container">
    <div class="centering-content">       
	<table class="tbl-data" style="width: 98%;"><tbody>
	<tr class="tbl-data-labels">
			<td><?php echo $this->Paginator->sort('id'); ?></td>
            <td><?php echo $this->Paginator->sort('type'); ?></td>
			<td><?php echo $this->Paginator->sort('name'); ?></td>
			<td><?php echo $this->Paginator->sort('path'); ?></td>
			<td width="210px"><?php echo __d('admin','Actions'); ?></td>
	</tr>
	<?php foreach ($images as $image): ?>
	<tr>
		<td><?php echo h($image['Image']['id']); ?>&nbsp;</td>
		<td><?php if(empty($image['Image']['vedio_url'])) { echo $options[0]; } else {echo $options[1]; }  ?>&nbsp;</td>
		<td><?php echo h($image['Image']['name']); ?>&nbsp;</td>
		<td><?php
            if (0 == $image['Image']['type']) {
                echo $this->Html->link(
                    $this->Html->image('/img/images/'.$image['Image']['path'][0].'/small_'.$image['Image']['path'][1],array('alt' => __('Load image'))),
                    array('controller' => 'Images','action' => 'download',$image['Image']['id'],'admin' => true),
                    array('escape' => false)
                );  
            } else {
                echo $this->Html->link(__('download file'),array('controller' => 'Images','action' => 'download',$image['Image']['id'],'admin' => true));
            }
            ?>&nbsp;</td>
		<td>
			<?php echo $this->Form->postLink(' ', array('action' => 'delete', $image['Image']['id']),  array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $image['Image']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</tbody></table>
    <p style="margin-bottom: 10px;">
	<?php
	echo $this->Paginator->counter(array(
	'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	));
	?>	</p>
    <div class="clear"></div>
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