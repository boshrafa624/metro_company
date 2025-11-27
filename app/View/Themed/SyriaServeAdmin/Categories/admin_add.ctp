<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?>
        ||
        <span id="navbar-path-title">إضافة تصنيف جديد</span>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('Category',array('type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value' => $parentID));
            foreach ($allLanguages as $lang) {
                echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
            }
            //if (Configure::read('GlobalSettings.category_allow_upload_img')) {
            echo $this->Form->input('image',array('label' => 'الصورة الاساسية','type'=>'file'));
            //}
            echo $this->Form->input('cover',array('label' => 'ترويسة','type'=>'file'));
            echo $this->Form->input('icone',array('label' => 'الايقونة','type'=>'file'));
            echo $this->Form->input('visible',array('checked' => true));
            echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>