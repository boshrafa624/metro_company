<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs'),array('inline' => false));
?>

<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $('#SettingType').change(function(){
             var op_val = $(this).val();
             if (op_val == 'drop' || op_val == 'larg_string') {
                $('#SettingValueActualContent').html('<?php echo $this->Form->input('Setting.value_actual',array('label' => __d('admin','value'),'type' => 'textarea')); ?>');
                return false;
             }
             if (op_val == 'password') {
                $('#SettingValueActualContent').html('<?php echo $this->Form->input('Setting.value_actual',array('label' => __d('admin','value'),'type' => 'password')); ?>');
                return false;
             }
             if (op_val == 'string' || op_val == 'integer') {
                $('#SettingValueActualContent').html('<?php echo $this->Form->input('Setting.value_actual',array('label' => __d('admin','value'),'type' => 'text')); ?>');
                return false;
             }
             if (op_val == 'boolean') {
                $('#SettingValueActualContent').html('<div class="input select"><label for="value_actual"><?php echo __d('admin','value') ?></label><select name="data[Setting][value_actual]" id="value_actual"><option value=1>True</option><option value=0>False</option></select></div>');
                return false;
             }
        });
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>
<div class="settings form">
<?php echo $this->Form->create('Setting');?>
	<fieldset>
		<legend><?php echo __d('admin','Add New Setting'); ?></legend>
	<?php
        echo $this->Form->input('key');
		echo $this->Form->input('type',array(
            'options' => array(
                'string' => __d('admin','string'),
                'larg_string' => __d('admin','larg string'),
                'password' => __d('admin','password'),
                'boolean' => __d('admin','boolean'),
                'integer' => __d('admin','integer'),
                'drop' => __d('admin','drop'),
            )));
        ?>
        <div id="SettingValueActualContent">
        <?php 
             switch ($type){ 
                case 'string':echo $this->Form->input('value_actual',array('label' => __d('admin','value'),'type' => 'text'));
            	break;
                case 'integer':echo $this->Form->input('value_actual',array('label' => __d('admin','value'),'type' => 'text'));
            	break;
            	case 'drop':echo $this->Form->input('value_actual',array('label' => __d('admin','value'),'type' => 'textarea'));
            	break;
            
            	case 'larg_string':echo $this->Form->input('value_actual',array('label' => __d('admin','value'),'type' => 'textarea'));
            	break;
            
            	case 'password':echo $this->Form->input('value_actual',array('label' => __d('admin','value'),'type' => 'password'));
            	break;
                
                case 'boolean':echo $this->Form->select('value_actual',array(1 => 'True',0 => 'False'),array('label' => __d('admin','value')));
            	break;         
            }  
        ?>
        </div>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php echo $this->Form->input('title_'.$lang['Language']['code'],array('label' => __d('admin','title_'.$lang['Language']['code']))); ?>
        	</div>
            <?php } ?>
        </div>
</fieldset>
<?php echo $this->Form->end(__d('admin','Submit'));?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Settings'), array('action' => 'index'));?></li>
        <li><?php echo $this->Html->link(__d('admin','Edit All Settings'), array('action' => 'edit_all')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>

