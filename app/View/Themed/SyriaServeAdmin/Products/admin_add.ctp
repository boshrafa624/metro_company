<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
        ||
        <span id="navbar-path-title"><?php echo __d('admin','New Product'); ?></span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Product',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            if (isset($categoryId) && !is_null($categoryId)) {
                echo $this->Form->input('category_id',array('value' => $categoryId)); 
            } else {
                echo $this->Form->input('category_id'); 
            }  
            echo $this->Form->input('code',array('label' => 'الكود','type' => 'text'));
            echo $this->Form->input('g_price',array('label' => 'سعر المفرق $'));
            echo $this->Form->input('s_price',array('label' => 'سعر الجملة $'));
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']))); 
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor'));
            }
            //echo $this->Form->input('ordering',array('label' => 'اولوية الترتيب','value' => 0));
            echo $this->Form->input('Attachment.0.path',array('type' => 'file','label' => 'صورة اساسية'));
            for($i = 1;$i<= 9;$i++){
                echo $this->Form->input('Attachment.'.$i.'.path',array('label'=>__('صورة إضافية ').$i,'type' => 'file'));
            }
            
            echo $this->Form->input('active');
            echo $this->Form->input('visibility',array('label' => 'مباع'));
            echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>