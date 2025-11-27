<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link('قائمة المستخدمين', array('controller'=>'Users','action' => 'index')); ?>
        ||
        <?php echo __('تعديل المستخدم: '); ?>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('User',array('inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
             echo $this->Form->input('id');
            echo $this->Form->input('username',array('label'=>__('username')));
    		echo $this->Form->input('password',array('value' => '','label'=>__d('admin','New Password')));
    		echo $this->Form->input('confirm_password',array('value' => '','type' => 'password','label'=>__d('admin','confirm_password')));
            echo $this->Form->input('email',array('type' => 'text'));
            if ($this->Form->value('User.id') == 1){
               echo $this->Form->input('role',array('label'=>__d('admin','role'),'disabled'=>'true','options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
               echo $this->Form->input('active',array('disabled'=>'true')); 
            }else{
               echo $this->Form->input('role',array('label'=>__d('admin','role'),'options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
               echo $this->Form->input('active'); 
            }
            echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>