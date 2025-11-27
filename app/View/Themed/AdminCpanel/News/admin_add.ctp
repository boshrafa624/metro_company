<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List News'), array('controller' => 'news','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','New News'); ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php //echo $this->Session->flash(); ?>
<?php echo $this->Form->create('News',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php echo $this->Form->input('slug'); ?>
        <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'type'=>'textarea','class' => 'ckeditor'));
        	?>
        <?php } ?>
        <?php
            echo $this->Form->input('keywords');
  		    echo $this->Form->input('image',array('type'=>'file'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>