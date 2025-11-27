<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','قائمة المشرفين'), array('controller'=>'Users','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
    </div>
    <div id="content">
    <?php echo $this->Session->flash(); ?>
    <center>
<?php echo $this->Form->create('User'); ?>
<table cellpadding="7" border="0" id="form-table"><tbody>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('username',array('label'=>__('username'),'disabled'=>'true','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
		echo $this->Form->input('password',array('value' => '','label'=>__d('admin','New Password'),'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
		echo $this->Form->input('confirm_password',array('value' => '','type' => 'password','label'=>__d('admin','New Password'),'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
        echo $this->Form->input('email',array('type' => 'text','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
        if ($this->Form->value('User.id') == 1){
           echo $this->Form->input('role',array('label'=>__d('admin','role'),'disabled'=>'true','options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--'),'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
           echo $this->Form->input('active',array('disabled'=>'true','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>')); 
        }else{
           echo $this->Form->input('role',array('label'=>__d('admin','role'),'options' => array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User')),'empty' => __d('admin','--Select Role User--'),'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
           echo $this->Form->input('active',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>')); 
        }
	?>
<tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></center></div>
