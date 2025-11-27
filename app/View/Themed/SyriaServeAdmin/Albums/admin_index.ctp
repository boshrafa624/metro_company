<?php $options = array(
    0 => __d('admin','image'),
    1 => __d('admin','vedio file'),
    2 => __d('admin','sound file'),
    3 => __d('admin','swf file'),
    4 => __d('admin','zip file'),
    5 => __d('admin','pdf file')
); ?>
<div class="panel panel-default">
<div class="panel-heading">
    <?php echo __d('admin','List Albums') ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p>
    <?php echo $this->Html->link(__d('admin','New Album'), array('controller' => 'Albums','action' => 'add')); ?>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
                <th><?php echo $this->Paginator->sort('type'); ?></th>
    			<th><?php echo $this->Paginator->sort('name'); ?></th>
                <th><?php echo $this->Paginator->sort('order','ترتيب الظهور'); ?></th>
    			<th><?php echo $this->Paginator->sort('path','الصورة'); ?></th>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($albums as $attachment):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
                <td><?php echo h($attachment['Album']['id']); ?>&nbsp;</td>
        		<td><?php echo $options[$attachment['Album']['type']] ?>&nbsp;</td>
        		<td><?php echo h($attachment['Album']['name']); ?>&nbsp;</td>
                <td><?php echo h($attachment['Album']['order']); ?>&nbsp;</td>
                <td><?php
                    if (0 == $attachment['Album']['type']) {
                        echo $this->Html->link(
                            $this->Html->image('/img/albums/'.$attachment['Album']['path'][0].'/small_'.$attachment['Album']['path'][1],array('alt' => __d('admin','Load image'))),
                            array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true),
                            array('escape' => false)
                        );  
                    } else {
                        echo $this->Html->link(' ',array('controller' => 'Albums','action' => 'download',$attachment['Album']['id'],'admin' => true),array('class' => 'icon-down actions green-hover','title' => __d('admin','download file')));
                    }
                ?>&nbsp;</td>
                <td>
        			 <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $attachment['Album']['id']),  array('class' => 'icon-cancel actions red-hover'), __d('admin','Are you sure you want to delete # %s?', $attachment['Album']['id'])); ?> |
                     <?php echo $this->Html->link('تعديل', array('action' => 'edit', $attachment['Album']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit'))); ?>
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