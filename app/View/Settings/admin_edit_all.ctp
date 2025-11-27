<div class="settings form">
<?php echo $this->Form->create('Setting');?>
	<fieldset>
		<legend><?php echo $title_for_layout; ?></legend>
	<?php
    $i = 0; $int = 0;
    foreach ($settings as $setting):
        echo $this->Form->input($i.'Setting.id',array('type' => 'hidden','value' => $setting['Setting']['id']));
        switch ($setting['Setting']['type']){ 
            case 'string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual'],'div' => array('class' => 'mws-form-row'),'between' => '<div class="mws-form-item small">','after' => '</div>','class' => 'mws-textinput'));
        	break;
            case 'integer':$int++; echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'text','value' => $setting['Setting']['value_actual'],'id' => 's'.$int,'div' => array('class' => 'mws-form-row'),'between' => '<div class="mws-form-item small">','after' => '</div>','class' => 'mws-textinput'));
        	break;
        	case 'drop':
                $valueDrop = $setting['Setting']['value_default'];
                $valueDefault = $setting['Setting']['value_actual'];
                if (isset($valueDrop['default'])) {
                    unset($valueDrop['default']);
                }
                echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => $valueDrop,'value' => $valueDefault,'div' => array('class' => 'mws-form-row'),'between' => '<div class="mws-form-item small">','after' => '</div>'));
        	break;
        	case 'larg_string':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'value' => $setting['Setting']['value_actual'],'div' => array('class' => 'mws-form-row'),'type'=>'textarea','between' => '<div class="mws-form-item">','after' => '</div>'));
        	break;
        	case 'password':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'type' => 'password','value' => $setting['Setting']['value_actual'],'div' => array('class' => 'mws-form-row'),'between' => '<div class="mws-form-item small">','after' => '</div>','class' => 'mws-textinput'));
        	break;
            case 'boolean':echo $this->Form->input($i.'Setting.value_actual',array('label'=>$setting['Setting']['title'],'options' => array(1 => 'True',0 => 'False'),'value' => $setting['Setting']['value_actual'],'div' => array('class' => 'mws-form-row'),'between' => '<div class="mws-form-item small">','after' => '</div>'));
        	break;   
        }
        $i++;
    endforeach;
    ?>
    </fieldset>
    <?php echo $this->Form->end(__d('admin','Save All'));?>
 </div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
        <li><?php echo $this->Html->link(__d('admin','New Setting'), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__d('admin','List Settings'), array('action' => 'index'));?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
    </ul>
</div>
</div>