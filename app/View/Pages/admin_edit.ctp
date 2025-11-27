<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs','ckeditor/ckeditor'),array('inline' => false));
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="pages form">
<?php echo $this->Form->create('Page',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Edit Page'); ?></legend>
        <?php echo $this->Form->input('slug',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['slug'])); ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php
                    if (!empty($translate_data[$lang['Language']['code']]['Page']['name'])){
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['name']));
                    } else {
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value' => ''));
                    }
                    if (!empty($translate_data[$lang['Language']['code']]['Page']['description'])){
                        echo $this->Form->input('description_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['description'],'class' => 'ckeditor'));
                    } else {
                        echo $this->Form->input('description_'.$lang['Language']['code'],array('type'=>'textarea','label'=>__d('admin','description_'.$lang['Language']['code']),'value' => '','class' => 'ckeditor'));
                    }                    
            	?>
        	</div>
            <?php } ?>
        </div>
        <?php
            echo $this->Form->input('in_menu',array('checked'=>$translate_data[Configure::read('Config.language')]['Page']['in_menu']));
            echo $this->Form->input('in_side_menu',array('checked'=>$translate_data[Configure::read('Config.language')]['Page']['in_side_menu']));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Page']['order']));
    		echo $this->Form->input('keywords',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['keywords']));
            if (!empty($translate_data[Configure::read('Config.language')]['Page']['image'])) {
                echo $this->Html->image('/img/pages/'.$translate_data[Configure::read('Config.language')]['Page']['image'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Page']['image'][1]);
            }
    		echo $this->Form->input('image',array('type'=>'file','label'=>__d('admin','Edit this image')));    
        ?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Edit')); ?>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $this->Form->value('Page.id')), null, __d('admin','Are you sure you want to delete # %s?', $this->Form->value('Page.id'))); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>


