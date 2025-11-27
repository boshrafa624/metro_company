<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?>
        ||
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Album',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('id');
            if (!empty($translate_data[Configure::read('Config.language')]['Album']['path'])) {
                echo $this->Html->image('/img/albums/'.$translate_data[Configure::read('Config.language')]['Album']['path'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Album']['path'][1]);
            }
            echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr','value'=>$translate_data[Configure::read('Config.language')]['Album']['url']));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Album']['order']));
            foreach ($allLanguages as $lang) {
                if (!empty($translate_data[$lang['Language']['code']]['Album']['name'])){
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Album']['name']));
                } else {
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value' => ''));
                }
                if (!empty($translate_data[$lang['Language']['code']]['Album']['discription'])){
                    echo $this->Form->input('discription_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','discription_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Album']['discription']));
                } else {
                    echo $this->Form->input('discription_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','discription_'.$lang['Language']['code']),'value' => ''));
                }
            }
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>