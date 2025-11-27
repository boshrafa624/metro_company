<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('áæÍÉ ÇáÊÍßã',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','Admin Edit Product'); ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Product',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
    		echo $this->Form->input('id');
            echo $this->Form->input('category_id',array('selected'=>$translate_data[Configure::read('Config.language')]['Product']['category_id']));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']),'value' => $translate_data[$lang['Language']['code']]['Product']['name'])); 
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor','value' => $translate_data[$lang['Language']['code']]['Product']['description']));
        	?>
        <?php } ?>
        <?php
            echo $this->Form->input('code',array('value'=>$translate_data[Configure::read('Config.language')]['Product']['code']));
    		echo $this->Form->input('active',array('checked'=>$translate_data[Configure::read('Config.language')]['Product']['active']));
    		echo $this->Form->input('visibility',array('options' => $roles,'empty' => __d('admin','-- Please Select --'),'value'=>$translate_data[Configure::read('Config.language')]['Product']['visibility']));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>