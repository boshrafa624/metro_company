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
        <?php echo $this->Html->link(__d('admin','List Pages'), array('controller' => 'pages', 'action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','List Images for Page: ').$currentPage['Page']['name']; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<h2 style="margin:10px;color: blue;font-size: 16px;">إضافة صورة جديدة لـ  : <?php echo $currentPage['Page']['name']; ?></h2>
    <?php echo $this->Form->create('Pimage',array('type'=>'file','url' => array('controller' => 'Pimages','action' => 'add',$currentPage['Page']['id']),'inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio'),
        );
		echo $this->Form->hi('type',array('value' => '0','type' => 'hidden'));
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
	<?php foreach ($pimages as $image): ?>
	<tr>
		<td><?php echo h($image['Pimage']['id']); ?>&nbsp;</td>
		<td><?php if(empty($image['Pimage']['vedio_url'])) { echo $options[0]; } else {echo $options[1]; }  ?>&nbsp;</td>
		<td><?php echo h($image['Pimage']['name']); ?>&nbsp;</td>
		<td><?php
            if (0 == $image['Pimage']['type']) {
                echo $this->Html->link(
                    $this->Html->image('/img/pimages/'.$image['Pimage']['path'][0].'/small_'.$image['Pimage']['path'][1],array('alt' => __('Load image'))),
                    array('controller' => 'Pimages','action' => 'download',$image['Pimage']['id'],'admin' => true),
                    array('escape' => false)
                );  
            } else {
                echo $this->Html->link(__('download file'),array('controller' => 'Pimages','action' => 'download',$image['Pimage']['id'],'admin' => true));
            }
            ?>&nbsp;</td>
		<td>
            <?php echo $this->Html->link(' ', array('action' => 'edit', $image['Pimage']['id']),array('class' => 'icon-edit actions green-hover')); ?>
			<?php echo $this->Form->postLink(' ', array('action' => 'delete', $image['Pimage']['id']),  array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $image['Pimage']['id'])); ?>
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