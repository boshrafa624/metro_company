<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">إضافة نشاط جديد</span>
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
            if (isset($categoryId) && !is_null($categoryId)) {
                echo $this->Form->input('category_id',array('value' => $categoryId)); 
            } else {
                echo $this->Form->input('category_id'); 
            }  
            echo $this->Form->input('code',array('label' => 'كود يوتيوب'));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']))); 
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor'));
        	?>
        <?php } ?>
        <?php
        echo $this->Form->input('Attachment.0.path',array('type' => 'file','label' => 'صورة اساسية'));
        for($i = 1;$i<= 9;$i++){
            echo $this->Form->input('Attachment.'.$i.'.path',array('label'=>__('صورة إضافية ').$i,'type' => 'file'));
        }
		//echo $this->Form->input('visibility',array('options' => $roles,'empty' => __d('admin','-- Please Select --')));
        echo $this->Form->input('active');
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>