<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','Dashboard'), array('controller'=>'Dashboard','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Orders'), array('controller' => 'Products','action' => 'orderlist')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Settings'), array('controller'=>'Settings','action' => 'edit_all')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'Products','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List News'), array('controller'=>'News','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Advertises'), array('controller' => 'Advertises','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','List Users'), array('controller' => 'Users','action' => 'index')); ?></div>
<div class="<?php echo $class ?>"><?php echo $this->Html->link(__d('admin','Logout'), array('controller' => 'users','action' => 'logout','admin' => true)); ?></div>