<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="attachments form">
<?php echo $this->Form->create('Album',array('type' => 'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Edit Album') ?></legend>
        <?php
            if (!empty($translate_data[Configure::read('Config.language')]['Album']['path'])) {
                echo $this->Html->image('/img/albums/'.$translate_data[Configure::read('Config.language')]['Album']['path'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Album']['path'][1]);
            }
    		echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr','value'=>$translate_data[Configure::read('Config.language')]['Album']['url']));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Album']['order']));
    	?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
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
        	</div>
            <?php } ?>
        </div>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
        <li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $this->Form->value('Album.id')), null, __d('admin','Are you sure you want to delete # %s?', $this->Form->value('Album.id'))); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu'); ?>
	</ul>
</div>
