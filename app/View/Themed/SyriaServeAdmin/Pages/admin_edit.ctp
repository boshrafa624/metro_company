<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?>
        ||
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Page',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('id');
            echo $this->Form->input('slug',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['slug']));
            foreach ($allLanguages as $lang) {
                if (!empty($translate_data[$lang['Language']['code']]['Page']['name'])){
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['name']));
                } else {
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>''));
                }
                if (!empty($translate_data[$lang['Language']['code']]['Page']['description'])){
                     echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['description'],'type'=>'textarea','class' => 'ckeditor'));
                } else {
                     echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>'','type'=>'textarea','class' => 'ckeditor'));
                }   
            }
    		echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','value'=>$translate_data[Configure::read('Config.language')]['Page']['url']));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Page']['order']));
    		echo $this->Form->input('keywords',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['keywords']));
            if (!empty($translate_data[Configure::read('Config.language')]['Page']['image'])) {
                echo $this->Html->image('/img/pages/'.$translate_data[Configure::read('Config.language')]['Page']['image'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Page']['image'][1]);
            }
            echo $this->Form->input('image',array('type'=>'file'));
            if (!empty($translate_data[Configure::read('Config.language')]['Page']['cover'])) {
                echo $this->Html->image('/img/pages/'.$translate_data[Configure::read('Config.language')]['Page']['cover'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Page']['cover'][1]);
            }
            echo $this->Form->input('cover',array('type'=>'file'));
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>