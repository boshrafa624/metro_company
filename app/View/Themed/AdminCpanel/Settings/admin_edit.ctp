<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>

<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>
<div class="settings form">
<?php echo $this->Form->create('Setting');?>
	<fieldset>
		<legend><?php echo __('تعديل إعدادة عامة'); ?></legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('key',array('label' => 'الاسم المفتاحي','disabled'=>'true'));
        switch ($this->request->data['Setting']['type']) { 
            case 'string':echo $this->Form->input('value_actual',array('label' => 'القيمة','type' => 'text'));
            break;
            case 'integer':echo $this->Form->input('value_actual',array('label' => 'القيمة','type' => 'text'));
            break;
            case 'drop':
                $valueDrop = $this->request->data['Setting']['value_actual'];
                $valueDefault = null;
                if (isset($valueDrop['default'])) {
                    $valueDefault = $valueDrop['default'];
                    unset($valueDrop['default']);
                }               
                echo $this->Form->input('value_actual',array('label' => 'القيمة','options' => $valueDrop,'value' => $valueDefault));
            break;
             
            case 'larg_string':echo $this->Form->input('value_actual',array('label' => 'القيمة','type' => 'textarea'));
            break;
            
            case 'password':echo $this->Form->input('value_actual',array('label' => 'القيمة','type' => 'password'));
            break;
            
            case 'boolean':echo $this->Form->input('value_actual',array('options' => array(1 => 'True',0 => 'False'),array('label' => 'القيمة')));
            break;
        }  
        //echo $this->Form->input('title',array('label' => 'شرح مبسط'));
   ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php echo $this->Form->input('title_'.$lang['Language']['code'],array('label' => __d('admin','title_'.$lang['Language']['code']),'value' => $translate_data[$lang['Language']['code']]['Setting']['title'])); ?>
        	</div>
            <?php } ?>
        </div>
        <?php echo $this->Form->input('is_hidden'); ?>
	</fieldset>
<?php echo $this->Form->end(__('حفظ التعديلات'));?>
</div>
<div class="actions">
	<h3><?php echo __('خيارات إضافية'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('قائمة الإعدادات العامة'), array('action' => 'index'));?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>