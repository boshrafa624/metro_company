<br />
<li><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></li>
<li><?php echo $this->Html->link(__d('admin','New Album'), array('controller' => 'Albums','action' => 'add')); ?></li>

<li><?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?></li>
<li><?php echo $this->Html->link(__d('admin','New Category'), array('controller' => 'Categories','action' => 'add')); ?></li>

<li><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'Products','action' => 'index')); ?> </li>
<li><?php echo $this->Html->link(__d('admin','New Product'), array('controller' => 'Products','action' => 'add')); ?> </li>

<li><?php echo $this->Html->link(__d('admin','List News'), array('controller' => 'News','action' => 'index')); ?> </li>
<li><?php echo $this->Html->link(__d('admin','New News'), array('controller' => 'News','action' => 'add')); ?> </li>

<li><?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller' => 'Pages','action' => 'index')); ?> </li>
<li><?php echo $this->Html->link(__d('admin','New Page'), array('controller' => 'Pages','action' => 'add')); ?> </li>

<li><?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'Parts','action' => 'index')); ?></li>
<li><?php echo $this->Html->link(__d('admin','New Part'), array('controller' => 'Parts','action' => 'add')); ?></li>

<li><?php echo $this->Html->link(__d('admin','List Languages'), array('controller' => 'Languages','action' => 'index')); ?></li>
<li><?php echo $this->Html->link(__d('admin','New Language'), array('controller' => 'Languages','action' => 'add')); ?></li>

<li><?php echo $this->Html->link(__d('admin','List Settings'), array('controller' => 'Settings','action' => 'index'));?></li>
<li><?php echo $this->Html->link(__d('admin','Edit All Settings'), array('controller' => 'Settings','action' => 'edit_all')); ?></li>

<li><?php echo $this->Html->link(__d('admin','List Users'), array('controller' => 'Users','action' => 'index')); ?> </li>
<li><?php echo $this->Html->link(__d('admin','New User'), array('controller' => 'Users','action' => 'add')); ?> </li>
<li><?php echo $this->Html->link(__d('admin','Logout'), array('controller' => 'Users','action' => 'logout')); ?> </li>