<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
        ||
        <span id="navbar-path-title"><?php echo __d('admin','Admin Edit Product'); ?></span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Product',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('id');
            echo $this->Form->input('category_id',array('selected'=>$translate_data[Configure::read('Config.language')]['Product']['category_id']));
            echo $this->Form->input('code',array('type' => 'text','value'=>$translate_data[Configure::read('Config.language')]['Product']['code']));
            echo $this->Form->input('g_price',array('label' => 'سعر المفرق $','value'=>$translate_data[Configure::read('Config.language')]['Product']['g_price']));
            echo $this->Form->input('s_price',array('label' => 'سعر الجملة $','value'=>$translate_data[Configure::read('Config.language')]['Product']['s_price']));
            //echo $this->Form->input('ordering',array('label' => 'اولوية الترتيب','value'=>$translate_data[Configure::read('Config.language')]['Product']['ordering']));
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']),'value' => $translate_data[$lang['Language']['code']]['Product']['name'])); 
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor','value' => $translate_data[$lang['Language']['code']]['Product']['description']));
            }
    		echo $this->Form->input('active',array('checked'=>$translate_data[Configure::read('Config.language')]['Product']['active']));
    		echo $this->Form->input('visibility',array('label' => 'مباع','value'=>$translate_data[Configure::read('Config.language')]['Product']['visibility']));
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>