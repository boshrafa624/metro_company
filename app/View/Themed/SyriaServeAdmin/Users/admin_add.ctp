<div class="panel panel-default">
    <div class="panel-heading">
        <?php echo $this->Html->link('قائمة المستخدمين', array('controller'=>'Users','action' => 'index')); ?>
        ||
        إضافة مستخدم جديد
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
           <?php echo $this->Session->flash();
            echo $this->Form->create('User',array('inputDefaults' => array(
            'div' => array('class' => 'form-group'),'class' => 'form-control')));
            echo $this->Form->input('username',array('label' => 'اسم المستخدم'));
    		echo $this->Form->input('password',array('value' => '','label'=>__d('admin','password')));
            echo $this->Form->input('confirm_password',array('type' => 'password','label'=>__d('admin','confirm_password')));
    		echo $this->Form->input('email',array('type' => 'text'));
            echo $this->Form->input('role',array('label'=>__d('admin','role'),'options' =>array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--')));
    		echo $this->Form->input('active',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
            ?>
            </div>
        </div>
    </div>
</div>