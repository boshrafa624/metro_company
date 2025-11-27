<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>

<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="categories form">
<?php echo $this->Form->create('Category',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Edit Category'); ?></legend>
        <?php echo $this->Form->input('id',array('value'=>$data[Configure::read('Config.language')]['Category']['id'])); ?>
        <?php echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value'=>$data[Configure::read('Config.language')]['Category']['parent_id'])); ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$data[$lang['Language']['code']]['Category']['name'])); ?>
        	</div>
            <?php } ?>
        </div>
        <?php 
            echo $this->Form->input('visible',array('checked' => $data[Configure::read('Config.language')]['Category']['visible']));
            if (Configure::read('GlobalSettings.category_allow_upload_img')) {
                if (!empty($data[Configure::read('Config.language')]['Category']['image'])) {
                    echo $this->Html->image('/img/categories/'.$data[Configure::read('Config.language')]['Category']['image'][0].'/medium_'.$data[Configure::read('Config.language')]['Category']['image'][1]);
                }
        		echo $this->Form->input('image',array('type'=>'file','label'=>__d('admin','Edit this image')));
            }  
        ?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Edit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'products', 'action' => 'index')); ?> </li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
