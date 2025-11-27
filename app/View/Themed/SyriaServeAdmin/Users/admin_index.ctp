<div class="panel panel-default">
<div class="panel-heading">
    <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
    ||
    <span id="navbar-path-title">قائمة المشرفين</span>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p>
    <?php echo $this->Html->link('إضافة مستخدم جديد', array('controller' => 'Users','action' => 'add')); ?>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
               	<th><?php echo $this->Paginator->sort('username'); ?></th>
    			<th><?php echo $this->Paginator->sort('email'); ?></th>
                <th><?php echo $this->Paginator->sort('role','الدور'); ?></th>
    			<th><?php echo $this->Paginator->sort('active'); ?></th>
                <th><?php echo __('خيارات'); ?></th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $roles = array('admin' => __d('admin','Administrator'),'user' => __d('admin','Registerd User'));
            $i = 0;
            foreach ($users as $user):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
                <td><?php echo h($user['User']['id']); ?>&nbsp;</td>
                <td><?php echo h($user['User']['username']); ?>&nbsp;</td>
                <td><?php echo h($user['User']['email']); ?>&nbsp;</td>
                <td><?php echo $roles[$user['User']['role']]; ?>&nbsp;</td>
                <td><?php if($user['User']['active']) {echo __('yes');} else { echo __('no');}?>&nbsp;</td>
                <td class=" ">
                <?php echo $this->Html->link('تعديل', array('action' => 'edit', $user['User']['id']),array('class' => 'icon-edit actions green-hover')); ?> |
                <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $user['User']['id']), array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $user['User']['id'])); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
        <div class="row">
            <div class="col-sm-12">
                <div class="dataTables_info" id="dataTables-example_info" role="alert" aria-live="polite" aria-relevant="all">
                <?php
                echo $this->Paginator->counter(array(
                'format' => __d('admin','Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
                ));
                ?>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                <ul class="pagination">
                    <?php
                    echo $this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('style' => 'display:none'));
            		echo $this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));
            		echo $this->Paginator->next(__('next'), array('tag' => 'li'), null, array('style' => 'display:none'));
                    ?>
                </ul>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
</div>