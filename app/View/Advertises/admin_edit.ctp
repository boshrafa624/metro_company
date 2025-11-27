<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs','ckeditor/ckeditor'),array('inline' => false));
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="advertise form">
<?php echo $this->Form->create('Advertise',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Edit Advertise'); ?></legend>
        <?php echo $this->Form->input('slug',array('value'=>$translate_data[Configure::read('Config.language')]['Advertise']['slug'])); ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php
                    if (!empty($translate_data[$lang['Language']['code']]['Advertise']['name'])){
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Advertise']['name']));
                    } else {
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value' => ''));
                    }
                    if (!empty($translate_data[$lang['Language']['code']]['Advertise']['description'])){
                        echo $this->Form->input('description_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Advertise']['description'],'class' => 'ckeditor'));
                    } else {
                        echo $this->Form->input('description_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','description_'.$lang['Language']['code']),'value' => '','class' => 'ckeditor'));
                    }                    
            	?>
        	</div>
            <?php } ?>
        </div>
        <?php
    		echo $this->Form->input('keywords',array('value'=>$translate_data[Configure::read('Config.language')]['Advertise']['keywords']));
            if (!empty($translate_data[Configure::read('Config.language')]['Advertise']['image'])) {
                echo $this->Html->image('/img/advertises/'.$translate_data[Configure::read('Config.language')]['Advertise']['image'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Advertise']['image'][1]);
            }
    		echo $this->Form->input('image',array('type'=>'file','label'=>__d('admin','Edit this image')));    
        ?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Edit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $translate_data[Configure::read('Config.language')]['Advertise']['id']), null, __d('admin','Are you sure you want to delete # %s?', $translate_data[Configure::read('Config.language')]['Advertise']['id'])); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Advertises'), array('action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>


