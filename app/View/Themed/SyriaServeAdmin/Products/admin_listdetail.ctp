<?php //print_r($details) ?>
<div class="panel panel-default">
<div class="panel-heading">
    <?php echo $this->Html->link(__d('admin','List Orders'), array('action' => 'orderlist')); ?>
</div>
<div class="panel-body">
    <?php echo $this->Session->flash(); ?>
    <p style="font-size: 16px;">
    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;رقم الطلبية : <b><?php echo $order['Order']['id'] ?></b></span><br>
    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;العميل : <b><?php echo $order['User']['username'] ?></b></span><br>
    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;الحالة : <b><?php if($order['Order']['state'] == 1){echo '<font color=red>'.__('منفذة').'</font>';}else{echo '<font color=green>'.__('جديدة').'</font>';}?></b></span><br>
    <span>السعر الاجمالي: <b><?php echo $order['Order']['total_price'] ?></b></span>$<br>
    </p>
    <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                <th>تس</th>
                <th>صورة</th>
                <th>المنتج</th>
        		<th>الكمية</th>
        		<th>السعر الافرادي</th>
                <th>السعر الاجمالي</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($details as $detail):
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
                <td><?php echo $i; ?>&nbsp;</td>
                <td><?php
                    if (isset($detail['Product']['Attachment'][0]) and !empty($detail['Product']['Attachment'][0]) and 0 == $detail['Product']['Attachment'][0]['type']) {
                        $detail['Product']['Attachment'][0]['path'] = unserialize($detail['Product']['Attachment'][0]['path']);
                        echo $this->Html->image('/img/attachments/'.$detail['Product']['Attachment'][0]['path'][0].'/small_'.$detail['Product']['Attachment'][0]['path'][1],array('alt' => __('Load image')));  
                    } else {
                        echo "لا يوجد";
                    }
                    ?>&nbsp;</td>
        		<td><?php echo h($detail['Product']['nameTranslation'][0]['content']); ?>&nbsp;</td>
                <td><?php echo h($detail['Detail']['quantity']); ?>&nbsp;</td>
        		<td><?php echo h($detail['Detail']['single_price']); ?>&nbsp;</td>
        		<td><?php echo h($detail['Detail']['total_price']); ?>&nbsp;</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
        </div>
    </div>
</div>
</div>