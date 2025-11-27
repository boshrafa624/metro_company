<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Advertises'), array('controller'=>'Advertises','action' => 'index')); ?>
        ||
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Advertise',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('id');
            echo $this->Form->input('slug',array('value'=>$translate_data[Configure::read('Config.language')]['Advertise']['slug']));
            foreach ($allLanguages as $lang) {
                if (!empty($translate_data[$lang['Language']['code']]['Advertise']['name'])){
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Advertise']['name']));
                } else {
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>''));
                }
                if (!empty($translate_data[$lang['Language']['code']]['Advertise']['description'])){
                     echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Advertise']['description'],'type'=>'textarea','class' => 'ckeditor'));
                } else {
                     echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>'','type'=>'textarea','class' => 'ckeditor'));
                }   
            }    		
    		echo $this->Form->input('keywords',array('value'=>$translate_data[Configure::read('Config.language')]['Advertise']['keywords']));
            if (!empty($translate_data[Configure::read('Config.language')]['Advertise']['image'])) {
                echo $this->Html->image('/img/advertises/'.$translate_data[Configure::read('Config.language')]['Advertise']['image'][0].'/'.$translate_data[Configure::read('Config.language')]['Advertise']['image'][1]);
            }
            echo $this->Form->input('image',array('type'=>'file'));           
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>