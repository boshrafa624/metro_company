<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?>
        ||
        <span id="navbar-path-title"><?php echo __d('admin','New Album') ?></span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Album',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr'));
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
                echo $this->Form->input('discription_'.$lang['Language']['code'],array('label'=>__d('admin','discription_'.$lang['Language']['code']),'type' => 'textarea'));
            }
            echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>