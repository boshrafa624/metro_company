<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','New Album') ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Album',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
    		echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr'));
    	?>
        <?php foreach ($allLanguages as $lang) {  ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
                echo $this->Form->input('discription_'.$lang['Language']['code'],array('label'=>__d('admin','discription_'.$lang['Language']['code']),'type' => 'textarea'));
        	?>
        <?php } ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>