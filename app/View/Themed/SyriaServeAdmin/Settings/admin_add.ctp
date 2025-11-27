<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),null,array('inline' => false));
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
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','قائمة الاعدادات العامة'), array('controller'=>'Settings','action' => 'editall')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">إضافة إعدادة جديدة</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Setting',array('type' => 'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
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
		<?php
        foreach ($allLanguages as $lang) { 
            echo $this->Form->input('title_'.$lang['Language']['code'],array('label' => __d('admin','title_'.$lang['Language']['code']))); 
        }
        ?>

        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>