<div class="panel panel-default">
    <div class="panel-heading">
       <h3>الصفحة الرئيسية للوحة التحكم</h3> 
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
            <?php echo $this->Session->flash(); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div id="flashMessage" class="message alert-info">بلغت عدد زيارات الموقع: <b style="color: red;"><?php echo Configure::read('GlobalSettings.core_counter_of_visit') ?></b>  زيارة</div>
            </div>
        </div>
        <?php if($NewOrders > 0){ ?>
        <div class="row">
            <div class="col-lg-12">
                <div id="flashMessage" class="message alert-info">لديك <b style="color: red;"><?php echo $NewOrders ?></b>  طلبية/طلبيات جديدة للمتابعة اضغط على: <?php echo $this->Html->link(__d('admin','List Orders'), array('controller' => 'Products','action' => 'orderlist')); ?></div>
            </div>
        </div>
        <?php } ?>
        <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
                    <th>روابط مختصرة لمنتجات الاقسام</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $i = 0;
            foreach ($allParentsAtenaCategories as $key => $value):
                
                $value = trim($value,'_'); 
                if($i++ % 2 == 0){
                    $class = " even";
                }
                else {
                    $class = " odd";
                }
             ?>
            <tr class="gradeA <?php echo $class ?>">
        		<td><?php echo $this->Html->link($value,array('controller' => 'Products','action' => 'index', $key)); ?>&nbsp;</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
        </div>
    </div>
    </div>
</div>