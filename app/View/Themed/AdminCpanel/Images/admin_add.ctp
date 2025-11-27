<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('áæÍÉ ÇáÊÍßã',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'parts', 'action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','Add New Image for Part: ').$currentPart['Part']['name']; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Image',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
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
		echo $this->Form->input('type',array('type' => 'hidden','value' => '0'));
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
</tbody></table></div>