<div class="top_actions">
    <ul>
        <li><?php echo $this->Html->link(__d('admin','Dashboard'), array('controller'=>'Dashboard','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Categories'), array('controller'=>'Categories','action' => 'index')); ?></li> 
        <li><?php echo $this->Html->link(__d('admin','List Products'), array('controller'=>'Products','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List News'), array('controller' => 'News','action' => 'index')); ?> </li>
        <li><?php echo $this->Html->link(__d('admin','List Settings'), array('controller'=>'Settings','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Users'), array('controller'=>'Users','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'Parts','action' => 'index')); ?></li>
        <li><?php echo $this->Html->link(__d('admin','Logout'), array('controller'=>'users','action' => 'logout')); ?></li>
    </ul>
</div>