<div class="panel panel-default">
<div class="panel-heading">
    <?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'Products','action' => 'index')); ?>
    || 
    قائمة مرفقات المنتج <?php echo $currentProduct['Product']['name']; ?><?php echo __d('admin','List Albums') ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <h4 style="margin:10px;color: blue;font-size: 16px;">إضافة مرفق جديد للمنتج : <?php echo $currentProduct['Product']['name']; ?></h4>
    <div class="row">
        <div class="col-lg-12">
       <?php 
        echo $this->Form->create('Attachment',array('url' => array('controller' => 'Attachments','action' => 'add',$currentProduct['Product']['id']),'type'=>'file','inputDefaults' => array(
        'div' => array('class' => 'form-group'),'class' => 'form-control')));
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio file'),
            2 => __d('admin','sound file'),
            3 => __d('admin','swf file'),
            4 => __d('admin','zip file'),
            5 => __d('admin','pdf file')
        );
		echo $this->Form->input('type',array('options' => $options));
        foreach ($allLanguages as $lang) {
            echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
        }
        echo $this->Form->input('path',array('type' => 'file'));
        echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn btn-default'));      
        ?>
        </div>
    </div>
    <hr /><br />
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th><?php echo $this->Paginator->sort('type'); ?></th>
    			<th><?php echo $this->Paginator->sort('path'); ?></th>
                <th><?php echo $this->Paginator->sort('is_main','أساسية'); ?></th>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($attachments as $attachment):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
        		<td><?php echo $options[$attachment['Attachment']['type']] ?>&nbsp;</td>
        		<td><?php
                    if (0 == $attachment['Attachment']['type']) {
                        echo $this->Html->link(
                            $this->Html->image('/img/attachments/'.$attachment['Attachment']['path'][0].'/small_'.$attachment['Attachment']['path'][1],array('alt' => __('Load image'))),
                            array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true),
                            array('escape' => false)
                        );  
                    } else {
                        echo $this->Html->link(__('download file'),array('controller' => 'Attachments','action' => 'download',$attachment['Attachment']['id'],'admin' => true));
                    }
                    ?>&nbsp;</td>
                <td><?php 
                    if (1 == $attachment['Attachment']['is_main']) {
                        echo '<font color=green><b>'.__('yes').'</b></font>';
                    } else {
                        echo '<font color=red><b>'.__('no').'</b></font>';
                    }      
                ?>&nbsp;</td>
        		<td>
        			<?php 
                    echo $this->Html->link('تعيين كصورة أساسية', array('action' => 'setmain', $attachment['Attachment']['id']),array('title' => __d('admin','تعيين كصورة أساسية')))." | ";
                    echo $this->Form->postLink('حذف', array('action' => 'delete', $attachment['Attachment']['id']),  array('class' => 'icon-cancel actions red-hover', 'title' => __d('admin','Delete')), __d('admin','Are you sure you want to delete # %s?', $attachment['Attachment']['id'])); ?>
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