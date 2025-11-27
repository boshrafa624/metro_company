<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?>
        ||
        <span id="navbar-path-title">إضافة صفحة جديدة</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Page',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('slug'); 
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']))); 
                echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor'));
            }
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text'));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value' => 1));
    		echo $this->Form->input('keywords');
    		echo $this->Form->input('image',array('type'=>'file'));
            echo $this->Form->input('cover',array('type'=>'file'));
            echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>