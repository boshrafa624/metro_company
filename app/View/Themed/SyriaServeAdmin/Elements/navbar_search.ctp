<?php echo $this->Form->create('Product',array('url'=>array('controller' => 'Products','action' => 'index','all','admin' => true),'type'=>'file','inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control'))); 
            echo $this->Form->input('search_name',array('label' => 'كلمة البحث','type' => 'text'));
            echo $this->Form->end(array('label' => 'بحث','div' => false, 'class' => 'btn btn-default'));
    ?>                                  