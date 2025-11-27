<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Album',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
            if (!empty($translate_data[Configure::read('Config.language')]['Album']['path'])) { ?>
            <tr><td></td><td>
            <?php
                echo $this->Html->image('/img/albums/'.$translate_data[Configure::read('Config.language')]['Album']['path'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Album']['path'][1]);
            ?>
            </td></tr>
            <?php
            }
    		echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr','value'=>$translate_data[Configure::read('Config.language')]['Album']['url']));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Album']['order']));
    	?>
        <?php foreach ($allLanguages as $lang) {  ?>
    		<?php
        		if (!empty($translate_data[$lang['Language']['code']]['Album']['name'])){
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Album']['name']));
                } else {
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value' => ''));
                }
                if (!empty($translate_data[$lang['Language']['code']]['Album']['discription'])){
                    echo $this->Form->input('discription_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','discription_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Album']['discription'],'class' => 'ckeditor'));
                } else {
                    echo $this->Form->input('discription_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','discription_'.$lang['Language']['code']),'value' => '','class' => 'ckeditor'));
                } 
        	?>
        <?php } ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>