<div class="panel panel-default">
<div class="panel-heading">
    <?php
    if(!isset($parentCategory)) {
        echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index'));
    } else {
        echo $this->Html->link(__d('admin','List Categories'), array('action' => 'index'));
        foreach ($parentCategory as $node) {
            echo ' | '.$this->Html->link($node['Category']['name'], array('controller' => 'categories','action' => 'index',$node['Category']['id']));
        }
    } 
    ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p>
    <?php echo $this->Html->link(__d('admin','New Category'), array('action' => 'add',$parentID)); ?>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
                <th><?php echo $this->Paginator->sort('name','اسم التصنيف'); ?></th>
                <th><?php echo $this->Paginator->sort('visible','حالة الظهور'); ?></th>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($categories as $category):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
               <td><?php echo h($category['Category']['id']); ?>&nbsp;</td>
                
                <td><?php echo h($category['Category']['name']); ?>&nbsp;</td>
                <td><?php 
                    if (1 == $category['Category']['visible']) {
                        echo '<font color=green><b>'.__('yes').'</b></font>';
                    } else {
                        echo '<font color=red><b>'.__('no').'</b></font>';
                    }      
                ?>&nbsp;</td> 
                <td>
                   <?php
                   if (0 == $category['Category']['visible']) {
                       echo $this->Html->link('إظهار', array('action' => 'toggle_visible', $category['Category']['id']),array('class' => 'icon-camera actions green-hover','title' => __d('admin','visible'))); 
                    } else {
                       echo $this->Html->link('إخفاء', array('action' => 'toggle_visible', $category['Category']['id']),array('class' => 'icon-camera actions red-hover','title' => __d('admin','hidden')));
                    } ?> |
                    <?php           
                    echo $this->Html->link('تعديل', array('action' => 'edit', $category['Category']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit')))." | ";         
                    echo $this->Html->link('المنتجات', array('controller' => 'Products','action' => 'index', $category['Category']['id']),array('class' => 'icon-doc-text actions green-hover','title' => __d('admin','show Products')))." | ";                           
                    echo $this->Html->link('التصنيفات الفرعية', array('action' => 'index', $category['Category']['id']),array('class' => 'icon-wrench actions green-hover','title' => __d('admin','show sub category')))." | ";                       
                               
                    echo $this->Html->link('أعلى', array('action' => 'moveup', $category['Category']['id']),array('class' => 'icon-up-1 actions green-hover', 'title' => __d('admin','Move Up')))." | ";
                    echo $this->Html->link('أدنى', array('action' => 'movedown', $category['Category']['id']),array('class' => 'icon-down actions green-hover', 'title' => __d('admin','Move Down')))." | ";
                    echo $this->Form->postLink('حذف', array('action' => 'delete', $category['Category']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $category['Category']['id']))." | "; 
                   ?>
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