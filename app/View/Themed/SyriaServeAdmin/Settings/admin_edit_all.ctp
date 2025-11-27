<div class="panel panel-default">
    <div class="panel-heading">
        <h3>تعديل الاعدادات العامة للموقع</h3>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-9">
            <?php echo $this->Session->flash(); ?>
            <?php echo $this->Form->create('Setting',array('role' => 'form','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
    $i = 0; $int = 0; $changed = false;
    foreach ($settings as $setting):
        $prefix =  explode('_',$setting['Setting']['key']); 
        if($i == 0){
            $old_prefix = $prefix[0];
        ?>
            <h3><b><?php echo __d('settings',$prefix[0]); ?></b></h3>
        <?php } 
        if($prefix[0] != $old_prefix){ 
            $old_prefix = $prefix[0]; ?>
            <h3><b><?php echo __d('settings',$prefix[0]); ?></b></h3>
        <?php } ?>
        <?php
        echo $this->Form->input($i.'Setting.id',array('type' => 'hidden','value' => $setting['Setting']['id']));
        switch ($setting['Setting']['type']){ 
            case 'string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual']));
        	break;
            case 'integer':$int++; echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual'],'id' => 's'.$int));
        	break;
        	case 'drop':
                $valueDrop = $setting['Setting']['value_default'];
                $valueDefault = $setting['Setting']['value_actual'];
                if (isset($valueDrop['default'])) {
                    unset($valueDrop['default']);
                }
                echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => $valueDrop,'value' => $valueDefault));
        	break;
        	case 'larg_string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'value' => $setting['Setting']['value_actual']));
        	break;
        	case 'password':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'password','value' => $setting['Setting']['value_actual']));
        	break;
            case 'boolean':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => array(1 => 'True',0 => 'False'),'value' => $setting['Setting']['value_actual']));
        	break;   
        }
        $i++;
    endforeach;
    echo $this->Form->end(array('label' => __d('admin','Save All'),'div' => false, 'class' => 'btn btn-default'));?>
            </div>
        </div>
    </div>
</div>