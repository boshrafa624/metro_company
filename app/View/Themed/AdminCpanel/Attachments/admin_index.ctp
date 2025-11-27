<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'Products','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">قائمة مرفقات النشاط <?php echo $currentProduct['Product']['name']; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<h2 style="margin:10px;color: blue;font-size: 16px;">إضافة مرفق جديد للنشاط : <?php echo $currentProduct['Product']['name']; ?></h2>
<?php echo $this->Form->create('Attachment',array('type'=>'file','url' => array('controller' => 'Attachments','action' => 'add',$currentProduct['Product']['id']),'inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio file'),
            2 => __d('admin','sound file'),
            3 => __d('admin','swf file'),
            4 => __d('admin','zip file'),
            5 => __d('admin','pdf file')
        );
		echo $this->Form->input('type',array('options' => $options));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
        	?>
        <?php } ?>
        <?php
            echo $this->Form->input('path',array('type' => 'file'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table>
<div style="clear: both;"></div>

<div class="centering-container">
    <div class="centering-content">  
    <h2 style="margin: 20px 10px;color: blue;font-size: 16px;">قائمة مرفقات النشاط: <?php echo $currentProduct['Product']['name']; ?></h2>    
	<table class="tbl-data" style="width: 98%;"><tbody>
	<tr class="tbl-data-labels">
			<td><?php echo $this->Paginator->sort('id'); ?></td>
            <td><?php echo $this->Paginator->sort('type'); ?></td>
			<td><?php echo $this->Paginator->sort('name'); ?></td>
			<td><?php echo $this->Paginator->sort('path'); ?></td>
            <td><?php echo $this->Paginator->sort('is_main','أساسية'); ?></td>
			<td width="210px"><?php echo __d('admin','Actions'); ?></td>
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
        <td><?php 
            if (1 == $attachment['Attachment']['is_main']) {
                echo '<font color=green><b>'.__('yes').'</b></font>';
            } else {
                echo '<font color=red><b>'.__('no').'</b></font>';
            }      
        ?>&nbsp;</td>
		<td>
			<?php 
            echo $this->Html->link('تعيين كصورة أساسية', array('action' => 'setmain', $attachment['Attachment']['id']),array('title' => __d('admin','تعيين كصورة أساسية')))." | ";
            echo $this->Form->postLink(' ', array('action' => 'delete', $attachment['Attachment']['id']),  array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $attachment['Attachment']['id'])); ?>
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