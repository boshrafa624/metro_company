<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','Admin Add Category'); ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Category',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value' => $parentID)); ?>
            <?php foreach ($allLanguages as $lang) {  ?>
        		<?php
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
            	?>
            <?php } ?>
        <?php
            if (Configure::read('GlobalSettings.category_allow_upload_img')) {
                echo $this->Form->input('image',array('type'=>'file'));
            }
            echo $this->Form->input('visible',array('checked' => true));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>