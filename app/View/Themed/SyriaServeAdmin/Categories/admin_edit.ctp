<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?>
        ||
        <span id="navbar-path-title"><?php echo __d('admin','Admin Edit Category'); ?></span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Category',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('id',array('value'=>$data[Configure::read('Config.language')]['Category']['id']));
            echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value'=>$data[Configure::read('Config.language')]['Category']['parent_id']));
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$data[$lang['Language']['code']]['Category']['name']));
            }
            if (!empty($data[Configure::read('Config.language')]['Category']['image'])) {
                echo $this->Html->image('/img/categories/'.$data[Configure::read('Config.language')]['Category']['image'][0].'/medium_'.$data[Configure::read('Config.language')]['Category']['image'][1]);
                echo $this->Html->link('حذف الصورة الاساسسية', array('action' => 'deleteimage','image' ,$data[Configure::read('Config.language')]['Category']['id']), array('title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', "الصورة"))." | "; 
            }
            echo $this->Form->input('image',array('type'=>'file','label'=>__d('admin','الصورة الاساسية')));
            if (!empty($data[Configure::read('Config.language')]['Category']['cover'])) {
                echo $this->Html->image('/img/categories/'.$data[Configure::read('Config.language')]['Category']['cover'][0].'/medium_'.$data[Configure::read('Config.language')]['Category']['cover'][1]);
                echo $this->Html->link('حذف الترويسة', array('action' => 'deleteimage','cover' ,$data[Configure::read('Config.language')]['Category']['id']), array('title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', "الترويسة"))." | ";
            }
            echo $this->Form->input('cover',array('type'=>'file','label'=>__d('admin','الترويسة')));
            if (!empty($data[Configure::read('Config.language')]['Category']['icone'])) {
                echo $this->Html->image('/img/categories/'.$data[Configure::read('Config.language')]['Category']['icone'][0].'/'.$data[Configure::read('Config.language')]['Category']['icone'][1]);
                echo $this->Html->link('حذف الايقونة', array('action' => 'deleteimage','icone' ,$data[Configure::read('Config.language')]['Category']['id']), array('title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', "الايقونة"))." | ";
            }
            echo $this->Form->input('icone',array('type'=>'file','label'=>__d('admin','الايقونة')));
            echo $this->Form->input('visible',array('checked' => $data[Configure::read('Config.language')]['Category']['visible']));
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>