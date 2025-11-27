<div class="panel panel-default">
<div class="panel-heading">
    <?php echo $this->Html->link(__d('admin','List Orders'), array('action' => 'orderlist')); ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
                <th><?php echo $this->Paginator->sort('user_id'); ?></th>
        		<th><?php echo $this->Paginator->sort('created'); ?></th>
        		<th><?php echo $this->Paginator->sort('state'); ?></th>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($orders as $order):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
                <td><?php echo h($order['Order']['id']); ?>&nbsp;</td>
        		<td><?php echo h($order['User']['username']); ?>&nbsp;</td>
        		<td><?php echo h($order['User']['created']); ?>&nbsp;</td>
        		<td><?php if($order['Order']['state'] == 1){echo '<font color=red><b>'.__('منفذة').'</b></font>';}else{echo '<font color=green><b>'.__('جديدة').'</b></font>';}?>&nbsp;</td>
        		<td>
                   <?php if($order['Order']['state'] == 0){  ?>
                        <?php echo $this->Html->link(__d('admin','انهاء'), array('action' => 'endorder', $order['Order']['id'])).' | '; ?>
                    <?php }else {
                        echo $this->Html->link(__d('admin','تعيين كجديدة'), array('action' => 'endorder', $order['Order']['id'])).' | '; ?>
                    <?php } ?>
                    <?php echo $this->Html->link(__d('admin','Show Details'), array('controller' => 'Products','action' => 'listdetail', $order['Order']['id'])); ?> | 
        			<?php echo $this->Form->postLink('حذف', array('controller' => 'Products','action' => 'deleteorder', $order['Order']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $order['Order']['id'])); ?>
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