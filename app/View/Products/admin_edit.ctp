<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs','ckeditor/ckeditor'),array('inline' => false));
    //echo $translate_data[Configure::read('Config.language')]['Product']['category_id'];
?>

<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>

<div class="products form">
<?php echo $this->Form->create('Product'); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Edit Product'); ?></legend>
	<?php
		echo $this->Form->input('id');
        echo $this->Form->input('category_id',array('selected'=>$translate_data[Configure::read('Config.language')]['Product']['category_id']));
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
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']),'value' => $translate_data[$lang['Language']['code']]['Product']['name'])); 
                    echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor','value' => $translate_data[$lang['Language']['code']]['Product']['description']));
                ?>
        	</div>
            <?php } ?>
        </div>
    <?php
		//echo $this->Form->input('keywords');
		echo $this->Form->input('code',array('value'=>$translate_data[Configure::read('Config.language')]['Product']['code']));
		echo $this->Form->input('active',array('checked'=>$translate_data[Configure::read('Config.language')]['Product']['active']));
		echo $this->Form->input('visibility',array('options' => $roles,'empty' => __d('admin','-- Please Select --'),'value'=>$translate_data[Configure::read('Config.language')]['Product']['visibility']));
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>

		<li><?php echo $this->Form->postLink(__d('admin','Delete'), array('action' => 'delete', $translate_data[Configure::read('Config.language')]['Product']['id']), null, __d('admin','Are you sure you want to delete # %s?', $translate_data[Configure::read('Config.language')]['Product']['id'])); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?></li>
		<br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
