<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title">تعديل الاعدادات العامة للموقع</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
    </div>
    <div id="content">
    <?php echo $this->Session->flash(); ?>
<div class="settings form">
<center>
<?php echo $this->Form->create('Setting');?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
	<?php
    $i = 0; $int = 0; $changed = false;
    foreach ($settings as $setting):
        $prefix =  explode('_',$setting['Setting']['key']); 
        if($i == 0){
            $old_prefix = $prefix[0];
        ?>
            <tr id="tr_<?php echo $i + 1; ?>"><td colspan="2"><br/><br/><b><?php echo __d('settings',$prefix[0]); ?></b></td> </tr>
        <?php } 
        if($prefix[0] != $old_prefix){ 
            $old_prefix = $prefix[0]; ?>
            <tr id="tr_<?php echo $i + 1; ?>"><td colspan="2"><br/><br/><b><?php echo __d('settings',$prefix[0]); ?></b></td> </tr>
        <?php } ?>
        <?php
        echo '<tr>';
        echo $this->Form->input($i.'Setting.id',array('type' => 'hidden','value' => $setting['Setting']['id']));
        switch ($setting['Setting']['type']){ 
            case 'string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual'],'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;
            case 'integer':$int++; echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual'],'id' => 's'.$int,'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;
        	case 'drop':
                $valueDrop = $setting['Setting']['value_default'];
                $valueDefault = $setting['Setting']['value_actual'];
                if (isset($valueDrop['default'])) {
                    unset($valueDrop['default']);
                }
                echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => $valueDrop,'value' => $valueDefault,'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;
        	case 'larg_string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'value' => $setting['Setting']['value_actual'],'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;
        	case 'password':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'password','value' => $setting['Setting']['value_actual'],'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;
            case 'boolean':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => array(1 => 'True',0 => 'False'),'value' => $setting['Setting']['value_actual'],'before' => '<td>','between' => '</td><td>','after' => '</td>'));
        	break;   
        }
        echo '</tr>';
        $i++;
    endforeach;
    ?></tbody>
    </table>
    <?php echo $this->Form->end(__d('admin','Save All'));?>
 </center>
</div></div>