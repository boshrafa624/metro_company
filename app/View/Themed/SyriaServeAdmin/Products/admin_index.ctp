<div class="panel panel-default">
<div class="panel-heading">
    <?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p id="catlist">
        <h4>روابط مختصرة لمنتجات كل قسم:</h4>
        <?php foreach ($allParentsAtenaCategories as $key => $value){
                //if($value[0] != '_'){
                //    continue; 
                //}
                $value = trim($value,'_'); 
                echo $this->Html->link($value,array('controller' => 'Products','action' => 'index', $key)).' | ';
            }   
        ?>
    </p>
    <hr />
    <div class="row">
            <div class="col-lg-12">
    <?php echo $this->element('navbar_search'); ?>
    </div></div>
    <hr />
    <p>
    <?php 
        if (isset($curr_category)) {
            echo $this->Html->link(__d('admin','Add Product to Category: ').$curr_category['Category']['name'], array('action' => 'add',$curr_category['Category']['id']));
        } else {
            echo $this->Html->link(__d('admin','New Product'), array('action' => 'add'));
        }
    ?>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('id','تس'); ?></th>
                <th><?php echo $this->Paginator->sort('name'); ?></th>
        		<th><?php echo $this->Paginator->sort('category_id'); ?></th>
                <th><?php echo $this->Paginator->sort('hits','الزيارات'); ?></th>
                
        		<th><?php echo $this->Paginator->sort('active'); ?></th>
                <th><?php echo $this->Paginator->sort('visibility','مباع؟'); ?></th>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($products as $product):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
                $tempCatName = trim($allParentsAtenaCategories[$product['Product']['category_id']],'_')
             ?>
            <tr class="gradeA <?php echo $class ?>">
                <td><?php echo h($product['Product']['id']); ?>&nbsp;</td>
        		<td><?php echo h($product['Product']['name']); ?>&nbsp;</td>
        		<td>
        			<?php echo $this->Html->link($tempCatName, array('controller' => 'Products','action' => 'index', $product['Product']['category_id'])); ?>
        		</td>
                <td><?php echo h($product['Product']['hits']); ?>&nbsp;</td>
                
        		<td><?php if(!$product['Product']['active']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
                <td><?php if(!$product['Product']['visibility']){echo '<font color=red><b>'.__('no').'</b></font>';}else{echo '<font color=green><b>'.__('yes').'</b></font>';}?>&nbsp;</td>
        		<td>
        			<?php echo $this->Html->link('تعديل', array('action' => 'edit', $product['Product']['id']),array('class' => 'icon-edit actions green-hover','title' => __d('admin','Edit'))); ?> | 
                    <?php echo $this->Html->link(__d('admin','Show Attachments'), array('controller' => 'Attachments','action' => 'index', $product['Product']['id'])); ?> |
                    <?php if (isset($curr_category)) { ?>
                    <?php echo $this->Html->link(__d('admin','أول'), array('action' => 'firstorder', $product['Product']['id'])); ?> |
                    <?php echo $this->Html->link(__d('admin','أعلى'), array('action' => 'orderup', $product['Product']['id'])); ?> |
                    <?php echo $this->Html->link(__d('admin','أسفل'), array('action' => 'orderdown', $product['Product']['id'])); ?> |
                    <?php echo $this->Html->link(__d('admin','أخير'), array('action' => 'lastorder', $product['Product']['id'])); ?> |
                    <?php } ?> 
                    <?php if($product['Product']['active']){  ?>
                        <?php echo $this->Html->link(__d('admin','unactive'), array('action' => 'toggle_active', $product['Product']['id'])); ?>
                    <?php }else{
                         echo $this->Html->link(__d('admin','active'), array('action' => 'toggle_active', $product['Product']['id'])); 
                       }?> | 
        			<?php echo $this->Form->postLink('حذف', array('action' => 'delete', $product['Product']['id']), array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $product['Product']['id'])); ?>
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