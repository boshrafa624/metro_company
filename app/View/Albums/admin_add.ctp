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
		<legend><?php echo __d('admin','New Album') ?> <small>1920 * 1080</small></legend>
        <?php
    		echo $this->Form->input('path',array('type' => 'file')); 
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','dir' => 'ltr'));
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
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
                    echo $this->Form->input('discription_'.$lang['Language']['code'],array('label'=>__d('admin','discription_'.$lang['Language']['code']),'type' => 'textarea'));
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
		<li><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu'); ?>
	</ul>
</div>
