<div class="panel panel-default">
<div class="panel-heading">
    <?php echo __d('admin','List Advertises'); ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p>
    <?php echo $this->Html->link(__d('admin','New Advertise'), array('controller' => 'Advertises','action' => 'add')); ?>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <td><?php echo $this->Paginator->sort('name'); ?></td>
			    <td><?php echo $this->Paginator->sort('slug'); ?></td>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($advertises as $n):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
        		<td class="tbl-data-item"><?php echo h($n['Advertise']['name']); ?>&nbsp;</td>
        		<td><?php echo h($n['Advertise']['slug']); ?>&nbsp;</td>
        		<td>
                    <?php echo $this->Html->link('تعديل', array('action' => 'edit', $n['Advertise']['id']),array('class' => 'icon-edit actions green-hover')); ?> |  
        			<?php echo $this->Form->postLink('حذف', array('action' => 'delete', $n['Advertise']['id']), array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $n['Advertise']['id'])); ?>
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